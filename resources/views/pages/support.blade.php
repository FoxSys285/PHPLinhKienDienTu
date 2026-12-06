@extends('layouts.store')

@section('title', 'Hỗ trợ mua hàng')

@section('content')
@php
    $faqs = [
        [
            'question' => 'Làm sao kiểm tra linh kiện có phù hợp với thiết kế của tôi?',
            'answer' => 'Đối chiếu MPN, package, sơ đồ chân và các giới hạn điện như điện áp, dòng điện, dung sai trong datasheet. Nếu còn phân vân, gửi mã linh kiện cùng yêu cầu kỹ thuật qua trang liên hệ để cửa hàng kiểm tra thông tin sản phẩm.',
            'url' => route('pages.contact'),
            'link' => 'Gửi câu hỏi về linh kiện',
        ],
        [
            'question' => 'SKU và MPN khác nhau thế nào?',
            'answer' => 'SKU là mã quản lý sản phẩm của cửa hàng; MPN là mã part number do nhà sản xuất đặt. Khi tra chéo datasheet hoặc tìm linh kiện thay thế, MPN thường là mã cần đối chiếu.',
        ],
        [
            'question' => 'Tôi tìm datasheet của linh kiện ở đâu?',
            'answer' => 'Nếu có tài liệu, trang chi tiết sản phẩm sẽ có liên kết “Mở datasheet PDF”. Nếu chưa thấy liên kết, hãy gửi MPN để cửa hàng kiểm tra lại thông tin.',
            'url' => route('pages.contact'),
            'link' => 'Liên hệ cửa hàng',
        ],
        [
            'question' => 'Xem số lượng tối thiểu và quy cách đặt hàng ở đâu?',
            'answer' => 'Trang chi tiết sản phẩm hiển thị MOQ và bội số đóng gói. Ô số lượng sẽ dùng MOQ làm mức bắt đầu và bội số làm bước tăng.',
            'url' => route('products.index'),
            'link' => 'Tìm linh kiện',
        ],
        [
            'question' => 'Sản phẩm hết hàng có đặt trước được không?',
            'answer' => 'Tùy sản phẩm. Trang chi tiết sẽ ghi “Có thể đặt trước” nếu cửa hàng bật tùy chọn này; một số mặt hàng hết hàng có mục đăng ký nhận thông báo khi có hàng.',
            'url' => route('products.index'),
            'link' => 'Xem danh mục linh kiện',
        ],
        [
            'question' => 'Tôi có thể đặt hàng mà không cần tài khoản không?',
            'answer' => 'Có. Bạn có thể tiếp tục thanh toán với tư cách khách; hãy nhập email chính xác để nhận thông tin xác nhận. Tài khoản giúp lưu địa chỉ và xem lịch sử đơn hàng.',
            'url' => route('checkout.create'),
            'link' => 'Đến bước thanh toán',
        ],
        [
            'question' => 'Cửa hàng hỗ trợ những phương thức thanh toán nào?',
            'answer' => 'COD và chuyển khoản ngân hàng được hiển thị tại bước thanh toán. Hãy chọn phương thức đang khả dụng trên đơn hàng của bạn trước khi xác nhận.',
            'url' => route('pages.shipping'),
            'link' => 'Xem hướng dẫn thanh toán',
        ],
        [
            'question' => 'Phí giao hàng được tính như thế nào?',
            'answer' => 'Phí tiêu chuẩn hiện được cấu hình là '.number_format(config('store.standard_shipping_fee'), 0, ',', '.').'₫. Đơn đạt từ '.number_format(config('store.free_shipping_threshold'), 0, ',', '.').'₫ được miễn phí giao tiêu chuẩn; giỏ hàng và bước thanh toán sẽ hiển thị mức phí áp dụng cho đơn.',
            'url' => route('pages.shipping'),
            'link' => 'Xem chính sách giao hàng',
        ],
        [
            'question' => 'Khi nào tôi biết ngày nhận hàng dự kiến?',
            'answer' => 'Ngày giao dự kiến và mã vận đơn sẽ xuất hiện trong chi tiết đơn sau khi cửa hàng tạo vận đơn. Đây là mốc ước tính và có thể thay đổi theo hành trình thực tế.',
            'url' => route('pages.shipping'),
            'link' => 'Đọc thông tin giao nhận',
        ],
        [
            'question' => 'Theo dõi trạng thái đơn hàng ở đâu?',
            'answer' => 'Nếu đã đăng nhập, mở mục Đơn hàng trong tài khoản để xem trạng thái và chi tiết vận chuyển. Khi chưa có mã vận đơn, trang đơn hàng sẽ báo mã đang chờ cửa hàng tạo.',
            'url' => route('account.orders.index'),
            'link' => 'Mở danh sách đơn hàng',
        ],
        [
            'question' => 'Tôi muốn sửa địa chỉ hoặc hủy đơn thì làm thế nào?',
            'answer' => 'Mở chi tiết đơn để gửi yêu cầu hủy khi đơn còn chờ xác nhận hoặc chờ thanh toán. Muốn sửa địa chỉ, hãy liên hệ cửa hàng sớm và ghi rõ mã đơn; sau khi đơn vị vận chuyển nhận kiện, đơn không thể hủy trực tiếp.',
            'url' => route('pages.contact'),
            'link' => 'Gửi yêu cầu hỗ trợ đơn hàng',
        ],
        [
            'question' => 'Linh kiện nhạy tĩnh điện được đóng gói thế nào?',
            'answer' => 'Các mặt hàng được đánh dấu nhạy tĩnh điện sẽ được đóng gói bảo vệ ESD theo hướng dẫn giao hàng của cửa hàng.',
            'url' => route('pages.shipping'),
            'link' => 'Xem hướng dẫn giao hàng',
        ],
        [
            'question' => 'Tôi có thể yêu cầu đổi trả trong thời hạn nào?',
            'answer' => 'Với đơn đã hoàn tất, bạn có thể gửi yêu cầu trong vòng 7 ngày kể từ ngày đặt hàng. Cửa hàng sẽ kiểm tra tình trạng niêm phong, dấu hiệu sử dụng và lý do trước khi xác nhận hướng xử lý; một số trường hợp có thể không đủ điều kiện.',
            'url' => route('pages.returns'),
            'link' => 'Đọc chính sách đổi trả',
        ],
        [
            'question' => 'Thời hạn bảo hành có giống nhau cho mọi linh kiện không?',
            'answer' => 'Không. Điều kiện và thời hạn bảo hành tùy nhóm sản phẩm. Hãy gửi MPN hoặc mã đơn để cửa hàng xác nhận điều kiện áp dụng cho đúng linh kiện.',
            'url' => route('pages.returns'),
            'link' => 'Xem chính sách bảo hành',
        ],
        [
            'question' => 'Tôi nhận sai hàng hoặc linh kiện có lỗi thì gửi yêu cầu ra sao?',
            'answer' => 'Nếu đã đặt bằng tài khoản, mở đơn đã hoàn tất, chọn lý do và mô tả tình trạng; bạn có thể đính kèm ảnh hoặc video để cửa hàng kiểm tra. Nếu đặt với tư cách khách, gửi mã đơn và tình trạng hàng qua trang liên hệ. Chờ xác nhận hướng gửi trước khi gửi sản phẩm về.',
            'url' => route('pages.contact'),
            'link' => 'Liên hệ cửa hàng',
        ],
    ];
