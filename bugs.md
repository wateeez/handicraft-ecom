# State-Machine Bugs — Handicraft E-commerce

Audit date: 2026-11-13 · Branch: `ecom2` · Scope: every implicit/explicit state machine in the app
(order status, order type/checkout token, payment lock, merge, delivery schedule, item returns,
payments, refunds, invoices, invoice register, payables, commissions, notifications).

Each bug lists **where**, **how to reproduce**, **impact**, and a **suggested fix**.
Severity: 🔴 High (money/data integrity or customers blocked) · 🟠 Medium (inconsistent state, admin confusion) · 🟡 Low (cosmetic / latent).

---

## 0. State machine inventory (reference)

| # | Machine | Storage | States | Driven by |
|---|---------|---------|--------|-----------|
| 1 | Order status | `orders.status` | unprocessed, quotation_sent, processed, dispatched, delivered, returned, refunded, cancelled, converted | `Order::ALLOWED_TRANSITIONS`, `OrderService::changeStatus` (often with `$override = true`) |
| 2 | Inquiry → Order conversion | `orders.type` + `checkout_token` + `source_inquiry_id` | inquiry(token live) → token consumed → order created → inquiry converted | `CartController::initOrder`, `OrderService::onPaymentConfirmed` |
| 3 | Payment lock | `orders.is_paid` + `financial_locked_at` | unpaid → paid (one-way) | PayPal capture, `markAsPaid`, `confirmPayment` |
| 4 | Merge | `orders.is_merged` + `merged_into_order_id` | standalone → merged | `OrderService::mergeOrders` |
| 5 | Delivery schedule | `order_delivery_schedules.status` | pending → completed / cancelled | `changeStatus`, `MarkOrderDeliveredJob` |
| 6 | Item return | `order_items.return_status` | none ⇄ partially_returned ⇄ returned | `OrderService::markItemReturned` & co. |
| 7 | Payment | `payments.status` (+ reversal row) | pending → confirmed → (reversed via child row) | `FinanceService` |
| 8 | Refund | `refunds.status` | pending → confirmed | `FinanceService::confirmRefund` |
| 9 | Invoice | `invoices.status` | draft → issued → voided (draft → voided too) | `InvoiceService` |
| 10 | Invoice register | `finance_invoices.payment_status` | unpaid / partially_paid / paid (derived) | `FinanceService::syncInvoiceRegister` |
| 11 | Order payable | `order_payables.status` | unpaid / partial / paid (derived) | `OrderPayoutService` |
| 12 | Commission entry | `commission_entries.status` | pending → payable → paid (`earned` referenced, never set) | `CommissionService` |
| 13 | Commission batch | `commission_payout_batches.status` | (draft →) paid | `CommissionService::settle` |
| 14 | Notification log | `order_notifications.status` | queued / sent / failed | `NotificationService`, `FinanceService::logNotification` |

---

## 🔴 High severity

### BUG-01 — Quote checkout link dies after the first PayPal attempt
**Machine:** #2 Inquiry → Order
**Where:** `app/Http/Controllers/Frontend/CartController.php:228-247` (`initOrder`), `resources/views/frontend/cart/checkout.blade.php:413-488`

`initOrder` clears the inquiry's `checkout_token` **as soon as a local order is created**, before any payment happens. The PayPal JS calls `initOrder` on *every* click of the PayPal button.

**Reproduce**
1. Admin creates an inquiry and sends the checkout link `/checkout/{token}`.
2. Customer clicks PayPal → closes the popup (`onCancel`) *or* the capture fails.
3. Customer clicks PayPal again.
4. `initOrder` looks up the token → not found (it was nulled) → legacy `Inquiry` lookup → `null` → `$items` empty → **422 "No items found for this order."**
5. Reloading `/checkout/{token}` → `Inquiry::...->firstOrFail()` → **404**.

**Impact:** A customer who hesitates once can never pay a quote; admin must regenerate the link. Lost sales.

**Fix:** Don't consume the token at order creation. Consume it (and convert the inquiry) in `onPaymentConfirmed`. Alternatively, reuse the existing unpaid order linked via `source_inquiry_id` instead of creating a new one.

---

### BUG-02 — Customer controls shipping cost on checkout (and quoted order discount is dropped)
**Machine:** #2 Inquiry → Order
**Where:** `CartController::initOrder` (validation `'shipping_cost' => ['required','numeric','min:0']`, items copied at `:229-244`, `createOrder([... 'shipping_cost' => $validated['shipping_cost'] ...])` at `:308-314`)

