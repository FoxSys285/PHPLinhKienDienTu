@props(['step' => 1])

<nav class="store-shopping-steps" aria-label="Các bước đặt hàng">
    <a href="{{ route('cart.index') }}" @class(['is-complete' => $step > 1]) @if($step === 1) aria-current="step" @endif><b aria-hidden="true">{{ $step > 1 ? '✓' : '01' }}</b> Giỏ hàng</a>
    @if($step >= 2)
        <a href="{{ route('checkout.create') }}" @class(['is-complete' => $step > 2]) @if($step === 2) aria-current="step" @endif><b aria-hidden="true">{{ $step > 2 ? '✓' : '02' }}</b> Thanh toán</a>
    @else
        <span><b aria-hidden="true">02</b> Thanh toán</span>
    @endif
    <span @if($step === 3) aria-current="step" @endif><b aria-hidden="true">03</b> Hoàn tất</span>
</nav>
