<!DOCTYPE html>
<html lang="vi" data-type="product" data-radius="soft">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Linh Kiện — Linh kiện điện tử')</title>
    <meta name="description" content="Tra cứu linh kiện theo SKU, MPN và thông số kỹ thuật. Xem giá theo số lượng, tình trạng tồn và datasheet.">
    <meta name="theme-color" content="#10283e">
    <meta name="page-type" content="product">
    <meta name="site-kind" content="tech">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    @stack('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="page-top" @class([
    'storefront min-h-screen bg-[#f7f9fc] text-slate-900 antialiased',
    'storefront-home' => request()->routeIs('home'),
    'storefront-catalog' => request()->routeIs('products.index', 'categories.show'),
    'storefront-product' => request()->routeIs('products.show'),
    'storefront-cart' => request()->routeIs('cart.index'),
    'storefront-auth' => request()->routeIs('login', 'register', 'password.request', 'password.reset'),
    'storefront-content' => request()->routeIs('promotions.show', 'pages.promotions', 'pages.support', 'pages.returns', 'pages.shipping', 'pages.privacy', 'pages.contact', 'account.*', 'checkout.*'),
])>
    <a href="#store-content" class="store-skip-link">Đến nội dung chính</a>
    <div class="store-announcement">
        <div class="site-announcement-inner mx-auto grid max-w-7xl items-center px-6">
            <p class="site-announcement-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 3v3m6-3v3M9 18v3m6-3v3M3 9h3m-3 6h3m12-6h3m-3 6h3M10 10h4v4h-4z"/></svg>
                <span>Linh kiện cho maker, sinh viên và kỹ sư</span>
            </p>
            <a href="{{ route('pages.shipping') }}" class="site-announcement-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20 12v8H4v-8m-2-5h20v5H2zm10 0v13M12 7H7.5a2.5 2.5 0 1 1 2.3-3.5L12 7Zm0 0h4.5a2.5 2.5 0 1 0-2.3-3.5L12 7Z"/></svg>
                <span>Miễn phí giao hàng từ <strong>{{ number_format(config('store.free_shipping_threshold'), 0, ',', '.') }}₫</strong></span>
            </a>
            <p class="site-announcement-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 3 4.5 6v5.4c0 4.3 2.8 7.8 7.5 9.6 4.7-1.8 7.5-5.3 7.5-9.6V6L12 3Z"/><path d="m8.8 12 2.1 2.1 4.4-4.5"/></svg>
                <span>Sản phẩm chính hãng, chất lượng cao</span>
            </p>
        </div>
    </div>
    <header data-site-header class="site-header sticky top-0 z-40 border-b border-slate-200/80 bg-white shadow-[0_2px_7px_rgba(15,35,65,.04)]">
        <div class="site-header-main mx-auto flex max-w-7xl items-center gap-3 px-4 py-2.5 sm:gap-5 lg:gap-7">
            <a href="{{ route('home') }}" class="site-brand-link flex w-fit shrink-0 items-center gap-2.5" aria-label="Linh Kiện — Trang chủ">
                <x-brand-mark size="size-11" class="site-brand-mark" />
                <span class="leading-tight"><span class="block text-lg font-extrabold tracking-tight text-[#10283e]">Linh Kiện</span><span class="hidden text-[10px] font-medium text-slate-500 sm:block">Kết nối đam mê công nghệ</span></span>
            </a>

            <form action="{{ route('products.index') }}" method="GET" class="site-search-form relative hidden min-w-0 flex-1 md:block" data-search-form data-search-endpoint="{{ route('search.suggest') }}" data-guide-target="search">
                <label class="sr-only" for="site-search">Tìm kiếm linh kiện</label>
                <div class="site-search-control flex items-center rounded-full border border-[#d7e1ef] bg-white p-0.5 shadow-[0_1px_5px_rgba(15,35,65,.05)] focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-100">
                    <button type="submit" aria-label="Tìm kiếm" class="site-search-submit grid size-9 shrink-0 place-items-center rounded-full text-[#10283e] hover:bg-slate-100"><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg></button>
                    <input id="site-search" data-search-input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm kiếm linh kiện, sản phẩm..." class="min-w-0 w-full rounded-full border-0 bg-transparent px-1 py-2 text-sm outline-none focus:ring-0" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="desktop-search-results" autocomplete="off">
                </div>
                <div id="desktop-search-results" data-search-results role="listbox" aria-label="Gợi ý tìm kiếm" aria-busy="false" class="absolute left-0 right-0 top-[calc(100%+7px)] hidden overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl"></div>
            </form>

            <div class="site-header-actions ml-auto flex shrink-0 items-start gap-2 sm:gap-3">
                <div class="flex flex-col gap-1.5" data-shopping-links>
                    <a href="{{ route('cart.index') }}" data-cart-link class="site-cart-link relative flex h-10 items-center gap-2 rounded-xl bg-[#10213d] px-3 text-white shadow-sm hover:bg-[#183c60] sm:px-3.5" aria-label="Giỏ hàng, {{ $navCartProductCount ?? 0 }} sản phẩm">
                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 4h2l2.2 11.1a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L20 9H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                        <span class="hidden text-xs font-semibold sm:inline">Giỏ hàng (<span data-cart-count>{{ $navCartProductCount ?? 0 }}</span>)</span>
                        <span data-cart-count data-cart-badge @if(($navCartProductCount ?? 0) === 0) hidden @endif class="absolute -right-1 -top-1 grid min-w-5 place-items-center rounded-full bg-amber-400 px-1 text-[10px] font-bold text-slate-950 sm:hidden">{{ $navCartProductCount ?? 0 }}</span>
                    </a>
                    <a href="{{ route('account.favorites.index') }}" data-header-favorites class="flex min-h-10 items-center justify-center gap-2 rounded-xl border border-blue-100 bg-white px-2 text-xs font-medium text-[#17345e] transition hover:border-blue-300 hover:bg-blue-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500" aria-label="Sản phẩm yêu thích" @if(request()->routeIs('account.favorites.*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" class="size-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20.8 8.7c0 5-8.8 11-8.8 11s-8.8-6-8.8-11A4.7 4.7 0 0 1 12 6a4.7 4.7 0 0 1 8.8 2.7Z"/></svg>
                        <span class="hidden sm:inline">Yêu thích</span>
                    </a>
                </div>
                @auth
                    <a href="{{ route('account.index') }}" class="site-account-link hidden h-10 max-w-36 items-center gap-2 rounded-lg border border-slate-300 px-3 text-sm font-semibold text-slate-700 hover:border-blue-400 hover:text-[#10283e] sm:flex"><svg viewBox="0 0 24 24" class="size-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/></svg><span class="truncate">{{ auth()->user()->name }}</span></a>
                @else
                    <a href="{{ route('login') }}" class="site-account-link hidden h-10 items-center gap-2 rounded-lg border border-slate-300 px-3 text-sm font-semibold text-slate-700 hover:border-blue-400 hover:text-[#10283e] sm:flex"><svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>Đăng nhập</a>
                @endauth
                <button type="button" data-menu-button aria-expanded="false" aria-controls="mobile-site-menu" class="grid size-10 place-items-center rounded-lg border border-slate-300 text-[#10283e] md:hidden" aria-label="Mở menu"><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            </div>
        </div>

            <form action="{{ route('products.index') }}" method="GET" class="store-mobile-search relative mx-4 mb-3 flex md:hidden rounded-xl border border-slate-300/80 bg-white/85 p-1.5 shadow-sm" data-search-form data-search-endpoint="{{ route('search.suggest') }}" data-guide-target="search">
                <label class="sr-only" for="mobile-site-search">Tìm kiếm linh kiện</label>
                <input id="mobile-site-search" data-search-input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm mã hoặc tên linh kiện" class="min-w-0 flex-1 rounded-lg border-0 px-3 py-2 text-sm focus:ring-0" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="mobile-search-results" autocomplete="off">
                <button class="rounded-lg bg-[#10283e] px-3 text-sm font-semibold text-white">Tìm</button>
                <div id="mobile-search-results" data-search-results role="listbox" aria-label="Gợi ý tìm kiếm" aria-busy="false" class="absolute left-0 right-0 top-[calc(100%+6px)] z-50 hidden overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl"></div>
            </form>

        <div class="site-nav-bar hidden border-t border-slate-100 md:block">
            <nav aria-label="Điều hướng chính" class="site-navigation mx-auto flex max-w-7xl items-center gap-4 px-4 py-1.5 text-xs font-semibold text-[#142747] lg:gap-6">
                <a href="{{ route('home') }}" class="site-navigation-item" @if(request()->routeIs('home')) aria-current="page" @endif><svg class="site-navigation-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg><span>Trang chủ</span></a>
                <a href="{{ route('products.index') }}" class="site-navigation-item" @if(request()->routeIs('products.*')) aria-current="page" @endif><svg class="site-navigation-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4.5 7.5 7.5 4 7.5-4M12 11.5V21M8 5l8 4.4"/></svg><span>Sản phẩm</span></a>
                <details class="store-mega-menu" data-mega-menu>
                    <summary aria-controls="store-mega-panel" @if(request()->routeIs('categories.*')) aria-current="page" @endif>
                        <svg class="site-navigation-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.4"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.4"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.4"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.4"/></svg>
                        <span>Danh mục</span>
                        <svg class="site-navigation-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <div id="store-mega-panel" class="store-mega-panel">
                        <section class="store-mega-categories" aria-labelledby="store-mega-heading">
                            <div class="store-mega-heading">
                                <svg class="store-mega-heading-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="2" y="2" width="8" height="8" rx="2"/><rect x="14" y="2" width="8" height="8" rx="2"/><rect x="2" y="14" width="8" height="8" rx="2"/><rect x="14" y="14" width="8" height="8" rx="2"/></svg>
                                <h2 id="store-mega-heading">Danh mục sản phẩm</h2>
                                <span aria-hidden="true"></span>
                            </div>
                            <div class="store-mega-links">
                                @foreach(($navCategories ?? collect()) as $navCategory)
                                    <a href="{{ route('categories.show', $navCategory) }}" class="store-mega-category-link">
                                        <span class="store-mega-icon category-icon-frame" data-category-icon="{{ $navCategory->slug }}" aria-hidden="true"><x-category-icon :slug="$navCategory->slug" :icon="$navCategory->icon" size="size-6" /></span>
                                        <span class="store-mega-category-name">{{ $navCategory->name }}</span>
                                        <span class="store-mega-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></span>
                                    </a>
                                @endforeach
                            </div>
                            <a href="{{ route('products.index') }}" class="store-mega-all">Xem tất cả sản phẩm <span aria-hidden="true">→</span></a>
                        </section>
                        <aside class="store-mega-feature" aria-label="Gợi ý mua hàng">
                            <span class="store-mega-kicker"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/></svg>Bắt đầu từ những gì bạn cần</span>
                            <strong>Cần chọn linh kiện phù hợp?</strong>
                            <p>Tra cứu thông số, xem giá theo số lượng hoặc gửi yêu cầu tư vấn chi tiết.</p>
                            <a class="store-mega-feature-link" href="{{ route('pages.support') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 0 4 22V5.5Z"/><path d="M4 6v15m5-18v17"/></svg><span>Hướng dẫn mua hàng</span><svg class="store-mega-feature-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>
                            <a class="store-mega-feature-link" href="{{ route('pages.promotions') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9.6 9a2.5 2.5 0 1 1 4.2 1.8c-1.1 1-1.8 1.3-1.8 3"/><path d="M12 17.5v.1"/></svg><span>Khám phá ưu đãi</span><svg class="store-mega-feature-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>
                            <img class="store-mega-art" src="{{ asset('images/footer-chip-widget-optimized.png') }}" alt="" aria-hidden="true">
                        </aside>
                    </div>
                </details>
                <a href="{{ route('pages.promotions') }}" class="site-navigation-item site-navigation-item--promo" @if(request()->routeIs('pages.promotions', 'promotions.*')) aria-current="page" @endif><svg class="site-navigation-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m20.6 13.4-7.9 7.9a2 2 0 0 1-2.8 0l-7.2-7.2a2 2 0 0 1-.6-1.4V5a2 2 0 0 1 2-2h7.7a2 2 0 0 1 1.4.6l7.4 7a2 2 0 0 1 0 2.8Z"/><circle cx="7.5" cy="7.5" r="1.4"/></svg><span>Khuyến mãi</span></a>
                <a href="{{ route('pages.support') }}" class="site-navigation-item" @if(request()->routeIs('pages.support')) aria-current="page" @endif><svg class="site-navigation-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 13v-2a8 8 0 0 1 16 0v2M4 12H3v6h4v-6H4zm16 0h1v6h-4v-6h3zM17 18a5 5 0 0 1-5 3h-2"/></svg><span>Hỗ trợ mua hàng</span></a>
                <a href="{{ route('pages.contact') }}" class="site-navigation-item" @if(request()->routeIs('pages.contact')) aria-current="page" @endif><svg class="site-navigation-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg><span>Liên hệ</span></a>
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="site-navigation-item site-navigation-item--admin">
                            <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3 4 6v5c0 5 3.4 8.4 8 10 4.6-1.6 8-5 8-10V6z"/><path d="M8 12h8m-4-4v8"/></svg>
                            Quản trị
                        </a>
                    @endif
                @endauth
            </nav>
        </div>

        <div id="mobile-site-menu" data-mobile-menu class="hidden border-t border-slate-200 bg-white px-4 py-3 md:hidden">

            <div class="grid gap-1">
                <a class="rounded-xl px-3 py-2 text-sm font-medium text-slate-700" href="{{ route('home') }}">Trang chủ</a>
                <a class="rounded-xl px-3 py-2 text-sm font-medium text-slate-700" href="{{ route('products.index') }}">Sản phẩm</a>
                <details class="store-mobile-category-menu">
                    <summary aria-controls="store-mobile-category-links"><span>Danh mục</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary>
                    <div id="store-mobile-category-links" class="store-mobile-category-links">
                        @foreach(($navCategories ?? collect()) as $navCategory)
                            <a href="{{ route('categories.show', $navCategory) }}"><span class="store-mobile-category-icon" aria-hidden="true"><x-category-icon :slug="$navCategory->slug" :icon="$navCategory->icon" size="size-5" /></span><span>{{ $navCategory->name }}</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>
                        @endforeach
                    </div>
                </details>
                <a class="rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50" href="{{ route('pages.promotions') }}">Khuyến mãi</a>
                <a class="rounded-xl px-3 py-2 text-sm font-medium text-slate-700" href="{{ route('pages.support') }}">Hỗ trợ mua hàng</a>
                <a class="rounded-xl px-3 py-2 text-sm font-medium text-slate-700" href="{{ route('pages.contact') }}">Liên hệ</a>
                @guest<a class="rounded-md px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50" href="{{ route('login') }}">Đăng nhập</a>@endguest
                @auth
                    <a class="rounded-md px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50" href="{{ route('account.index') }}">Tài khoản</a>
                    @if (auth()->user()->role === 'admin')
                        <a class="rounded-md bg-blue-50 px-3 py-2 text-sm font-bold text-blue-900 hover:bg-blue-100" href="{{ route('admin.dashboard') }}">Quản trị</a>
                    @endif
                @endauth
            </div>
        </div>
        <div class="store-scroll-progress" aria-hidden="true"><span data-scroll-progress></span></div>
    </header>

    <aside class="store-category-flyout hidden md:block" aria-label="Danh mục sản phẩm" data-guide-target="store-categories">
        <details class="store-category-flyout-details" data-category-flyout>
            <summary class="store-category-flyout-toggle" aria-label="Danh mục sản phẩm" aria-controls="store-category-flyout-panel">
                <svg viewBox="0 0 24 24" class="store-category-flyout-icon" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/></svg>
                <span class="store-category-flyout-label">Danh mục</span>
                <svg viewBox="0 0 24 24" class="store-category-flyout-chevron" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </summary>
            <span class="store-category-flyout-notch" aria-hidden="true"></span>
            <div id="store-category-flyout-panel" class="store-category-flyout-panel">
                <p class="store-category-flyout-heading">Danh mục sản phẩm</p>
                <a href="{{ route('products.index') }}" class="store-category-flyout-link store-category-flyout-link--all" @if(request()->routeIs('products.index')) aria-current="page" @endif>
                    <span class="store-category-flyout-icon-wrap store-category-flyout-icon-wrap--all" aria-hidden="true"><svg viewBox="0 0 24 24" class="store-category-flyout-all-icon" fill="currentColor"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="8" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/><rect x="13" y="13" width="8" height="8" rx="2"/></svg></span>
                    <span>Tất cả sản phẩm</span>
                    <svg class="store-category-flyout-link-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
                </a>
                @foreach(($navCategories ?? collect()) as $navCategory)
                    <a href="{{ route('categories.show', $navCategory) }}" class="store-category-flyout-link">
                        <span class="store-category-flyout-icon-wrap" aria-hidden="true"><x-category-icon :slug="$navCategory->slug" :icon="$navCategory->icon" size="size-5" /></span>
                        <span>{{ $navCategory->name }}</span>
                        <svg class="store-category-flyout-link-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
                    </a>
                @endforeach
            </div>
        </details>
    </aside>

    @if(session('success') || session('error') || $errors->any())
        <div class="mx-auto mt-4 max-w-7xl px-4" data-flash>
            @if(session('success'))<div role="status" class="mb-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-950">{{ session('success') }}</div>@endif
            @if(session('error'))<div role="alert" class="mb-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-900">{{ session('error') }}</div>@endif
            @if($errors->any())<div role="alert" class="mb-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900"><p class="font-bold">Vui lòng kiểm tra lại thông tin:</p><ul class="mt-1 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        </div>
    @endif

    <main id="store-content" tabindex="-1" class="min-h-[60vh]">
        <p data-favorite-feedback role="alert" hidden class="mx-auto mt-4 max-w-7xl rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"></p>
        @yield('content')
    </main>
    <nav class="store-mobile-navigation" aria-label="Điều hướng nhanh">
        <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m3 10 9-7 9 7v10H5V10M9 20v-7h6v7"/></svg><span>Trang chủ</span></a>
        <a href="{{ route('products.index') }}" @if(request()->routeIs('products.*', 'categories.*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg><span>Sản phẩm</span></a>
        <a href="{{ route('cart.index') }}" data-cart-link @if(request()->routeIs('cart.*', 'checkout.*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 4h2l2 12h12l2-9H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg><span>Giỏ hàng <b data-cart-count data-cart-badge @if(($navCartProductCount ?? 0) === 0) hidden @endif>{{ $navCartProductCount ?? 0 }}</b></span></a>
        <a href="{{ route(auth()->check() ? 'account.index' : 'login') }}" @if(request()->routeIs('account.*', 'login', 'register', 'password.*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg><span>Tài khoản</span></a>
    </nav>
    <nav class="store-action-dock" aria-label="Tiện ích mua sắm">
        <button type="button" data-back-to-top hidden aria-label="Về đầu trang" class="store-dock-button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m5 12 7-7 7 7M12 5v15"/></svg><span class="store-dock-label">Về đầu trang</span></button>
        <div class="store-chat-widget" data-store-chat data-authenticated="{{ auth()->user()?->role === 'customer' ? 'true' : 'false' }}" data-messages-url="{{ route('customer-chat.messages') }}" data-send-url="{{ route('customer-chat.send') }}">
            <section id="store-chat-panel" class="store-chat-panel" data-chat-panel role="dialog" aria-modal="false" aria-labelledby="store-chat-title" hidden>
                <header class="store-chat-header">
                    <span class="store-chat-header-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 13v-2a8 8 0 0 1 16 0v2M4 12H3v6h4v-6H4zm16 0h1v6h-4v-6h3zM17 18a5 5 0 0 1-5 3h-2"/></svg>
                    </span>
                    <span class="store-chat-heading">
                        <strong id="store-chat-title">Nhắn tin với cửa hàng</strong>
                        <span>Đội ngũ Linh Kiện</span>
                    </span>
                    <button type="button" class="store-chat-close" data-chat-close aria-label="Đóng hộp thoại nhắn tin">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
                    </button>
                </header>
                @if (auth()->user()?->role === 'customer')
                    <div class="store-chat-messages" data-chat-message-list role="log" aria-label="Tin nhắn với cửa hàng" aria-live="polite" aria-relevant="additions text">
                        <p class="store-chat-empty" data-chat-empty>Xin chào! Bạn cần tư vấn về linh kiện, đơn hàng hay kỹ thuật?</p>
                    </div>
                    <p class="store-chat-error" data-chat-error role="alert" hidden></p>
                    <form class="store-chat-form" data-chat-form>
                        <label class="sr-only" for="store-chat-input">Tin nhắn của bạn</label>
                        <input id="store-chat-input" data-chat-input type="text" maxlength="2000" autocomplete="off" placeholder="Nhập tin nhắn..." required>
                        <button type="submit" data-chat-send aria-label="Gửi tin nhắn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m21 3-7.2 18-3.7-7.1L3 10.2 21 3Z"/><path d="M10.1 13.9 15 9"/></svg>
                        </button>
                    </form>
                @else
                    <div class="store-chat-login-prompt" role="status">
                        <strong>{{ auth()->check() ? 'Tài khoản khách hàng' : 'Vui lòng đăng nhập' }}</strong>
                        <p>{{ auth()->check() ? 'Tính năng nhắn tin dành cho tài khoản khách hàng.' : 'Đăng nhập để gửi tin nhắn và trao đổi với admin.' }}</p>
                        @guest
                            <a href="{{ route('login') }}">Đăng nhập</a>
                        @endguest
                    </div>
                @endif
            </section>
            <button type="button" class="store-chat-trigger" data-chat-trigger aria-expanded="false" aria-controls="store-chat-panel" aria-label="Mở hộp thoại nhắn tin với cửa hàng">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H7l-4 2v-6.5A7.5 7.5 0 0 1 10.5 7h2a7.5 7.5 0 0 1 7.5 4.5Z"/><path d="M8 12h8m-8 3h5"/></svg>
                <span class="store-dock-label">Nhắn tin với cửa hàng</span>
            </button>
        </div>
        @if(!request()->routeIs('pages.support'))
            <a href="{{ route('pages.support') }}" aria-label="Mở trang hỗ trợ" class="store-dock-button store-dock-button--primary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 13v-2a8 8 0 0 1 16 0v2M4 12H3v6h4v-6H4zm16 0h1v6h-4v-6h3zM17 18a5 5 0 0 1-5 3h-2"/></svg><span class="store-dock-label">Hỗ trợ mua hàng</span></a>
        @endif
    </nav>
    <div class="store-cart-notice" data-cart-notice hidden>
        <span class="store-cart-notice-icon" aria-hidden="true">✓</span>
        <div><strong data-cart-notice-title>Đã thêm vào giỏ</strong><p data-cart-notice-message></p><a href="{{ route('cart.index') }}">Xem giỏ hàng <span aria-hidden="true">→</span></a></div>
        <button type="button" data-cart-notice-close aria-label="Đóng thông báo">×</button>
    </div>
    <p class="sr-only" data-store-live role="status" aria-live="polite" aria-atomic="true"></p>

    <footer class="site-footer store-footer">
        <div class="store-footer-shell">
            <div class="store-footer-intro">
                <h2 class="store-footer-title">Linh kiện cho <span>mọi ý tưởng.</span></h2>
            </div>

            <div class="store-footer-grid">
                <section class="store-footer-brand" aria-label="Linh Kiện">
                    <a href="{{ route('home') }}" class="store-footer-brand-lockup" aria-label="Linh Kiện — Trang chủ">
                        <x-brand-mark size="size-16" class="store-footer-mark" />
                        <span class="store-footer-brand-copy">
                            <span class="store-footer-brand-name">Linh Kiện</span>
                            <span class="store-footer-brand-tagline">Tiên phong công nghệ · Kết nối đam mê</span>
                        </span>
                    </a>
                    <p class="store-footer-description">Cung cấp linh kiện điện tử chất lượng cao, đồng hành cùng bạn trên hành trình sáng tạo.</p>
                    <a class="store-footer-brand-contact" href="{{ route('pages.contact') }}">Liên hệ cửa hàng <span aria-hidden="true">↗</span></a>
                </section>

                <nav class="store-footer-column" aria-labelledby="store-footer-shop-heading">
                    <h2 class="site-footer-heading" id="store-footer-shop-heading">
                        <span class="site-footer-heading-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m12 3 8.5 4.8v8.4L12 21l-8.5-4.8V7.8L12 3Z"/><path d="m3.8 7.9 8.2 4.7 8.2-4.7M12 12.6V21"/></svg></span>
                        <span>Cửa hàng</span>
                    </h2>
                    <div class="site-footer-links">
                        <a href="{{ route('products.index') }}">Tất cả sản phẩm <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>
                        <a href="{{ route('pages.promotions') }}">Chương trình ưu đãi <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>
                        <a href="{{ route('cart.index') }}">Giỏ hàng của bạn <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>
                        <a href="{{ route('account.index') }}">Tài khoản & đơn hàng <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>
                    </div>
                </nav>

                <nav class="store-footer-column" aria-labelledby="store-footer-support-heading">
                    <h2 class="site-footer-heading" id="store-footer-support-heading">
                        <span class="site-footer-heading-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 13v-2a8 8 0 0 1 16 0v2M4 12H3v6h4v-6H4Zm16 0h1v6h-4v-6h3ZM17 18a5 5 0 0 1-5 3h-2"/></svg></span>
                        <span>Hỗ trợ mua hàng</span>
                    </h2>
                    <div class="site-footer-links">
                        <a href="{{ route('pages.support') }}">Câu hỏi thường gặp <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>
                        <a href="{{ route('pages.shipping') }}">Giao hàng & thanh toán <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>
                        <a href="{{ route('pages.returns') }}">Đổi trả & bảo hành <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>
                        <a href="{{ route('pages.contact') }}">Liên hệ hỗ trợ <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>
                    </div>
                </nav>

                <section class="store-footer-feature" aria-labelledby="store-footer-feature-heading">
                    <h2 class="site-footer-heading" id="store-footer-feature-heading">
                        <span class="site-footer-heading-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg></span>
                        <span>Ưu đãi & sản phẩm mới</span>
                    </h2>
                    <p class="store-footer-feature-copy">Xem các chương trình ưu đãi và linh kiện mới nhất dành cho dự án tiếp theo của bạn.</p>
                    <a class="store-footer-feature-link" href="{{ route('pages.promotions') }}">
                        <span>Khám phá ưu đãi</span>
                        <span class="store-footer-feature-arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
                    </a>
                    <p class="store-footer-help-note">Cần tư vấn chọn linh kiện? <a href="{{ route('pages.contact') }}">Gửi câu hỏi cho cửa hàng</a></p>
                </section>
            </div>
        </div>

        <div class="store-footer-bottom">
            <div class="store-footer-bottom-inner">
                <p class="store-footer-copyright">© {{ now()->year }} Linh Kiện. Tất cả quyền được bảo lưu.</p>
                <nav class="store-footer-legal-links" aria-label="Chính sách cửa hàng">
                    <a href="{{ route('pages.privacy') }}">Chính sách bảo mật</a>
                    <a href="{{ route('pages.returns') }}">Chính sách đổi trả</a>
                </nav>
                <div class="store-footer-payments" role="group" aria-label="Phương thức thanh toán">
                    <span class="store-footer-payment-badge">COD</span>
                    <span class="store-footer-payment-badge">Chuyển khoản</span>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