- `shipping_cost` is taken from the browser form and written into the order. That order's `grand_total` is then what PayPal charges (`PayPalController::createOrder`, "Amount is read from the server", but the server's figure already contains the client-supplied shipping).
- When converting a quoted inquiry, only line items are copied. The inquiry's `order_discount_type` / `order_discount_value` and its admin-quoted `shipping_cost` are **not** carried over.

**Reproduce**
1. POST `checkout.init-order` with `shipping_cost=0` → order total has no shipping → PayPal charges it.
2. Inquiry with a 10% order discount → checkout → customer is charged the undiscounted total.

**Impact:** Revenue loss from free shipping, or overcharging customers versus the quote.

**Fix:** Recalculate shipping server-side with `ShippingService::calculateShipping` for the selected provider/country. For token checkouts, copy the inquiry's order-level discount and its quoted shipping.

---

### BUG-03 — "Mark as paid" double-counts money when partial payments exist
**Machine:** #3 Payment lock / #7 Payment
**Where:** `app/Services/FinanceService.php:111-120` (`recordSettledPayment`), called from `OrderController::markPaid:326-336` and `BackfillSettledPayments`

`recordSettledPayment` only skips when confirmed receipts already **cover** the invoice. Otherwise it records a payment for the **full** invoice total, not the remaining balance.

**Reproduce**
1. Order total $100. Record and confirm a $40 deposit (`is_paid` stays false).
2. Click **Mark as paid** → a new confirmed payment of **$100** is created.
3. Ledger shows $140 received for a $100 order.

**Impact:** Inflated receipts in the ledger, dashboard and invoice register (`amount_paid` 140, status `paid`).

**Fix:** `$amount = invoiceTotal − confirmed − reversed + refunds`. Return `null` if that is ≤ 0.

---

### BUG-04 — Reversing a payment never "unpays" the order
**Machine:** #3 Payment lock, #10 Invoice register
**Where:** `FinanceService::reversePayment:220-261`, `syncInvoiceRegister:295-305`

- `is_paid` / `financial_locked_at` is one-way. Nothing sets it back to false. After a reversal the order stays locked, `processed`, with commissions and payables still live.
- The original payment keeps `status = 'confirmed'`. The reversal row has `status = 'reversed'`. `syncInvoiceRegister` sums **only** `confirmed` rows, so after a reversal `finance_invoices.payment_status` stays **`paid`** and `balance_due` stays 0.
- Every other query that sums `status = 'confirmed'` (`FinanceInsightService:14-17`, `recordSettledPayment:111`) also ignores reversals. Only one dashboard list (`FinanceController:59`) filters `whereDoesntHave('reversals')`.

**Reproduce:** Pay an order → reverse the payment → order still shows Paid/Locked; the invoice register shows Paid with $0 due; client insight still counts the money.

**Impact:** Paid status and reports are wrong after chargebacks or corrections. The order can't be edited, re-paid or re-processed.

**Fix:** Give reversed originals a terminal status (e.g. `reversed_out`), or always sum `confirmed + reversed`. After a reversal, recompute net receipts. If they fall below `grand_total`, unlock the order (`is_paid=false`, `financial_locked_at=null`), with an audit entry.

---

### BUG-05 — Commission payouts are impossible (recipient is always NULL)
**Machine:** #12 Commission entry, #13 Commission batch
**Where:** `app/Services/CommissionService.php:23-24` vs `:57`

`calculate()` always creates entries with `recipient_id = null`. `settle()` rejects any entry where `$entry->recipient_id !== (int) $data['recipient_id']`. `null !== 5` is always true, so **every allocation throws** "An allocation is invalid…".

**Impact:** Commission entries are stuck in `pending` forever. The Commission Payout screen can't record any payout.

