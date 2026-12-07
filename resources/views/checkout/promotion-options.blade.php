@forelse($promotions as $promotion)
    <article class="checkout-promotion-option">
        <div class="checkout-promotion-option-heading">
            <span class="checkout-promotion-discount">−{{ $promotion->discount_label }}</span>
            <div class="min-w-0 flex-1">
                <h3>{{ $promotion->title }}</h3>
                <span class="checkout-promotion-option-code">{{ $promotion->code }}</span>
            </div>
        </div>
        @if($promotion->description)
            <p class="mt-3 text-sm leading-6 text-slate-600">{{ Str::limit($promotion->description, 180) }}</p>
        @endif
        <ul class="mt-3 grid gap-1 text-xs leading-5 text-slate-500">
            <li>Đơn hàng từ {{ number_format($promotion->minimum_purchase, 0, ',', '.') }}₫{{ $promotion->category_slugs ? ' sản phẩm thuộc danh mục áp dụng' : '' }}.</li>
            @if($promotion->maximum_discount)
                <li>Giảm tối đa {{ number_format($promotion->maximum_discount, 0, ',', '.') }}₫.</li>
            @endif
            @if($promotion->expires_at)
                <li>Hiệu lực đến {{ $promotion->expires_at->format('d/m/Y') }}.</li>
            @endif
        </ul>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
            <a href="{{ route('promotions.show', $promotion->slug) }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center text-sm font-medium text-blue-700 hover:underline">Xem điều kiện<span class="sr-only"> (mở tab mới)</span></a>
            <button type="button" data-select-coupon="{{ $promotion->code }}" class="min-h-11 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 disabled:cursor-default disabled:bg-slate-100 disabled:text-slate-500">Áp dụng ưu đãi</button>
        </div>
    </article>
@empty
    <div class="rounded-2xl border border-dashed border-slate-200 px-5 py-10 text-center">
        <h3 class="text-base font-semibold text-slate-800">Chưa có ưu đãi phù hợp với đơn hàng</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500">Hãy kiểm tra danh mục sản phẩm và mức chi tối thiểu của từng chương trình.</p>
    </div>
@endforelse
