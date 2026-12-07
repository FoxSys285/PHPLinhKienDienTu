<dialog id="checkout-promotion-picker" class="checkout-promotion-dialog" data-promotion-picker data-offers-url="{{ route('checkout.promotions.index') }}" aria-labelledby="promotion-picker-title" aria-describedby="promotion-picker-description">
    <div class="checkout-promotion-dialog-header">
        <div>
            <h2 id="promotion-picker-title">Chọn ưu đãi</h2>
            <p id="promotion-picker-description">Chỉ hiển thị ưu đãi đủ điều kiện với giỏ hàng hiện tại.</p>
        </div>
        <button type="button" data-close-promotion-picker class="checkout-promotion-dialog-close" aria-label="Đóng danh sách ưu đãi" autofocus>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 6 12 12M6 18 18 6"/></svg>
        </button>
    </div>
    <div class="checkout-promotion-dialog-body">
        <p data-promotion-picker-error role="alert" hidden class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700"></p>
        <p data-promotion-picker-loading role="status" hidden class="py-8 text-center text-sm text-slate-500">Đang tải ưu đãi hiện có…</p>
        <button type="button" data-promotion-picker-retry hidden class="mb-4 min-h-11 rounded-xl border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">Thử tải lại</button>
        <div data-promotion-options class="grid gap-4"></div>
    </div>
    <div class="checkout-promotion-dialog-footer">
        <p>Mỗi đơn áp dụng một ưu đãi. Hệ thống giữ chương trình giúp tổng thanh toán thấp nhất.</p>
        <button type="button" data-select-coupon="" class="min-h-11 w-full rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-700 hover:bg-blue-100">Tự chọn ưu đãi tốt nhất</button>
    </div>
</dialog>
