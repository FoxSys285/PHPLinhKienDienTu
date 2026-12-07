<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f7f5fc">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'Quản trị cửa hàng') · Linh Kiện</title>
    @stack('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-shell min-h-screen overflow-x-hidden bg-[#f7f5fc] font-sans text-[#211d32] antialiased">
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-[252px] flex-col border-r border-[#eeeaf5] bg-white px-4 py-5 lg:flex">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-2 py-1.5">
            <x-brand-mark size="size-11" class="admin-brand-mark" />
            <span class="min-w-0 leading-tight">
                <span class="block truncate text-sm font-extrabold tracking-tight text-[#211d32]">Linh Kiện</span>
                <span class="mt-1 block text-[11px] font-medium text-[#89849a]">Trung tâm quản trị</span>
            </span>
        </a>

        <div class="mt-9 min-h-0 flex-1 overflow-y-auto px-1"><x-admin-nav /></div>

        <div class="mt-4 rounded-2xl bg-[#f8f7fb] p-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex min-h-10 w-full items-center justify-center rounded-xl px-3 text-xs font-semibold text-[#837e8e] transition hover:bg-white hover:text-rose-600">Đăng xuất</button>
            </form>
        </div>
    </aside>

    <div class="sticky top-0 z-30 border-b border-[#eeeaf5] bg-white/95 backdrop-blur lg:hidden">
        <header data-site-header class="admin-mobile-header flex min-h-[68px] items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-2.5">
                <x-brand-mark size="size-10" class="admin-brand-mark" />
                <span class="min-w-0 leading-tight">
                    <span class="block truncate text-sm font-extrabold text-[#211d32]">Linh Kiện</span>
                    <span class="block text-[10px] font-medium text-[#89849a]">Khu vực quản trị</span>
                </span>
            </a>
            <div class="flex shrink-0 items-center gap-2">
                <a href="{{ route('home') }}" aria-label="Mở cửa hàng" title="Mở cửa hàng" class="grid size-10 place-items-center rounded-xl border border-[#ece8f3] bg-white text-[#665f78] transition hover:border-[#d9d0f7] hover:text-[#6842d5]">
                    <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 10h18l-1.5 10h-15zM5 10l2-6h10l2 6M9 14v2m6-2v2"/></svg>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" aria-label="Đăng xuất" title="Đăng xuất" class="grid size-10 place-items-center rounded-xl border border-[#ece8f3] bg-white text-[#817b8e] transition hover:border-rose-200 hover:text-rose-600">
                        <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 4H5v16h5m4-4 4-4-4-4m4 4H9"/></svg>
                    </button>
                </form>
            </div>
        </header>
        <div class="border-t border-[#f1eef6] px-3 py-2">
            <x-admin-nav />
        </div>
    </div>

    <div class="lg:pl-[252px]">
        <header data-site-header class="sticky top-0 z-20 hidden h-[74px] items-center justify-between border-b border-[#eeeaf5] bg-white/90 px-7 backdrop-blur-xl lg:flex xl:px-9">
            <div class="flex items-center gap-3">
                <span class="grid size-9 place-items-center rounded-xl bg-[#f2eeff] text-[#7048df]" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h7v7H4zM15 4h5v5h-5zM15 13h5v7h-5zM4 15h7v5H4z"/></svg>
                </span>
                <span>
                    <span class="block text-xs font-bold text-[#302b40]">Khu vực quản trị viên</span>
                    <span class="mt-0.5 block text-[10px] font-medium text-[#9691a2]">Linh Kiện Điện Tử</span>
                </span>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-[#e9e5f0] bg-white px-3.5 text-xs font-bold text-[#514b63] transition hover:border-[#d9d0f7] hover:bg-[#faf8ff] hover:text-[#6842d5]">
                    <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 10h18l-1.5 10h-15zM5 10l2-6h10l2 6"/></svg>
                    Cửa hàng
                </a>
                <div class="flex items-center gap-2.5 border-l border-[#eeeaf5] pl-4">
                    <span class="grid size-9 place-items-center rounded-full bg-[#eee9ff] text-xs font-black text-[#6842d5]">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="leading-tight">
                        <span class="block max-w-40 truncate text-xs font-bold text-[#302b40]">{{ auth()->user()->name }}</span>
                        <span class="mt-1 block text-[10px] font-medium text-[#9691a2]">{{ ['admin' => 'Quản trị viên', 'sales' => 'Kinh doanh', 'warehouse' => 'Kho vận', 'accountant' => 'Kế toán'][auth()->user()->role] ?? auth()->user()->role }}</span>
                    </span>
                </div>
            </div>
        </header>

        <div class="mx-auto w-full max-w-[1700px] px-4 sm:px-6 lg:px-7 xl:px-9">
            @if (session('success') || session('error') || $errors->any())
                <div class="grid gap-2 pt-4" data-flash>
                    @if (session('success'))
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-950 shadow-sm">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-900 shadow-sm">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900 shadow-sm">
                            <p class="font-bold">Vui lòng kiểm tra lại thông tin:</p>
                            <ul class="mt-1 list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif

            <main class="admin-main min-h-[calc(100vh-74px)] py-6 sm:py-8" data-reveal-scope="admin">@yield('content')</main>
        </div>

        @if (auth()->user()->role === 'warehouse')
            <a href="{{ route('admin.inventory.index') }}" class="admin-quick-action" aria-label="Mở kiểm kê kho">
                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 7h18v14H3zM7 7V4h10v3M7 11h10m-10 4h6"/></svg>
                <span>Kiểm kê kho</span>
            </a>
        @endif
    </div>
</body>
</html>
