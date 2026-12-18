<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.google-tag')
    @php
        $defaultTitle = trim($__env->yieldContent('title')) ?: $siteSettings['site_name'] . ' | Handmade Handicrafts';
        $defaultDescription = trim($__env->yieldContent('meta_description')) ?: 'Discover distinctive handicraft items from Nepal.';
        $canonicalUrl = trim($__env->yieldContent('canonical')) ?: url()->current();
        $ogImage = trim($__env->yieldContent('og_image')) ?: ($siteSettings['navbar_logo_url'] ?? null);
        if ($ogImage && !\Illuminate\Support\Str::startsWith($ogImage, ['http://', 'https://'])) {
            $ogImage = url($ogImage);
        }
        $isPrivatePage = request()->routeIs('cart.*', 'checkout*', 'quote.success', 'login', 'register', 'password.*', 'verification.*');
        $socialProfiles = preg_split('/\r\n|\r|\n/', $siteSettings['social_profiles'] ?? '') ?: [];
        $socialProfiles = array_values(array_filter($socialProfiles, fn ($url) => filter_var(trim($url), FILTER_VALIDATE_URL)));
        $organizationSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => url('/') . '/#organization',
            'name' => $siteSettings['site_name'],
            'url' => url('/'),
            'logo' => $siteSettings['navbar_logo_url'] ?? null,
            'description' => 'Handicraft items from Nepal for international buyers.',
            'email' => $siteSettings['footer_email'] ?: null,
            'telephone' => $siteSettings['footer_phone'] ?: null,
            'sameAs' => $socialProfiles ?: null,
        ], fn ($value) => $value !== null && $value !== '');
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $defaultTitle }}</title>
    <meta name="description" content="{{ $defaultDescription }}">
    <meta name="robots" content="@yield('robots', $isPrivatePage ? 'noindex, nofollow' : 'index, follow')">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:site_name" content="{{ $siteSettings['site_name'] }}">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $defaultTitle }}">
    <meta property="og:description" content="{{ $defaultDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $defaultTitle }}">
    <meta name="twitter:description" content="{{ $defaultDescription }}">
    @if($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
        <meta property="og:image:alt" content="{{ trim($__env->yieldContent('og_image_alt')) ?: $defaultTitle }}">
        <meta name="twitter:image" content="{{ $ogImage }}">
    @endif
    <script type="application/ld+json">{!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    @if(!empty($siteSettings['favicon_url']))
        <link rel="icon" type="image/x-icon" href="{{ $siteSettings['favicon_url'] }}">
    @endif
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Instrument+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Instrument+Sans:wght@400;500;600;700&display=swap"
            rel="stylesheet">
    </noscript>
    <style>
        .site-header {
            background-color: rgb(246 241 225 / 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-color: var(--border, #e5e0d8);
        }

        .site-footer {
            background-color: var(--foreground, #2b231d);
            color: var(--background, #fdfbf7);
        }

        .site-footer-muted {
            color: rgba(250, 247, 242, 0.72);
        }

        .site-footer-divider {
            border-color: rgba(250, 247, 242, 0.14);
        }

        h1,
        h2,
        h3,
        .serif {
            font-family: 'Playfair Display', Georgia, serif;
            text-wrap: balance;
        }
    </style>
</head>

<body class="bg-background text-foreground flex flex-col min-h-screen m-0 p-0 selection:bg-primary/25 selection:text-foreground">

    <!-- Header -->
    <header class="site-header sticky top-0 z-50 border-b-2 shadow-sm">
        <div
            class="container mx-auto px-4 sm:px-6 py-4 flex flex-col gap-3 md:gap-6 md:flex-row md:justify-between md:items-center">
            <div class="flex items-center justify-between w-full md:w-auto">
                <!-- Logo / Store Name -->
                <a href="{{ route('home') }}" class="flex min-w-0 items-center space-x-3">
                    @if(!empty($siteSettings['navbar_logo_url']))
                        <img src="{{ $siteSettings['navbar_logo_url'] }}"
                            alt="{{ $siteSettings['site_name'] }}" class="h-12 w-auto object-contain" height="48" fetchpriority="high" decoding="async">
                    @else
                        <span class="truncate text-2xl font-bold font-serif text-truffle-extra-dark tracking-wide">
                            {{ $siteSettings['site_name'] }}
                        </span>
                    @endif
                </a>
                <!-- Mobile quick actions -->
                <div class="flex items-center gap-4 md:hidden">
                    <a href="{{ route('cart.index') }}"
                        class="relative text-foreground hover:text-primary flex items-center gap-1.5 transition-colors duration-200"
                        aria-label="Cart">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        <span class="text-sm font-serif font-medium">Cart</span>
                    </a>
                </div>
            </div>

            <!-- Search, Cart, Profile -->
            <div class="w-full flex items-center justify-center md:flex-1 md:px-8">
                <!-- Search Bar -->
                <div class="w-full max-w-2xl">
                    <form action="{{ route('home') }}" method="GET" class="relative">
                        <input type="text" name="search" placeholder="Search handcrafted masterworks..."
                            value="{{ request('search') }}"
                            class="w-full bg-card border border-border rounded-full py-2.5 sm:py-3 pl-5 pr-12 text-sm sm:text-base text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all duration-200 shadow-xs">
                        <button type="submit" aria-label="Search"
                            class="absolute right-1 top-1/2 transform -translate-y-1/2 p-3 text-muted-foreground hover:text-primary transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Cart -->
            <div class="hidden md:flex items-center justify-end space-x-6 w-full md:w-auto">
                <a href="{{ route('about') }}"
                    class="text-[15px] font-serif font-semibold tracking-tight text-foreground hover:text-primary transition-colors duration-200">About Us</a>
                <!-- Cart -->
                <a href="{{ route('cart.index') }}"
                    class="relative text-foreground hover:text-primary flex items-center gap-2 transition-colors duration-200 group">
                    <svg class="w-6 h-6 transform group-hover:scale-110 transition-transform duration-200" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    <span class="text-[15px] font-serif font-semibold tracking-tight">My Cart</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @if(session('success'))
            <div class="bg-green-premium/20 border-l-4 border-green-premium text-green-premium p-4 container mx-auto mt-4 px-4 sm:px-6"
                role="alert">
                <p class="font-bold">Success</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="site-footer py-12">
        <div class="container mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About Column -->
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        @if(!empty($siteSettings['footer_logo_url']))
                            <img src="{{ $siteSettings['footer_logo_url'] }}"
                                alt="{{ $siteSettings['site_name'] }}" class="h-10 w-auto object-contain" loading="lazy" decoding="async">
                        @else
                            <span class="text-xl font-bold font-serif tracking-wide">
                                {{ $siteSettings['site_name'] }}
                            </span>
                        @endif
                    </div>
                    <p class="site-footer-muted text-sm mb-4 max-w-sm">
                        Curated collection of exquisite handicrafts directly from authentic artisan cooperatives.
                    </p>

                    <!-- Contact Details -->
                    <ul class="site-footer-muted space-y-2 text-sm">
                        @if($siteSettings['footer_address'])
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 mt-1 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{!! nl2br(e($siteSettings['footer_address'])) !!}</span>
                            </li>
                        @endif
                        @if($siteSettings['footer_phone'])
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['footer_phone']) }}"
                                    class="hover:text-gold">{{ $siteSettings['footer_phone'] }}</a>
                            </li>
                        @endif
                        @if($siteSettings['footer_email'])
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <a href="mailto:{{ $siteSettings['footer_email'] }}"
                                    class="hover:text-gold">{{ $siteSettings['footer_email'] }}</a>
                            </li>
                        @endif
                        @if($siteSettings['footer_hours'])
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ $siteSettings['footer_hours'] }}</span>
                            </li>
                        @endif
                    </ul>
                </div>

                <!-- Quick Links Column -->
                <div>
                    <h4 class="font-bold mb-4">Quick Links</h4>
                    <ul class="site-footer-muted space-y-2 text-sm">
                        <li><a href="{{ route('blog.index') }}" class="hover:text-gold">Blog</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-gold">About Us</a></li>
                        @if($siteSettings['footer_email'] || $siteSettings['footer_phone'] || $siteSettings['whatsapp_number'])
                            <li><a href="{{ route('pages.contact') }}" class="hover:text-gold">Contact</a></li>
                        @endif
                        <li><a href="{{ route('home', ['filter' => 'new-arrivals']) }}" class="hover:text-gold">New
                                Arrivals</a></li>
                        <li><a href="{{ route('home', ['filter' => 'featured']) }}" class="hover:text-gold">Featured
                                Products</a></li>
                        <li><a href="{{ route('home', ['filter' => 'on-sale']) }}" class="hover:text-gold">On Sale</a>
                        </li>
                        <li><a href="{{ route('pages.shipping-policy') }}" class="hover:text-gold">Shipping Policy</a>
                        </li>
                        @if($siteSettings['returns_policy'])
                            <li><a href="{{ route('pages.returns') }}" class="hover:text-gold">Returns Policy</a></li>
                        @endif
                    </ul>
                </div>

                <!-- QR Code Column -->
                <div class="flex flex-col items-center md:items-end">
                    @if($siteSettings['footer_qr_code'] && $siteSettings['footer_qr_code']->value)
                        <div class="text-center md:text-right">
                            <h4 class="font-bold mb-4">Scan to Connect</h4>
                            @php
                                $whatsappNumber = $siteSettings['whatsapp_number'] ?? null;
                                $whatsappLink = $whatsappNumber ? 'https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsappNumber) : '#';
                            @endphp
                            <a href="{{ $whatsappLink }}" target="_blank" rel="noopener noreferrer"
                                title="Chat on WhatsApp">
                                <img src="{{ $siteSettings['footer_qr_code_url'] }}"
                                    alt="WhatsApp QR code to chat with {{ $siteSettings['site_name'] }}" loading="lazy"
                                    class="w-32 h-32 object-contain bg-cream p-2 rounded hover:shadow-lg transition cursor-pointer">
                            </a>
                            <p class="site-footer-muted text-xs mt-2">Tap to chat on WhatsApp</p>
                        </div>
                    @endif
                </div>
            </div>
            <div class="site-footer-divider site-footer-muted mt-8 border-t pt-8 text-center text-sm">
                &copy; 2026 {{ $siteSettings['site_name'] }}. All rights reserved.
            </div>
        </div>
    </footer>

    @can('edit-storefront-products')
        @include('partials.admin-product-editor')
    @endcan
</body>

</html>
