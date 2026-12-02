@extends('layouts.app')

@section('title', 'Thanh toán VietQR | TechStore B2C')

@section('content')
@php
    $money = number_format((float) $order->total_amount, 0, ',', '.') . '₫';
    $paymentBadge = ['paid' => 'success', 'refunded' => 'info', 'unpaid' => 'warning'][$order->payment_status] ?? 'secondary';
    $paymentLabel = ['paid' => 'Đã thanh toán', 'refunded' => 'Đã hoàn tiền', 'unpaid' => 'Chờ thanh toán'][$order->payment_status] ?? $order->payment_status;
@endphp
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="p-4 text-white" style="background:linear-gradient(120deg,#0f172a,#1d4ed8,#0284c7)">
                <div class="small text-white-50">THANH TOÁN ĐƠN HÀNG</div>
                <h1 class="h3 fw-bold mb-1">Quét mã VietQR để chuyển khoản</h1>
                <div class="text-white-50">Mã đơn: {{ $order->order_code }}</div>
            </div>
            <div class="p-4 p-md-5">
                <div class="row g-4 align-items-center">
                    <div class="col-md-6 text-center">
                        @if($qrUrl)
                            <div class="bg-white border rounded-4 p-3 d-inline-block shadow-sm">
                                <img src="{{ $qrUrl }}" alt="VietQR thanh toán đơn {{ $order->order_code }}" class="img-fluid" style="width:300px;max-width:100%">
                            </div>
                            <p class="small text-secondary mt-3 mb-0">Mã QR chứa sẵn số tiền và nội dung chuyển khoản riêng của đơn này.</p>
                        @else
                            <div class="alert alert-warning text-start">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Chưa cấu hình tài khoản nhận VietQR. Hãy điền <code>VIETQR_BANK_ID</code>, <code>VIETQR_ACCOUNT_NO</code> và <code>VIETQR_ACCOUNT_NAME</code> trong file <code>.env</code>, sau đó chạy <code>php artisan config:clear</code>.
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <div class="text-secondary small">Số tiền cần chuyển</div>
                        <div class="display-6 fw-bold text-primary mb-3">{{ $money }}</div>
                        <div class="border rounded-3 p-3 mb-3">
                            <div class="small text-secondary">Nội dung chuyển khoản</div>
                            <div class="fw-bold fs-5">{{ 'TECHSTORE ' . $order->order_code }}</div>
                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="navigator.clipboard.writeText(@js('TECHSTORE ' . $order->order_code))">
                                <i class="bi bi-clipboard me-1"></i>Sao chép nội dung
                            </button>
                        </div>
                        <div class="d-flex justify-content-between mb-2"><span class="text-secondary">Trạng thái</span><span class="badge bg-{{ $paymentBadge }}{{ $paymentBadge === 'warning' ? ' text-dark' : '' }}">{{ $paymentLabel }}</span></div>
                        <ol class="small text-secondary ps-3">
                            <li>Mở ứng dụng ngân hàng và quét mã QR.</li>
                            <li>Kiểm tra đúng tên người nhận, số tiền và nội dung.</li>
                            <li>Hoàn tất chuyển khoản, giữ lại biên nhận.</li>
                        </ol>
                        @if(app()->environment('local') && $order->payment_status !== 'paid')
                            <form action="{{ route('checkout.mock-paid', $order) }}" method="POST" class="mt-3">
                                @csrf
                                <button class="btn btn-success w-100" onclick="return confirm('Đây là thao tác mô phỏng. Xác nhận đánh dấu đơn đã thanh toán?')">
                                    <i class="bi bi-check-circle me-1"></i>Mô phỏng xác nhận đã chuyển khoản
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('checkout.result', $order) }}" class="btn btn-outline-secondary w-100 mt-2">Xem trạng thái đơn hàng</a>
                    </div>
                </div>
                <div id="payment-notice" class="alert alert-info mt-4 mb-0 small" role="status" aria-live="polite">
                    Trang sẽ tự kiểm tra trạng thái đơn mỗi 5 giây. QR không tự xác minh tiền đã về tài khoản; trạng thái đổi khi hệ thống nhận được xác nhận thanh toán.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const notice = document.getElementById('payment-notice');
    if (!notice) return;

    const statusUrl = @json(route('checkout.payment-status', $order));
    const resultUrl = @json(route('checkout.result', $order));
    let stopped = false;
    let inFlight = false;

    async function checkStatus() {
        if (stopped || inFlight) return;
        inFlight = true;

        try {
            const response = await fetch(statusUrl, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            if (!response.ok) return;

            const data = await response.json();
            if (data.payment_status === 'paid') {
                stopped = true;
                notice.className = 'alert alert-success mt-4 mb-0';
                notice.textContent = 'Thanh toán đã được xác nhận. Đang mở kết quả đơn hàng…';
                window.location.href = resultUrl;
            } else if (data.payment_status === 'refunded') {
                stopped = true;
                notice.className = 'alert alert-info mt-4 mb-0';
                notice.textContent = 'Khoản thanh toán của đơn hàng đã được hoàn.';
            } else if (data.order_status === 'cancelled') {
                stopped = true;
                notice.className = 'alert alert-warning mt-4 mb-0';
                notice.textContent = 'Đơn hàng đã bị hủy.';
            }
        } catch (error) {
            // Giữ trang thanh toán dùng được khi kết nối tạm gián đoạn.
        } finally {
            inFlight = false;
        }
    }

    checkStatus();
    const timer = window.setInterval(() => {
        if (stopped) {
            window.clearInterval(timer);
            return;
        }
        checkStatus();
    }, 5000);
})();
</script>
@endpush