**Fix:** Assign a recipient when the commission is calculated (e.g. from the order's CSR/creator or a setting), or allow claiming null-recipient entries in `settle()`.

---

### BUG-06 — Deleting an order with a pending delivery schedule causes an endless job loop
**Machine:** #5 Delivery schedule
**Where:** `OrderService::deleteOrder:430-439`, `routes/console.php:13-18`, `MarkOrderDeliveredJob:35-39`

`deleteOrder` soft-deletes the order with **no state checks**. The scheduler picks every `pending` schedule whose date has passed. The job does `Order::lockForUpdate()->find()`, which excludes soft-deleted rows, gets `null`, and returns **without closing the schedule**.

**Reproduce:** Dispatch an order → delete it → once `expected_delivery_at` passes, a job is queued **every 5 minutes, forever**.

The same missing guard also lets admins delete paid, dispatched or invoiced orders. That leaves orphaned payments, ledger entries, payables and invoices pointing at a trashed order.

**Fix:** In `deleteOrder`, refuse to delete when `is_paid`, when there are confirmed payments, or when an invoice is issued. Cancel any pending delivery schedule. In the job, mark the schedule `cancelled` when the order is missing.

---

### BUG-07 — Paid orders can be merged away, orphaning their money
**Machine:** #4 Merge, #3 Payment lock
**Where:** `Order::canBeMerged:346-360`, `OrderService::mergeOrders:381-427`

`canBeMerged()` checks status, `is_merged` and issued invoices, but **not `is_paid` or existing payments**. Only the *target* is checked for the financial lock.

**Reproduce:** Order A is paid by bank transfer, still `processed`, with only a draft invoice. Merge A into unpaid order B.
- A's items move to B, so B's total rises and B is still unpaid.
- A keeps its `grand_total` (never recalculated), its payments, its ledger entries and its `is_paid = true`, but it has **zero items**.
- A disappears from the order list (`whereNull('merged_into_order_id')`).

Other gaps in the same flow:
- The target's state isn't validated. You can merge into a cancelled, delivered, converted or already-merged order, or mix inquiries with orders.
- Source draft invoices and inquiry `checkout_token`s remain live. A merged inquiry's link opens an empty checkout.
- `merged_order_ids` stores the **requested** IDs, including any that were filtered out.
- No row locks are taken on the target or sources.

**Fix:** Block sources that are `is_paid` or have payments, and validate the target with the same rules (plus `!is_merged` and the same `type`). Recalculate source totals. Void source draft invoices and null their tokens. Store only `$sourceOrders->pluck('id')`. Use `lockForUpdate`.

---

## 🟠 Medium severity

### BUG-08 — Cancelled / converted inquiries keep a working checkout link
**Machine:** #1 + #2
**Where:** `OrderService::createOrder:37` (token is created for every inquiry), `cancelOrder:364-377`, `OrderController::generateCheckoutLink:385-407`, `CartController::checkout:70`

- `cancelOrder` never clears `checkout_token`, so the link e-mailed at creation still works after cancellation. `generateCheckoutLink` refuses cancelled orders, but the old token is still valid.
- `generateCheckoutLink` checks only `is_paid` and `cancelled`. A `converted` inquiry, whose customer already paid through a child order, can get a new link. That lets the customer pay **twice** and creates a duplicate order.
- `checkout` and `initOrder` look up a token with `type='inquiry'` only. They never check the inquiry's status.

**Fix:** Clear the token on cancel, convert and merge. In checkout, require `status ∉ {cancelled, converted}` and `!is_merged`.

---

### BUG-09 — An unpaid order in any status can be cancelled from the customer side
**Machine:** #1 Order status
**Where:** `PayPalController::cancelPending:250-284`

The endpoint uses `override = true` and only checks `!is_paid`, `type === order` and "not already cancelled". If an admin has moved an unpaid order to `processed` or `dispatched` (e.g. cash on delivery or bank transfer pending), anyone holding its `pay_token` (the customer) can cancel it. This bypasses `isCancellable()` and the issued-invoice guard in `cancelOrder`. The reason is passed as `['notes' => ...]`, but `changeStatus` reads `cancellation_reason`, so **the reason is lost** (`cancellation_reason = null`).

**Fix:** Only allow cancellation from `unprocessed`. Pass `cancellation_reason`.

---

### BUG-10 — Cancelled orders can become "paid" (PayPal capture or admin)
**Machine:** #1 + #3
**Where:** `PayPalController::createOrder:63`, `capturePayment:126-175`, `OrderService::markAsPaid:317-336`

None of these check `status`. `cancelPending` and `capturePayment` don't share a lock, so a late capture or an admin "Mark as paid" on a cancelled order produces `is_paid = true` with `status = cancelled`. `onPaymentConfirmed` can't move cancelled → processed, so the order stays cancelled but paid, and **no refund is created** (see BUG-12). The same applies to `markPaid` on an **inquiry**: it gets paid and moved to `processed`, but it's still type `inquiry`.

**Fix:** Refuse payment when the status is `cancelled` or `converted`, or when the type isn't `order`. In `cancelPending`, re-read the order with `lockForUpdate` and bail out if `is_paid`.

---

### BUG-11 — Every PayPal click creates a new order (and sends "order created" e-mails)
**Machine:** #1 / #2
**Where:** `checkout.blade.php:413-438` → `CartController::initOrder` → `OrderService::createOrder:71-88`

- Each `createOrder` callback creates a fresh `ORD-` order. Its `afterCommit` hook sends the **admin order alert and the customer "order created" e-mail before any payment**.
- Only `onCancel` cleans up. `onError`, failed captures (`onApprove` catch), closed tabs and network errors leave `unprocessed`, unpaid orders behind, and nothing ever expires them.

**Fix:** Reuse the in-flight `localOrderId` on retries. Send "order created" mail only after capture. Add a scheduled cleanup that cancels unpaid `unprocessed` web orders older than N hours.

---

### BUG-12 — Refund machine is unreachable; order `refunded`/`returned` statuses are disconnected from money
**Machine:** #1, #6, #8
**Where:** no `Refund::create` anywhere in `app/`; `FinanceService::confirmRefund` is routed (`routes/web.php:107`) but nothing creates a pending refund.

- Setting order status to `refunded` (allowed from delivered, returned or cancelled) records **no refund**, and receipts and profit stay as-is. `FinanceReportService` and others just exclude `refunded` orders, so a real refund is never reflected in the ledger.
- `cancelled → refunded` is allowed even for **unpaid** orders.
- Marking all items returned doesn't move the order to `returned`. Setting the order to `returned` doesn't touch items. Once the order is `returned` or `refunded`, `isReturnEligible()` is false, so items **can't** be marked returned any more.
- `confirmRefund` checks the original payment is `confirmed`. A reversed original is still `confirmed` (BUG-04), so the same money can be both reversed and refunded once refunds exist.

**Fix:** Add a "Record refund" action that creates a `Refund` and drives the order to `refunded`. Allow `refunded` only when `is_paid`. Include `returned` and `refunded` in `isReturnEligible()`, or derive the order's return status from its items. Exclude reversed payments in `confirmRefund`.

---

### BUG-13 — Commission entry status is reset on recalculation
**Machine:** #12
**Where:** `CommissionService::calculate:23-31`, called from `FinanceService::initializeSettledOrderFinance` (runs on every `confirmPayment` / `recordSettledPayment` once the order is paid)

`updateOrCreate` overwrites `status => 'pending'` and `adjusted_amount`, but keeps `paid_amount`. Once BUG-05 is fixed, a partially or fully paid commission would revert to `pending` (or end up with `paid_amount > adjusted_amount`) whenever another payment is confirmed. `FinanceController:41` also queries an `earned` status that is never set.

**Fix:** Recompute status from `paid_amount` vs `adjusted_amount`, as `OrderPayoutService::status()` does, and don't recreate entries that already have payouts. Remove `earned` or implement it.

---

### BUG-14 — Draft invoice snapshots go stale, and settled payments follow them
**Machine:** #9 Invoice
**Where:** `InvoiceService::issueInvoice:53-80`, `FinanceService::ensureIssuedInvoice:176-186` / `recordSettledPayment:108-120`

A draft invoice freezes `financial_snapshot` at generation time. The order stays editable (it isn't locked until paid), and `issueInvoice` **doesn't rebuild the snapshot**. `recordSettledPayment` then charges the *invoice's* `grand_total`, not the order's.

**Reproduce:** Generate a draft invoice ($100) → edit the order to $120 → Mark as paid → the invoice is issued at $100, the payment recorded is $100, and the order total is $120.

Also, PayPal capture calls `generateInvoice(..., 'issued')` **without checking `hasActiveInvoice()`**. If an admin draft already exists, the order ends up with two active invoices.

**Fix:** Rebuild the snapshot on issue, or block order edits while a draft exists. In the PayPal path, use `ensureIssuedInvoice`.

---

### BUG-15 — Voiding an invoice on a paid order leaves payments and register inconsistent
**Machine:** #9, #10
**Where:** `InvoicePolicy::void`, `Invoice::isVoidable` (`draft|issued`), `syncInvoiceRegister:297`

A paid order's issued invoice can be voided. Payments still reference it via `invoice_id`, and `syncInvoiceRegister` skips voided invoices, so the `finance_invoices` row is frozen with its old values. The audit log always records `old status: issued`, even when a draft was voided.

**Fix:** Block voiding invoices that have confirmed payments, or move those payments to the replacement invoice. Log the real old status.

---

### BUG-16 — "payment_received" notifications are logged but never sent
**Machine:** #14
**Where:** `FinanceService::logNotification:339-358`

This creates an `order_notifications` row with `status = 'queued'`, but there is no Mailable and no worker that processes `queued` rows. Conversely, `NotificationService::notify` writes `status = 'sent'` right after `Mail::queue()`, i.e. when the mail is only *queued*, not actually sent.

**Fix:** Send a real `PaymentReceivedMail`, or drop the row. Record `queued` in `NotificationService` and update it from a `MessageSent` listener.

---

## 🟡 Low severity / latent

### BUG-17 — Manual "Delivered" never sets `delivered_at`
`OrderService::changeStatus` sets `delivered_at = null` on dispatch, but only `MarkOrderDeliveredJob` ever sets it. Orders marked delivered by an admin have `delivered_at = NULL`. **Fix:** set `delivered_at = now()` when `$newStatus === delivered`.

### BUG-18 — Override transitions leave side-state stale
`OrderController::updateStatus` lets admins override **any** transition. That includes moving away from `converted` (only the *target* is blocked by `Rule::notIn`) and `delivered → processed`. Side state isn't reset: the delivery schedule stays `completed`, `delivered_at`, `cancelled_at`/`cancelled_by` and `tracking_number` keep their old values, and moving out of `cancelled` keeps the cancellation fields. **Fix:** clear the cancel and delivery fields when leaving those states. Never allow leaving `converted`.

### BUG-19 — `changeStatus` mutates the model before validating dispatch input
`OrderService.php:250-258`: `$order->status = $newStatus` is set *before* the tracking-number check throws. The model in memory is left dirty with the wrong status. Harmless today, but any later `save()` on that instance (e.g. in a listener) would persist it. **Fix:** validate first.

### BUG-20 — `recordSettledPayment` silently drops the `$note`
`FinanceService.php:105` closure `use ($order, $method, $reference, $user)` omits `$note`. `$note ?? '...'` then always takes the default, so the admin's "Recorded on admin mark-as-paid (cash)" text is lost. **Fix:** add `$note` to `use`.

### BUG-21 — Order `type` can be flipped on paid or converted orders
`OrderService::updateOrder:104-128` always allows changing `type`, even when financially locked:
- order → inquiry: keeps the `ORD-` number, gets no checkout token, and the order disappears from the Orders list.
- inquiry → order: keeps the old `checkout_token`, which then silently stops working because checkout filters `type='inquiry'`.

**Fix:** Allow only inquiry → order, and only while unpaid. Null the token on promotion.

### BUG-22 — Notifications fire inside the payment transaction
`confirmPayment` → `markAsPaid` → `onPaymentConfirmed` → `changeStatus` → `NotificationService::notify` runs **inside** `DB::transaction`. With a non-database queue driver (or `sync`), the "Order processed" e-mail goes out even if the transaction later rolls back. **Fix:** wrap `notify` in `DB::afterCommit`.

### BUG-23 — Legacy `Inquiry` machine never completes
`inquiries.status` goes pending → replied → checkout_sent. `completed` is never set, and its `checkout_token` is never cleared, so the link works indefinitely and any number of orders can be placed from it. **Fix:** set `completed` and null the token on successful payment, or retire the legacy table.

### BUG-24 — Dead schema
`vendor_payables`, `distributor_payables`, `vendor_payout_batches`, `distributor_payout_batches` (statuses `not_due` and `draft`) have no models or code paths. `commission_payout_batches.status` defaults to `draft` and has `approved_by`, but batches are always created directly as `paid` with `approved_by = recorded_by` (no maker/checker). **Fix:** drop the tables, or implement the approval step.

---

## Suggested priority order

1. **BUG-02** (price tampering) and **BUG-03** (double-counted receipts): direct money impact.
2. **BUG-01**, **BUG-08**, **BUG-11**: checkout lifecycle; customers blocked or able to pay twice.
3. **BUG-04**, **BUG-07**, **BUG-10**, **BUG-12**: payment-lock consistency.
4. **BUG-05**, **BUG-13**: commissions currently non-functional.
5. **BUG-06**: background job loop.
6. Remaining medium and low items.

A structural fix that would prevent most of these: move every transition (order status, payment lock, merge, invoice, refund) behind one service per machine. Each service would check its guards against **all** related state, including payments, invoices, `type` and `is_merged`. It would also run its side effects (tokens, schedules, notifications after commit) in one place, rather than spreading them across controllers with `override = true`.
