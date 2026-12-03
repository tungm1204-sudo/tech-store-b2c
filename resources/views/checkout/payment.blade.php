@extends('layouts.app')

@section('title', 'Thanh toán VietQR | TechStore B2C')

@push('styles')
<style>
    .ts-qr-shell {
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 18px 44px rgba(15, 23, 42, 0.08);
    }
    .ts-qr-header {
        background: linear-gradient(125deg, #0b1220 0%, #1e3a8a 58%, #0284c7 100%);
        color: #ffffff;
    }
    .ts-qr-live-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        background: rgba(250, 204, 21, 0.16);
        color: #fde68a;
        border: 1px solid rgba(250, 204, 21, 0.35);
    }
    .ts-qr-live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #facc15;
        animation: tsPulseDot 1.5s infinite ease-in-out;
    }
    @keyframes tsPulseDot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.8); }
    }
    .ts-qr-frame {
        position: relative;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 18px;
        display: inline-block;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
    }
    .ts-qr-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 11px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .ts-qr-info-row:last-child {
        border-bottom: 0;
    }
    .ts-bank-apps span {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.73rem;
        font-weight: 600;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
    }
</style>
@endpush

@section('content')
@php
    $money = number_format((float) $order->total_amount, 0, ',', '.') . '₫';
    $paymentBadge = ['paid' => 'success', 'refunded' => 'info', 'unpaid' => 'warning'][$order->payment_status] ?? 'secondary';
    $paymentLabel = ['paid' => 'Đã thanh toán', 'refunded' => 'Đã hoàn tiền', 'unpaid' => 'Chờ thanh toán'][$order->payment_status] ?? $order->payment_status;
    $bank = $bankInfo ?? [
        'bank_name'    => 'MB Bank (Ngân hàng Quân Đội)',
        'account_no'   => '',
        'account_name' => 'TECHSTORE B2C',
        'amount'       => (int) round((float) $order->total_amount),
        'memo'         => 'TECHSTORE ' . $order->order_code,
    ];
@endphp

<div class="row justify-content-center my-2">
    <div class="col-lg-10 col-xl-9">
        <div class="ts-qr-shell">
            <div class="ts-qr-header p-4 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="small text-white-50 text-uppercase fw-semibold mb-1">
                        <i class="bi bi-qr-code-scan me-1"></i>Cổng chuyển khoản nhanh VietQR 24/7
                    </div>
                    <h1 class="h3 fw-bold mb-1">Quét mã VietQR để thanh toán</h1>
                    <div class="small text-white-50">
                        Mã đơn hàng: <strong class="text-white">{{ $order->order_code }}</strong>
                    </div>
                </div>
                <div class="d-flex flex-column align-items-md-end gap-2">
                    <span class="ts-qr-live-pill">
                        <span class="ts-qr-live-dot"></span>{{ $paymentLabel }}
                    </span>
                    <div class="small text-white-50">
                        Hiệu lực phiên QR: <strong class="text-white font-monospace" id="qrCountdown">15:00</strong>
                    </div>
                </div>
            </div>

            <div class="p-4 p-md-5">
                <div class="row g-4 align-items-start">
                    {{-- Cột trái: Mã QR --}}
                    <div class="col-md-6 text-center">
                        @if($qrUrl)
                            <div class="ts-qr-frame">
                                <img src="{{ $qrUrl }}"
                                     alt="VietQR thanh toán đơn {{ $order->order_code }}"
                                     class="img-fluid"
                                     style="width: 300px; max-width: 100%;">
                            </div>
                            <p class="small text-secondary mt-3 mb-2">
                                Mã QR đã đính kèm sẵn <strong>số tiền</strong> và <strong>nội dung chuyển khoản</strong>.
                            </p>
                            <div class="ts-bank-apps d-flex justify-content-center flex-wrap gap-1 mt-2">
                                <span>MB Bank</span>
                                <span>Vietcombank</span>
                                <span>Techcombank</span>
                                <span>MoMo</span>
                                <span>ZaloPay</span>
                            </div>
                        @else
                            <div class="alert alert-warning text-start rounded-4">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Chưa cấu hình tài khoản nhận VietQR. Hãy điền <code>VIETQR_BANK_ID</code>, <code>VIETQR_ACCOUNT_NO</code> và <code>VIETQR_ACCOUNT_NAME</code> trong file <code>.env</code>, sau đó chạy <code>php artisan config:clear</code>.
                            </div>
                        @endif
                    </div>

                    {{-- Cột phải: Chi tiết chuyển khoản --}}
                    <div class="col-md-6">
                        <div class="bg-light border rounded-4 p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small text-secondary fw-semibold">Số tiền cần chuyển</span>
                                <span class="badge bg-{{ $paymentBadge }}">{{ $paymentLabel }}</span>
                            </div>
                            <div class="display-6 fw-bold text-danger mb-0" style="font-variant-numeric: tabular-nums;">{{ $money }}</div>
                        </div>

                        <div class="border rounded-4 bg-white overflow-hidden mb-3">
                            <div class="ts-qr-info-row">
                                <span class="small text-secondary">Ngân hàng</span>
                                <span class="fw-semibold text-end">{{ $bank['bank_name'] }}</span>
                            </div>
                            <div class="ts-qr-info-row">
                                <span class="small text-secondary">Số tài khoản</span>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold font-monospace">{{ $bank['account_no'] ?: '—' }}</span>
                                    @if($bank['account_no'])
                                        <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-copy="{{ $bank['account_no'] }}">
                                            <i class="bi bi-clipboard"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                            <div class="ts-qr-info-row">
                                <span class="small text-secondary">Chủ tài khoản</span>
                                <span class="fw-semibold text-end text-uppercase">{{ $bank['account_name'] }}</span>
                            </div>
                            <div class="ts-qr-info-row">
                                <span class="small text-secondary">Số tiền</span>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold text-danger">{{ $money }}</span>
                                    <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-copy="{{ $bank['amount'] }}">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="ts-qr-info-row bg-light">
                                <span class="small text-secondary">Nội dung CK</span>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold text-primary">{{ $bank['memo'] }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-copy="{{ $bank['memo'] }}">
                                        <i class="bi bi-clipboard me-1"></i>Sao chép
                                    </button>
                                </div>
                            </div>
                        </div>

                        <ol class="small text-secondary ps-3 mb-3">
                            <li>Mở ứng dụng Ngân hàng hoặc Ví điện tử hỗ trợ VietQR.</li>
                            <li>Quét mã QR bên trái hoặc nhập đúng thông tin chuyển khoản trên.</li>
                            <li>Giữ nguyên nội dung <strong>{{ $bank['memo'] }}</strong> để hệ thống đối soát nhanh.</li>
                        </ol>

                        @if(app()->environment('local') && $order->payment_status !== 'paid')
                            <form action="{{ route('checkout.mock-paid', $order) }}" method="POST" class="mb-2">
                                @csrf
                                <button class="btn btn-success w-100 py-2 fw-semibold rounded-3"
                                        data-confirm-click="Đây là thao tác mô phỏng kiểm thử. Xác nhận đánh dấu đơn đã thanh toán?">
                                    <i class="bi bi-check-circle me-1"></i>Mô phỏng xác nhận đã chuyển khoản
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('checkout.result', $order) }}" class="btn btn-outline-secondary w-100 py-2 rounded-3">
                            Xem trạng thái đơn hàng
                        </a>
                    </div>
                </div>

                <div id="payment-notice" class="alert alert-info mt-4 mb-0 small d-flex align-items-center gap-2 rounded-3" role="status" aria-live="polite">
                    <i class="bi bi-arrow-repeat fs-5 flex-shrink-0"></i>
                    <span>Trang sẽ tự kiểm tra trạng thái đơn mỗi 5 giây và tự chuyển khi nhận được xác nhận thanh toán.</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
