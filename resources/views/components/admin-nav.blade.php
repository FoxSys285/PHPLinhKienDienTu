@php
    $navigationGroups = [
        [
            'label' => 'Điều hành',
            'items' => [
                ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => 'Tổng quan', 'roles' => ['admin', 'sales', 'warehouse', 'accountant'], 'icon' => 'dashboard'],
                ['route' => 'admin.reports.index', 'active' => 'admin.reports.*', 'label' => 'Thống kê & Báo cáo', 'roles' => ['admin'], 'icon' => 'reports'],
            ],
        ],
        [
            'label' => 'Bán hàng',
            'items' => [
                ['route' => 'admin.orders.index', 'active' => 'admin.orders.*', 'label' => 'Đơn hàng', 'roles' => ['admin', 'sales', 'warehouse', 'accountant'], 'icon' => 'orders'],
                ['route' => 'admin.promotions.index', 'active' => 'admin.promotions.*', 'label' => 'Chương trình ưu đãi', 'roles' => ['admin'], 'icon' => 'promotions'],
            ],
        ],
        [
            'label' => 'Sản phẩm & kho',
            'items' => [
                ['route' => 'admin.products.index', 'active' => 'admin.products.*', 'label' => 'Sản phẩm', 'roles' => ['admin', 'sales'], 'icon' => 'products'],
                ['route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'label' => 'Danh mục', 'roles' => ['admin'], 'icon' => 'categories'],
                ['route' => 'admin.manufacturers.index', 'active' => 'admin.manufacturers.*', 'label' => 'Nhà cung cấp', 'roles' => ['admin'], 'icon' => 'manufacturer'],
                ['route' => 'admin.inventory.index', 'active' => 'admin.inventory.*', 'label' => 'Kho & kiểm kê', 'roles' => ['admin', 'warehouse'], 'icon' => 'inventory'],
            ],
        ],
        [
            'label' => 'Khách hàng',
            'items' => [
                ['route' => 'admin.users.index', 'active' => 'admin.users.*', 'label' => 'Khách hàng & quyền', 'roles' => ['admin'], 'icon' => 'users'],
                ['route' => 'admin.contact-messages.index', 'active' => 'admin.contact-messages.*', 'label' => 'Yêu cầu liên hệ', 'roles' => ['admin'], 'icon' => 'messages'],
                ['route' => 'admin.chat.index', 'active' => 'admin.chat.*', 'label' => 'Tin nhắn', 'roles' => ['admin'], 'icon' => 'chat'],
            ],
        ],
        [
            'label' => 'Hệ thống',
            'items' => [
                ['route' => 'admin.audit.index', 'active' => 'admin.audit.*', 'label' => 'Nhật ký', 'roles' => ['admin'], 'icon' => 'audit'],
            ],
        ],
    ];
    $currentRole = auth()->user()->role;
@endphp

<nav data-admin-navigation aria-label="Điều hướng quản trị" data-guide-target="admin-navigation" class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:flex-col lg:items-stretch lg:gap-2 lg:overflow-visible lg:pb-0">
    @foreach ($navigationGroups as $group)
        @php
            $visibleItems = array_filter($group['items'], fn (array $item): bool => in_array($currentRole, $item['roles'], true));
        @endphp
        @continue($visibleItems === [])

        <div role="group" aria-label="{{ $group['label'] }}" class="flex shrink-0 items-center gap-1.5 lg:w-full lg:flex-col lg:items-stretch lg:gap-0.5">
            <span aria-hidden="true" class="hidden px-3 pb-1 pt-2 text-[9px] font-bold uppercase tracking-[.15em] text-[#aaa5b7] first:pt-0 lg:block">{{ $group['label'] }}</span>
            @foreach ($visibleItems as $item)
                <a href="{{ route($item['route']) }}" @class([
                    'flex min-h-11 shrink-0 items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-semibold transition duration-150 lg:w-full lg:px-3.5 lg:text-[13px]',
                    'bg-gradient-to-r from-[#7951e8] to-[#653cda] text-white shadow-[0_8px_18px_rgba(108,68,225,.22)]' => request()->routeIs($item['active']),
                    'text-[#706b7d] hover:bg-[#f5f2fc] hover:text-[#6842d5]' => ! request()->routeIs($item['active']),
                ]) @if (request()->routeIs($item['active'])) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        @switch($item['icon'])
                            @case('dashboard')
                                <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/>
                                @break
                            @case('reports')
                                <path d="M4 20V10m5 10V4m5 16v-7m5 7V7M2 20h20"/>
                                @break
                            @case('orders')
                                <path d="M6 3.5h12v17l-2-1.5-2 1.5-2-1.5-2 1.5-2-1.5-2 1.5z"/><path d="M9 8h6m-6 4h6m-6 4h3"/>
                                @break
                            @case('products')
                                <path d="m4 7 8-4 8 4-8 4-8-4Z"/><path d="m4 12 8 4 8-4M4 17l8 4 8-4"/>
                                @break
                            @case('categories')
                                <path d="M4 5h7l2 2h7v12H4z"/><path d="M8 11h8m-8 4h5"/>
                                @break
                            @case('promotions')
                                <path d="M3 4h9l9 9-8 8-10-9z"/><circle cx="7.5" cy="8" r="1"/><path d="m10 16 5-5"/>
                                @break
                            @case('inventory')
                                <path d="M3 7h18v14H3zM7 7V4h10v3M7 11h10m-10 4h6"/>
                                @break
                            @case('manufacturer')
                                <path d="M3 21V10l6 3V9l6 3V5h6v16z"/><path d="M17 8h1m-1 3h1M7 17h2m4 0h2m4 0h1"/>
                                @break
                            @case('users')
                                <circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M17 8h5m-2.5-2.5v5"/>
                                @break
                            @case('audit')
                                <path d="M12 3 4 6v5c0 5 3.4 8.4 8 10 4.6-1.6 8-5 8-10V6z"/><path d="m9 12 2 2 4-4"/>
                                @break
                            @case('messages')
                                <path d="M4 5h16v12H8l-4 4z"/><path d="M8 9h8m-8 4h5"/>
                                @break
                            @case('chat')
                                <path d="M4 5h16v12H8l-4 4z"/><path d="M8 9h8m-8 4h5"/><circle cx="19" cy="18" r="3" fill="currentColor" stroke="none"/>
                                @break
                        @endswitch
                    </svg>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    @endforeach
</nav>
