# Handicraft Nepal — Product & Feature Guide for UI/UX Designers

This document explains **every feature in the Handicraft Nepal project** from a design point of view: who uses it, which screens exist, what each screen contains, how users move between screens, and which states (empty, loading, error, success) each screen needs.

It is written for a UI/UX designer who has not read the code. File paths are included only so a designer can ask a developer "show me this screen".

---

## Table of Contents

1. [What the product is](#1-what-the-product-is)
2. [Who uses it (personas)](#2-who-uses-it-personas)
3. [Site map](#3-site-map)
4. [Storefront (public website)](#4-storefront-public-website)
5. [Key customer journeys](#5-key-customer-journeys)
6. [Admin dashboard (back office)](#6-admin-dashboard-back-office)
7. [Finance module](#7-finance-module)
8. [Roles & permissions (what each staff member sees)](#8-roles--permissions-what-each-staff-member-sees)
9. [Emails the system sends](#9-emails-the-system-sends)
10. [Shipping calculation (how the price is worked out)](#10-shipping-calculation-how-the-price-is-worked-out)
11. [SEO & AI visibility features](#11-seo--ai-visibility-features)
12. [Current design system](#12-current-design-system)
13. [Statuses, badges and colour meanings](#13-statuses-badges-and-colour-meanings)
14. [States every screen should design for](#14-states-every-screen-should-design-for)
15. [Known UX gaps & opportunities](#15-known-ux-gaps--opportunities)
16. [Glossary](#16-glossary)

---

## 1. What the product is

Handicraft Nepal is an **online store for Nepali handicrafts**: Buddhist statues, paintings, thangkas, singing bowls and similar items. Most items are heavy, fragile, handmade and shipped internationally.

Because international shipping for these items is expensive and varies a lot, the business works in **two ways**:

| Mode | How it works | When it's used |
|---|---|---|
| **Inquiry / Quote (main mode)** | The buyer asks about a product or requests a quote. Staff reply by email, confirm shipping, then send the buyer a **private checkout link** to pay. | Default for most products. |
| **Order Now (direct purchase)** | The buyer adds to cart, gets an automatic shipping price at checkout, and pays with **PayPal** immediately. | Only on products where staff have switched "Order Now" on, and only when PayPal is enabled. |

The system has two separate sides:

- **Storefront** — the public shop that customers see.
- **Admin dashboard** — the back office used by staff to manage products, inquiries, orders, shipping, invoices, finance, content and staff accounts. It can run on its own sub-domain (for example `dashboard.example.com`).

Currency shown to customers is **USD ($)**. Internal finance reports use **NPR (Nepali Rupees)**.

---

## 2. Who uses it (personas)

### Customers (storefront)

| Persona | Goal | Design priorities |
|---|---|---|
| **International collector / buyer** | Find an authentic piece, understand size and weight, know the shipping cost, buy safely. | Trust signals, big product images with zoom, clear dimensions, clear shipping estimate, prominent inquiry button. |
| **Spiritual / gift shopper** | Browse by category (statues, singing bowls), compare items. | Easy category navigation, filters, sort, readable descriptions. |
| **Wholesale / bulk buyer** | Buy several units, negotiate. | Minimum quantity, quote requests, WhatsApp contact. |
| **Mobile visitor** | Browse quickly, contact by WhatsApp. | Mobile category menu, tap-to-chat WhatsApp, simple forms. |

Customers **do not create accounts**. There is no customer login, sign-up, wishlist or order history page for customers. They are identified by email.

### Staff (admin dashboard)

| Persona | Typical tasks |
|---|---|
| **Super Admin / Owner** | Everything, including staff accounts, roles, maintenance mode, PayPal on/off. |
| **Admin** | Day-to-day: products, categories, orders, inquiries, shipping, settings. |
| **Editor** | Products, categories, blog content. |
| **Operations Staff** | Orders, inquiries, clients, shipping. |
| **Finance** | Payments, invoices, profit, payouts, vendors, rates. |
| **Viewer** | Read-only access to the dashboard (can look, cannot change anything). |

---

## 3. Site map

### Storefront

```
Home / Shop (/)                      ← product catalogue with category sidebar
├── Products (/products)
│   └── Product detail (/products/{product})
├── Category page (/categories/{category})   ← SEO landing page with FAQ
├── Cart (/cart)
├── Checkout (/checkout)              ← "Checkout" (PayPal on) or "Get a Quote" (PayPal off)
│   ├── Private checkout (/checkout/{token})  ← link sent by staff after an inquiry
│   ├── Order success (/checkout/success/{order})
│   └── Quote success (/quote/success)
├── Blog (/blog)
│   └── Blog post (/blog/{post})
├── About Us (/about-us)
├── Contact (/contact)
├── Shipping Policy (/shipping-policy)
├── Returns Policy (/returns)
├── Maintenance page                  ← shown to everyone when the shop is paused
└── Error pages (401, 403, 404, 419, 429, 500, 503)
```

### Admin dashboard

```
Login (/login)
Dashboard (/admin)
├── Categories            (+ sub-categories, nested)
├── Products              (+ Bulk import/export, image ZIP upload)
├── Inquiries             (orders list filtered to type = inquiry)
├── Clients               (buyer profiles)
├── Orders                (create, view, edit, status, returns, merge)
│   └── Invoices          (view, PDF, issue, void)
├── Shipping
│   ├── Zones
│   ├── Providers         (+ one page per provider, e.g. DHL)
│   └── Rates
├── Blog
├── About Us page
├── Site Settings
├── Finance (collapsible group)
│   ├── Overview
│   ├── Receipts & payments   (badge with number of payments awaiting confirmation)
│   ├── Profit
│   ├── Payouts
│   ├── Receivables
│   ├── Sales
│   ├── Client lookup
│   ├── Finance settings
│   ├── Rates
│   └── Vendors
├── Admin Users           (Super Admin only)
├── Roles                 (Super Admin only)
└── "View live store" link (opens the storefront in a new tab)
```

---

## 4. Storefront (public website)

### 4.1 Global header

Present on every storefront page.

- **Logo** (uploaded by admin). If no logo is uploaded, the **site name** is shown as text.
- **Search bar** — placeholder "Search handcrafted masterworks…". Searches product names.
- **Navigation links** — Products, Blog, About Us.
- **Cart icon** with item count badge ("My Cart" on mobile).
- **Flash messages** — success/error banners (e.g. "Added to cart").
- If a staff member is logged in, an **admin edit button** appears on product pages (see 4.11).

### 4.2 Global footer

- Footer logo.
- **Quick Links**: Blog, About Us, Contact, On Sale, Shipping Policy, Returns Policy.
- **Contact info**: business address, phone, email, business hours (all edited in Site Settings).
- **"Scan to Connect"** — QR code image (usually WhatsApp) with "Tap to chat on WhatsApp" link on mobile.
- Official social profile links (if set).

### 4.3 Home / Shop page (`/`)

The main catalogue.

**Left: Category sidebar**
- Lists all categories.
- Sub-categories can be **nested several levels deep** (Category → Sub-category → Child sub-category).
- **Desktop:** sub-categories open in a **fly-out hover menu**.
- **Mobile:** a "Categories" button opens an **expandable inline list** with toggle arrows ("Toggle subcategories").

**Top of content area**
- **Breadcrumb** (Shop › Category › Sub-category).
- **Page title** — "All Products" or the selected category name.
- **Sub-category chips** — quick links to the children of the current category.
- **Filter dropdown**: All Products, Most Sold, Discounted. (Other filter tabs used by the carousels: New Arrivals, Featured, Recommended, On Sale.)
- **Sort dropdown**: Newest, Oldest, Price Low→High, Price High→Low, Name A→Z, Name Z→A.
- **Clear** link to reset filters.

**Product grid**
- Product cards: image, name, price, **sale price with strikethrough** original and **"Sale" badge**/discount %.
- Cards lift slightly on hover.
- **"Load More"** button at the bottom (not numbered pagination).

**Homepage carousels**
- Products can be flagged by admin as **New Arrival, Featured, Recommended, On Sale**, each with a **carousel priority** number that decides the order.

### 4.4 Category page (`/categories/{category}`)

An SEO landing page for each category.

- Breadcrumb (Home › Category).
- H1 "**{Category} Handicrafts**" and category description.
- **"Frequently asked questions"** block — visible Q&A for statues, paintings, thangkas and singing bowls.
- Sub-category links.
- "{Category} products" grid.

### 4.5 Product detail page (`/products/{product}`)

The most important page for conversion.

**Image area**
- Main image with **hover zoom** (a magnified side panel appears on desktop).
- **Thumbnail strip** for gallery images (main, secondary, and additional images).
- "No Image" placeholder when there is no photo.

**Info area**
- Product name (H1), short description.
- Price; if discounted, both **Normal** and **Sale** prices are shown.
- **Product Specifications** table: Dimensions (L × W × H in cm), Weight (kg), Material, SKU. *(Showing real dimensions is a business requirement because shipping depends on them.)*

**Purchase box — only if "Order Now" is enabled for this product**
- **Live Total** — updates as quantity changes (e.g. "$120.00 × 3").
- **Quantity stepper** (−/+) that cannot go below the product's **minimum quantity**.
- **Add to Cart** button.
- Helper text: "Free shipping calculation at checkout."

**Inquiry box — on every product**
- **"Make an Inquiry"** button (must be prominent; this is the main sales path). Clicking it expands a form titled "Interested? Send us an inquiry":
  - Full Name, Email Address, Phone Number, Country, Address Line, City, Zip Code, Message ("I am interested in this product…").
  - Address and country are collected because staff need them to calculate shipping.
- **WhatsApp button** (if a WhatsApp number is set) — opens WhatsApp with a pre-written message containing product name, SKU, price and page link. The message wording is editable by admin.

**Below the fold**
- **"Artisan Notes & Craft Details"** — long description.
- **"You May Also Admire"** — related products from the same category (with Sale badges).

### 4.6 Cart (`/cart`)

Title: "Artisan Cart". The cart is stored in the browser session (no login).

- Each line: image, name, dimensions, weight, unit price (with strikethrough if discounted), quantity control, line subtotal, remove button.
- Minimum quantity is enforced.
- **Cart Summary** panel with "Subtotal Estimate" and a button to continue to checkout.
- **Empty state**: "Your Cart is Empty" with a link back to the shop.

### 4.7 Checkout (`/checkout`)

The page title changes depending on whether online payment is switched on:

- **PayPal enabled** → "**Checkout**"
- **PayPal disabled** → "**Get a Quote**"

**Sections**
1. **Contact Information** — Full Name, Email Address, Phone.
2. **Shipping Destination** — Street Address, City, Postal/Zip Code, Country/Territory (dropdown).
3. **Shipping Method** — appears after the country is chosen. Rates are fetched live (AJAX) and shown as radio options: courier name (DHL, FedEx, Aramex…), zone, and price.
   - **Loading** state while rates load.
   - **"Over Weight"** warning banner if the parcel is heavier than any rate band.
   - Error text if no rate exists for that country.
4. **Payment**
   - PayPal on: "**Pay Now with PayPal**" (PayPal buttons).
   - PayPal off: "**Request Your Personalized Quote**" (submit button).
5. **Order Summary** (side panel): items, Subtotal, Shipping, **Estimated Total**.

**Private checkout link (`/checkout/{token}`)** — when staff send a buyer a checkout link after an inquiry, this same page opens with the buyer's **details and items already filled in**.

### 4.8 Success pages

- **Order success** — shown after PayPal payment. Protected by a secret token so other people can't view it.
- **Quote Request Received** — shown after a quote request. Contains a "What happens next?" list:
  1. Our logistics team verifies real-time courier weight and crating options.
  2. We dispatch a personalized invoice and one-click payment link directly to your inbox.
  3. You review the final rate and complete your order securely at your leisure.

### 4.9 Blog (`/blog`, `/blog/{post}`)

- **List page**: featured image, title, excerpt, author, published date, reading time; search box; pagination.
- **Post page**: full article, related posts.
- Only **published** posts are visible; drafts are hidden.

### 4.10 Content pages

| Page | Content source |
|---|---|
| **About Us** (`/about-us`) | Built in admin "About Us page" editor: hero heading, intro, hero image, and any number of sections. Ends with a call-to-action (e.g. "Shop handcrafted Buddhist statues"). |
| **Contact** (`/contact`) | "Customer Care / Contact Us" with address, phone, email, hours, WhatsApp from Site Settings. |
| **Shipping Policy** | Text from Site Settings. |
| **Returns Policy** | Text from Site Settings ("Returns & Refunds Policy"). |

### 4.11 Storefront quick-edit (staff only)

When a logged-in staff member with product permission views a product page, an **edit button** (with a "liquid glass" effect) appears. It opens an **"Admin quick edit" side panel** to change the product's name, category/sub-category, short and full description and other fields **without leaving the storefront**.

### 4.12 Maintenance mode

When switched on by an admin, all public pages show a "**We'll be back soon**" page. The admin dashboard keeps working.

### 4.13 Error pages

Custom pages for 401, 403 (no permission), 404 (not found), 419 (session expired), 429 (too many requests), 500 (server error) and 503 (unavailable).

---

## 5. Key customer journeys

### Journey A — Inquiry (most common)

```
Product page → "Make an Inquiry" → fill form → submit
   → buyer gets a confirmation email; staff get an alert email
   → inquiry appears in Admin › Inquiries (with buyer + product details)
   → staff reply (email is sent to the buyer)
   → staff create/confirm the order, check shipping
   → staff "Send checkout link" (by email or copy for WhatsApp)
   → buyer opens private checkout link (pre-filled) → pays with PayPal
   → Order success
```

### Journey B — Quote request from cart (PayPal off)

```
Product (Order Now) → Add to Cart → Cart → "Get a Quote" page
   → fill contact + destination → choose shipping option → "Request quote"
   → "Quote Request Received" page + confirmation email
   → staff review in Admin › Orders → send quotation + payment link
```

### Journey C — Direct purchase (Order Now + PayPal on)

```
Product → Add to Cart → Cart → Checkout
   → fill details → pick courier → Pay with PayPal
   → Order success page + confirmation email
   → order appears in Admin as paid; invoice is created automatically
```

### Journey D — WhatsApp

```
Product page → WhatsApp button → WhatsApp opens with pre-filled message → conversation happens outside the website
```

### Journey E — After purchase (emails)

```
Quotation sent → Processed → Dispatched (with tracking number & courier) → Delivered
```

---

## 6. Admin dashboard (back office)

### 6.1 Admin layout

- **Dark umber sidebar** on the left with icons and labels; the Finance group is **collapsible** and remembers whether it was open.
- Notification **badges** (e.g. number of payments awaiting confirmation).
- Top bar with user name and **Logout**.
- **"View live store"** link at the bottom of the sidebar.
- Flash notices (success / error) at the top of the content area.
- A shared **"Confirm Deletion"** modal for delete actions.
- When a checkout link is generated, it appears in a highlighted box so staff can copy it.

### 6.2 Login

- Email + password, "Remember me".
- Limited to 5 attempts per minute.
- **No "Forgot password" and no sign-up** — another admin resets passwords.

### 6.3 Dashboard (home)

- Summary cards (product count, category count, inquiry count).
- **Recent Inquiries** and **Recent Orders** lists.
- **"Boutique Management Actions"** / **Maintenance Controller**:
  - Toggle **Maintenance mode** on/off.
  - Toggle **PayPal** on/off (switches checkout between "Checkout" and "Get a Quote").
  - Both require **re-entering the password** in a "Confirm Storefront Action" modal.

### 6.4 Categories

One page for everything (no separate "create" page):

- **Add New Category** form (name, description).
- **Add Sub-Category** (choose parent category).
- **Add Child Sub-Category** (choose parent sub-category) — supports a **multi-level tree**.
- **Existing Categories** table showing the tree, with Edit and Delete.
- Edit pages for category and sub-category, including **SEO fields** (meta title / description).
- **Export categories to CSV.**

### 6.5 Products

**Product list**
- Search by name or SKU, filter by category.
- Thumbnail, name, price, status flags, edit/delete.

**Create / Edit product** — sections:
1. **Basic Information** — Product Name, SKU (unique), Category, Sub-Category (nested select), Vendor, Short Description, Long Description, Material, Minimum Quantity.
2. **Pricing** — Price ($), Discount Price ($) (optional).
3. **Shipping & Dimensions** — Length, Width, Height (cm), Weight (kg).
4. **Media & Details** — Main Image, Secondary Image, Additional Images (multiple).
5. **Homepage Carousel Options** — New Arrival, Featured, Recommended, On Sale + Carousel Priority.
6. **Order Now toggle** — shows/hides "Add to Cart" on the storefront.
7. **SEO fields** — meta title, meta description.

**Bulk tools** (`Products › Bulk`)
- **Product details (CSV)** — download template, download categories list, import CSV (create/update many products), export all products.
- **Product images (ZIP)** — upload a ZIP of images; images are matched to products by SKU.
- Import shows errors per row when something is wrong.

### 6.6 Inquiries

- List of all inquiries (shares the Orders list, filtered to "Inquiry").
- **Inquiry detail**: Customer Information (name, email, phone, address, country), **Product Interest**, message.
- **Reply to Customer** — text box; the reply is emailed to the buyer and shown as "Admin Reply".
- **Send checkout link** — creates a private checkout URL to send by email or WhatsApp.

### 6.7 Clients (buyer profiles)

- Every buyer gets a **Buyer ID** (e.g. `BYR-00001`). Clients are created automatically from inquiries/checkouts or manually by staff.
- List with search (name, email, buyer ID, phone).
- **Client profile**: Contact Details, Primary Address (Shipping), Remarks, and **Order & Inquiry History** table (date, type, products, amount, shipping, status).
- Clients can have a **loyalty tier** assigned automatically based on spending.

### 6.8 Orders (Order Management System)

**Order list** — "Order & Inquiry Management"
- Columns: Type (Inquiry / Order), Client, Date, Status badge, Shipping, Total, Invoice, Actions.
- Filters: type, status, date range (From/To), search by order number or client.
- **Merge orders** — select several orders from the same client and combine them.

**Create / Edit order** — "Create Order / Inquiry"
- General Details (type, client profile).
- **Line Items** — choose product or type a custom item; qty, unit price, weight, L/W/H, per-item discount.
- **Shipping Information** — provider, **calculate shipping** button, shipping cost, tracking number, delivery target (days).
- **Order-level Discount** — percentage or fixed amount.
- Order Notes.
- **Financial Summary** — live subtotal, discounts, shipping, grand total.

**Order detail**
- Client Information, Order Items table (product, price, qty, discount, total).
- **Update Status** dropdown (follows the workflow in section 13).
- Tracking Number, Notes / Inquiry Message.
- **Generate checkout link**.
- **Mark as paid** and **Cancel** (with "Reason for Cancellation").
- **Returns** — return individual items (quantity + reason), "mark all returned", undo return.
- **Invoice** box — generate, issue, download PDF, void.
- **Payments** box — record a payment (amount, currency, method, provider, received on, reference, exchange rate, notes), "Save payment for confirmation", **Confirm receipt**, **Reverse payment** (with reason).
- Link to **Profit & commission** page (finance users).
- Each order has a numbered ID like `ORD-2026-00001`; every change is written to an **audit log**.

### 6.9 Invoices

- Number format `INV-2026-00001`.
- Status: **Draft → Issued → Voided**.
- View page + **downloadable PDF** (printable layout).
- Voiding needs a reason; only one active invoice per order.

### 6.10 Shipping

Three connected settings (see section 10 for the maths):

- **Shipping Zones** — group countries (e.g. Zone 1 = US, UK). Create, edit, delete; **CSV import/export** of country → zone mapping.
- **Shipping Providers** — couriers like DHL, FedEx, Aramex; active/inactive; each provider has its own details page in the sidebar.
- **Shipping Rates** — for each provider + zone + weight range (min–max kg) → price ($). CSV import/export and template download.
- Empty state: "No Rates Available".

### 6.11 Blog

- List with search and Published/Draft filter.
- Create/Edit: title, content (rich text), excerpt, featured image, meta title, meta description, meta keywords, publish status, publish date, priority.

### 6.12 About Us page editor

- **Hero**: heading (the page's single H1), intro, hero image (max 2 MB), image alt text.
- **Sections**: "Add section", each with heading, text and list items ("Add item"), delete.
- **Search listing**: meta title, meta description.
- "Save About Us page".

### 6.13 Site Settings

| Group | Fields |
|---|---|
| **General Settings** | Site Name, WhatsApp Number, WhatsApp Inquiry Message Template (placeholders `{product_name}`, `{sku}`, `{price}`, `{url}`) |
| **Logo Settings** | Navbar Logo, Footer Logo, Favicon, Footer QR Code |
| **Footer Contact Information** | Business Address, Phone Number, Email Address, Business Hours |
| **Policy Content** | Shipping Policy, Returns & Refunds Policy |
| **Trust & AI Visibility** | About content, Official Social Profile URLs |

### 6.14 Admin Users (Super Admin)

- List with search, role and status filters.
- Create / edit / view user; **assign or remove roles**.
- **Activate / deactivate** (inactive users can't log in).
- **Reset password** for another user.
- Shows last login time and IP.

### 6.15 Roles (Super Admin)

- Create/edit roles with display name, system name, description.
- **Permission checklist** per role.
- Super Admin role is locked.
- Role detail shows how many users have it.

---

## 7. Finance module

A dense, data-heavy area for the finance team. Money from customers is in **USD**; reports are in **NPR**, converted using the **Nepal Rastra Bank (NRB)** exchange rate (with a "Get latest" button and manual fallback).

### 7.1 Finance page tabs

| Tab | What it shows |
|---|---|
| **Overview** | Key figures cards, "Needs attention", monthly net profit chart, receipts trend, "Where the money goes" breakdown, payout progress. |
| **Receipts & payments** | Payments awaiting confirmation (badge), recent payments, Record payment, Confirm receipt, Reverse payment. |
| **Profit** | Net profit by order, profit by vendor, recent profit calculations. |
| **Payouts** | Payouts by payee (vendor, CSR, data entry), "Pay outstanding balances" (bulk payout), recent payout payments. |
| **Receivables** | Unpaid order balances by age, largest unpaid orders. |
| **Sales** | Sales figures and charts for a date range. |
| **Client lookup** | Search a client to see their finance summary and loyalty status. |
| **Finance settings** | Reporting currency, commission type/value, loyalty basis. |

Charts used: area chart, bar chart, donut, ring (progress) and sparkline (small inline trend).

### 7.2 Order profit page ("Profit & commission — Order #…")

- Inputs: Product price (USD), Shipping charged (USD), Forex rate (NPR per USD) with **Get latest**, Actual shipping cost (NPR, optional), Vendor.
- Shows an **11-step breakdown** from selling price → gateway fee → vendor cost & commission → CSR → data entry → **net profit**.
- Every calculation is saved as a **version**; "Recalculate" adds a new version and old ones stay in **History**.
- **Payouts (NPR)** section: Pay to, Amount, Method, Paid on, Reference, Notes → Record payment.

### 7.3 Rates and Vendors

- **Rates** — gateway fee %, CSR %, data-entry %, data-entry fixed rate, threshold, "include shipping in commission".
- **Vendors** — suppliers/artisans: Name, Email, Phone, Address, Cost price (% of MRP), Vendor commission (% of cost price), Notes; active/inactive toggle. Products can be linked to a vendor.

### 7.4 Payment approval flow (two people)

```
Staff A records payment (pending) → Staff B confirms → when confirmed payments cover the total, the order becomes "Paid"
```

---

## 8. Roles & permissions (what each staff member sees)

The sidebar and buttons should **only show what the user is allowed to do**. A Viewer sees pages but cannot submit changes.

| Area | View permission | Manage permission |
|---|---|---|
| Dashboard | view_dashboard | — |
| Categories | view_categories | manage_categories |
| Products | view_products | manage_products |
| Inquiries | view_inquiries | manage_inquiries |
| Clients | view_clients | manage_clients |
| Orders | view_orders | manage_orders, override_order_status, merge_orders |
| Invoices | view_finance | manage_invoices, void_invoices |
| Shipping | view_shipping | manage_shipping |
| Blog | — | manage_blog |
| Settings / About / Maintenance / PayPal toggle | — | manage_settings |
| Finance | view_finance | manage_finance, record_payments, confirm_payments |
| Users / Roles | — | manage_users, manage_roles |

Default roles: **Super Admin, Admin, Editor, Viewer, Operations Staff, Finance**.

---

## 9. Emails the system sends

| Email | Recipient | When |
|---|---|---|
| Inquiry confirmation | Buyer | After submitting an inquiry |
| New inquiry alert | Admin | After a buyer submits an inquiry |
| Cart quote | Buyer | After a quote request from the cart |
| Order created / confirmation | Buyer | After an order is placed or paid |
| New order alert | Admin | After an order is placed |
| Inquiry reply | Buyer | When staff reply from the dashboard |
| Quotation sent (with checkout link) | Buyer | Status → Quotation Sent |
| Order processed | Buyer | Status → Processed |
| Order dispatched (tracking + courier) | Buyer | Status → Dispatched |
| Order delivered | Buyer | Status → Delivered (manual or automatic after expected date) |

Email templates use simple inline styles and system fonts for compatibility. They are a good candidate for a branded redesign.

---

## 10. Shipping calculation (how the price is worked out)

Designers don't need to build this, but it explains **why dimensions and address matter** in the UI.

1. Add **4 cm packing buffer** to each side (L, W, H).
2. If the same product is bought several times, the **width is multiplied by quantity**.
3. **Volumetric weight** = L × W × H ÷ 5000 (÷ 6000 if the shipment is over 500 kg).
4. **Chargeable weight** = the **greater** of actual weight and volumetric weight. Different products in one cart are added together.
5. Buyer's **country → zone** (e.g. Zone 1 = US/UK).
6. Find the **rate band** for that provider + zone + weight (e.g. 0–5 kg = $18).
7. Show each available courier with its price; if too heavy → "**Over Weight**".

**Example:** 30 × 20 × 15 cm, 2.5 kg → volumetric ≈ 2.7 kg → chargeable = volumetric → 0–5 kg band → **$18.00**.

---

## 11. SEO & AI visibility features

- Per-product, per-category and per-blog **meta title & description**.
- Open Graph / Twitter card tags and structured data (Product, Organization, FAQ, Blog).
- Category pages with **visible FAQs**.
- Auto-generated `sitemap.xml`, `robots.txt` and `llms.txt` (a summary for AI search tools).
- Only one H1 per page (the About page editor enforces this).
- Image alt text fields.

Design note: keep **FAQ blocks, headings and alt text visible and real** — they are used by search engines.

---

## 12. Current design system

Full details are in `design.md`. Summary:

**Mood:** warm, paper-like, crafted, calm. Storefront feels like a gallery; admin is denser and more practical.

**Typography**
- **Manrope** — body text and interface.
- **Noto Serif** — storefront headings, brand name, some admin titles and big numbers.

**Colours (light theme)**

| Token | Use |
|---|---|
| Background — warm cream/paper | Page canvas |
| Foreground — dark umber | Text |
| Primary — **terracotta** | Buttons, links, selected filters, focus rings |
| Secondary / Muted — light beige | Quiet surfaces, disabled states |
| Accent — saffron tint | Hover / active surfaces |
| Destructive — red | Delete, errors |
| Sidebar — deep umber | Admin navigation |
| Chart colours | Terracotta, forest green, saffron, teal, ruby |

**Shape & motion**
- Base radius 10 px; cards use `rounded-lg/xl/2xl`.
- Cards with subtle border + soft shadow; product cards lift on hover.
- Animations: fade-in-up, scale-in, slide-in, shimmer, skeleton pulse.
- Decorative extras: paper texture, warm gradient text, ornament dividers, glass effect (used on the storefront edit button).
- Print styles for invoices.

**Dark mode** tokens exist but there is **no toggle** in the UI yet.

**Inconsistencies to clean up:** some older admin screens, the maintenance page and error pages still use older colours/fonts (cream `#F5F2EA`, Outfit/Playfair, Nunito). Emails and invoice PDFs have their own styles.

---

## 13. Statuses, badges and colour meanings

### Order status workflow

```
Unprocessed → Quotation Sent → Processed → Dispatched → Delivered
                                                    ↘ Returned → Refunded
                                                    ↘ Refunded
Any early status → Cancelled → Refunded
Inquiry → Converted (turned into a real order)
```

Staff can only move forward one step at a time unless they have "override" permission.

| Status | Badge colour |
|---|---|
| Unprocessed | Gray |
| Quotation Sent | Blue |
| Processed | Yellow |
| Dispatched | Purple |
| Delivered | Green |
| Returned | Orange |
| Refunded | Red |
| Cancelled | Red |
| Converted | Indigo |

> Refunded and Cancelled share the same red — worth separating visually.

### Other statuses

- **Invoice:** Draft, Issued, Voided; payment state Unpaid / Partially paid / Paid.
- **Payment:** Pending, Confirmed, Reversed.
- **Item return:** returned quantity + reason per line.
- **Blog post:** Draft, Published.
- **User:** Active, Inactive.
- **Vendor / Shipping provider:** Active, Inactive.

---

## 14. States every screen should design for

| Screen | States to design |
|---|---|
| Product grid | Loading, results, no results (search/filter), "Load More" loading, end of list |
| Product page | With/without discount, with/without Order Now, with/without WhatsApp, no image, inquiry form open/closed, validation errors, success message |
| Cart | Empty, single item, many items, below minimum quantity |
| Checkout | Country not chosen, loading rates, rates list, no rates for country, **Over Weight**, PayPal mode vs Quote mode, pre-filled (private link), payment error, too many requests |
| Admin tables | Empty, filtered-empty, long lists with pagination, read-only (Viewer) |
| Admin forms | Validation errors, saving, saved, permission denied |
| Imports (CSV/ZIP) | Uploading, success with counts, row-level errors |
| Finance | No data yet, pending items badge, negative values (reversals/refunds) |
| Site-wide | Maintenance mode, error pages, session expired (419) |

---

## 15. Known UX gaps & opportunities

Ideas a designer may want to address:

1. **No customer accounts** — buyers can't see past orders or track shipments on the site; everything is by email.
2. **Inquiry button prominence** — business wants inquiry to be the main call-to-action on every product; check its weight versus "Add to Cart".
3. **Shipping transparency** — explain chargeable/volumetric weight in simple words at checkout; design a clear "Over Weight → contact us" path.
4. **Checkout vs Quote** — the same page changes title and button depending on PayPal; make the difference obvious to buyers.
5. **Order tracking** — tracking number is emailed only; a public tracking page could help.
6. **Dark mode** — tokens exist but no switch.
7. **Legacy styles** — unify maintenance page, error pages, older admin forms, emails and invoice PDF with the current design system.
8. **Status colours** — Refunded and Cancelled both red.
9. **Finance density** — many tables and charts on one page with hash tabs; consider clearer hierarchy and mobile layout.
10. **Mobile admin** — admin is desktop-first; sidebar and wide tables need a mobile pattern.
11. **Currency** — storefront shows USD only; no currency switcher.
12. **Wishlist / compare** — not present; may suit collectors comparing statues.

---

## 16. Glossary

| Term | Meaning |
|---|---|
| **Inquiry** | A buyer's question about a product. Stored like an order with type "inquiry". |
| **Order Now** | Per-product switch that shows "Add to Cart". |
| **Quote** | A request for a final price (including shipping) instead of paying straight away. |
| **Checkout link / token** | A private URL staff send to a buyer to complete payment. |
| **Buyer ID** | Client reference, e.g. `BYR-00001`. |
| **Zone** | A group of countries that share shipping prices. |
| **Provider** | A courier company (DHL, FedEx, Aramex…). |
| **Volumetric weight** | Weight based on box size; used if larger than real weight. |
| **Chargeable weight** | The weight used to price shipping. |
| **MRP** | Maximum retail price (product price in NPR) used for vendor cost. |
| **CSR** | Customer service representative commission. |
| **Vendor** | The artisan/supplier who made the product. |
| **Payout** | Money paid out to a vendor, CSR or data-entry staff. |
| **Forex rate** | USD → NPR exchange rate from Nepal Rastra Bank. |
| **Snapshot** | A frozen copy of figures so old records don't change later. |
| **Maintenance mode** | Temporarily hides the storefront behind a "be right back" page. |