(function () {
    // 1. Copy buttons
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const text = btn.getAttribute('data-copy') || '';
            if (!text || !navigator.clipboard) return;
            navigator.clipboard.writeText(text).then(function () {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2 text-success"></i>';
                setTimeout(function () { btn.innerHTML = orig; }, 1600);
            });
        });
    });

    // 2. 15-minute visual countdown
    const countdownEl = document.getElementById('qrCountdown');
    if (countdownEl) {
        let secs = 15 * 60;
        const cdTimer = window.setInterval(function () {
            if (secs <= 0) {
                window.clearInterval(cdTimer);
                countdownEl.textContent = '00:00';
                return;
            }
            secs -= 1;
            const m = String(Math.floor(secs / 60)).padStart(2, '0');
            const s = String(secs % 60).padStart(2, '0');
            countdownEl.textContent = m + ':' + s;
        }, 1000);
    }

    // 3. Auto-polling payment status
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
                notice.className = 'alert alert-success mt-4 mb-0 rounded-3';
                notice.textContent = @json(app()->getLocale() === 'en' ? 'Payment confirmed. Opening order result…' : 'Thanh toán đã được xác nhận. Đang mở kết quả đơn hàng…');
                window.location.href = resultUrl;
            } else if (data.payment_status === 'refunded') {
                stopped = true;
                notice.className = 'alert alert-info mt-4 mb-0 rounded-3';
                notice.textContent = @json(app()->getLocale() === 'en' ? 'Order payment has been refunded.' : 'Khoản thanh toán của đơn hàng đã được hoàn.');
            } else if (data.order_status === 'cancelled') {
                stopped = true;
                notice.className = 'alert alert-warning mt-4 mb-0 rounded-3';
                notice.textContent = @json(app()->getLocale() === 'en' ? 'Order has been cancelled.' : 'Đơn hàng đã bị hủy.');
            }
        } catch (error) {
            // Giữ trang thanh toán dùng được khi kết nối tạm gián đoạn.
        } finally {
            inFlight = false;
        }
    }

    checkStatus();
    const timer = window.setInterval(function () {
        if (stopped) {
            window.clearInterval(timer);
            return;
        }
        checkStatus();
    }, 5000);
})();
</script>
@endpush