@endphp

<div class="support-page mx-auto max-w-7xl px-4 pb-10 pt-4 sm:pt-6">
    <header class="support-page-header" data-enter>
        <span class="support-page-header-icon" aria-hidden="true">
            <svg viewBox="0 0 88 88" fill="none">
                <path d="M14 39a30 30 0 0 1 60 0v16a8 8 0 0 1-8 8h-6V44h7M14 44h7v19h-6a8 8 0 0 1-8-8V39a30 30 0 0 1 60 0" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M62 61c-3 9-10 13-21 13h-6" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                <rect x="29" y="69" width="11" height="8" rx="4" fill="currentColor"/>
            </svg>
        </span>
        <div class="support-page-heading-copy">
            <p class="support-kicker">Tư vấn hỗ trợ mua linh kiện</p>
            <h1>Chúng tôi có thể giúp gì?</h1>
        </div>
        <p class="support-selection-note">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="#20b979"/><path d="m7.5 12.2 3 3 6-6.4" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/></svg>
            <span>Chọn chủ đề phù hợp để xem hướng dẫn chi tiết.</span>
        </p>
    </header>

    <section class="support-topic-grid mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" aria-label="Chủ đề hỗ trợ">
        <a href="{{ route('pages.shipping') }}" class="support-topic-card support-topic-card--shipping">
            <span class="support-topic-card-top">
                <span class="support-topic-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 6h11v11H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="19" r="1.5"/><circle cx="18" cy="19" r="1.5"/><path d="M5 9h5m-5 3h3"/></svg></span>
                <span class="support-topic-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
            </span>
            <span class="support-topic-title">Giao hàng & thanh toán</span>
            <span class="support-topic-copy">Phương thức giao nhận, phí vận chuyển và các bước hoàn tất đơn hàng.</span>
            <span class="support-topic-link">Xem hướng dẫn <b aria-hidden="true">→</b></span>
        </a>

        <a href="{{ route('pages.returns') }}" class="support-topic-card support-topic-card--returns">
            <span class="support-topic-card-top">
                <span class="support-topic-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3 4.5 6v5.4c0 4.3 2.8 7.8 7.5 9.6 4.7-1.8 7.5-5.3 7.5-9.6V6L12 3Z"/><path d="m8.8 12 2.1 2.1 4.4-4.5"/></svg></span>
                <span class="support-topic-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
            </span>
            <span class="support-topic-title">Đổi trả & bảo hành</span>
            <span class="support-topic-copy">Điều kiện tiếp nhận, thời hạn gửi yêu cầu và cách theo dõi xử lý.</span>
            <span class="support-topic-link">Xem chính sách <b aria-hidden="true">→</b></span>
        </a>

        <a href="{{ route('account.index') }}" class="support-topic-card support-topic-card--account">
            <span class="support-topic-card-top">
                <span class="support-topic-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/><path d="M18 5h3m-1.5-1.5v3"/></svg></span>
                <span class="support-topic-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
            </span>
            <span class="support-topic-title">Tài khoản & đơn hàng</span>
            <span class="support-topic-copy">Đăng nhập để xem trạng thái đơn hàng và quản lý thông tin của bạn.</span>
            <span class="support-topic-link">Mở tài khoản <b aria-hidden="true">→</b></span>
        </a>
    </section>

    <section class="support-faq-layout mt-4 grid gap-4 lg:grid-cols-[.85fr_1.15fr]" aria-labelledby="support-faq-heading">
        <aside class="support-faq-intro">
            <p class="support-faq-label"><span aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"><path d="M4 13v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="12" width="4" height="7" rx="2"/><rect x="17" y="12" width="4" height="7" rx="2"/><path d="M18 19a6 6 0 0 1-6 3h-1"/></svg></span> Câu hỏi thường gặp</p>
            <h2 id="support-faq-heading">Thông tin cần biết trước khi đặt hàng</h2>
            <p class="support-faq-description">Tra cứu nhanh về chọn linh kiện, thanh toán, giao nhận và hỗ trợ sau mua hàng.</p>
            <a href="{{ route('pages.contact') }}" class="support-contact-link">Gửi yêu cầu hỗ trợ <span aria-hidden="true">→</span></a>
            <span class="support-faq-illustration" aria-hidden="true">
                <svg viewBox="0 0 240 180" fill="none">
                    <path d="M51 97V82a69 69 0 0 1 138 0v15" stroke="#73b6ff" stroke-width="8" stroke-linecap="round"/>
                    <path d="M57 88a63 63 0 0 1 126 0" stroke="#d3e8ff" stroke-width="2" stroke-linecap="round" opacity=".8"/>
                    <rect x="38" y="84" width="30" height="56" rx="15" fill="#76b5ff" stroke="#d6eaff" stroke-width="3"/>
                    <rect x="172" y="84" width="30" height="56" rx="15" fill="#76b5ff" stroke="#d6eaff" stroke-width="3"/>
                    <path d="M186 132c-2 15-14 23-34 23h-9" stroke="#71b5ff" stroke-width="5" stroke-linecap="round"/>
                    <rect x="132" y="150" width="20" height="9" rx="4.5" fill="#d4e9ff"/>
                    <path d="M139 107h62a17 17 0 0 1 17 17v20a17 17 0 0 1-17 17h-28l-20 14v-14h-14a17 17 0 0 1-17-17v-20a17 17 0 0 1 17-17Z" fill="#fff" stroke="#a9d2ff" stroke-width="3"/>
                    <circle cx="157" cy="134" r="3.2" fill="#2269ce"/><circle cx="174" cy="134" r="3.2" fill="#2269ce"/><circle cx="191" cy="134" r="3.2" fill="#2269ce"/>
                    <path d="m211 72 8-12m-3 31 12-5m-18-11 12 1" stroke="#68aaff" stroke-width="3" stroke-linecap="round"/>
                    <path d="M26 168c31-17 73-20 111-9" stroke="#2675d2" stroke-width="3" stroke-linecap="round" opacity=".55"/>
                </svg>
            </span>
        </aside>

        <div class="support-faq-list">
            @foreach ($faqs as $faq)
                <details class="support-faq-item" @if ($loop->first) open @endif>
                    <summary class="support-faq-question">
                        <span class="support-faq-question-icon" aria-hidden="true">?</span>
                        <span class="support-faq-question-label">{{ $faq['question'] }}</span>
                        <span class="support-faq-toggle" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg></span>
                    </summary>
                    <div class="support-faq-answer">
                        <p>{{ $faq['answer'] }}</p>
                        @if (! empty($faq['url']))
                            <a href="{{ $faq['url'] }}">{{ $faq['link'] }} <span aria-hidden="true">→</span></a>
                        @endif
                    </div>
                </details>
            @endforeach
        </div>
    </section>
</div>
@endsection
