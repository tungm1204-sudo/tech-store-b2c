@extends('layouts.app')

@section('title', 'Đăng ký tài khoản - TechStore B2C')

@push('styles')
<style>
    .ts-auth-shell {
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
    }
    .ts-auth-showcase {
        background: linear-gradient(155deg, var(--ts-navy, #0f172a) 0%, #1e3a8a 58%, var(--ts-accent, #0ea5e9) 100%);
        color: #f8fafc;
        position: relative;
        overflow: hidden;
    }
    .ts-auth-showcase::after {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        right: -70px;
        bottom: -70px;
        pointer-events: none;
    }
    .ts-auth-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #e0f2fe;
    }
    .ts-auth-feature-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.14);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #7dd3fc;
    }
    .ts-auth-input-group .form-control {
        border-color: #cbd5e1;
        padding: 0.6rem 0.85rem;
    }
    .ts-auth-input-group .form-control:focus {
        border-color: var(--ts-blue, #2563eb);
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.14);
    }
    .ts-auth-input-group .input-group-text,
    .ts-auth-input-group .btn-outline-secondary {
        border-color: #cbd5e1;
    }
    .ts-auth-submit {
        background: linear-gradient(135deg, var(--ts-blue, #2563eb) 0%, #1d4ed8 100%);
        border: none;
        border-radius: 12px;
        padding: 0.72rem 1rem;
        font-weight: 600;
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.24);
    }
    .ts-auth-submit:hover {
        filter: brightness(1.04);
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center my-4 my-lg-5">
    <div class="col-lg-10 col-xl-9">
        <div class="ts-auth-shell row g-0">
            <div class="col-lg-5 ts-auth-showcase p-4 p-xl-5 d-flex flex-column justify-content-between">
                <div>
                    <span class="ts-auth-badge mb-3">
                        <i class="bi bi-stars"></i>Thành viên mới TechStore
                    </span>
                    <h2 class="h3 fw-bold mb-2">Khởi tạo tài khoản chỉ trong 30 giây</h2>
                    <p class="small text-white-50 mb-4">
                        Nhận đầy đủ quyền lợi mua sắm, lưu sản phẩm yêu thích, áp dụng mã giảm giá và bảo hành chính hãng.
                    </p>

                    <div class="d-flex flex-column gap-3 small">
                        <div class="d-flex align-items-start gap-3">
                            <span class="ts-auth-feature-icon"><i class="bi bi-ticket-perforated"></i></span>
                            <div>
                                <div class="fw-semibold text-white">Ưu đãi thành viên</div>
                                <div class="text-white-50">Áp dụng mã giảm giá độc quyền và miễn phí vận chuyển đơn từ 5.000.000₫.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="ts-auth-feature-icon"><i class="bi bi-bag-check"></i></span>
                            <div>
                                <div class="fw-semibold text-white">Thanh toán COD &amp; VietQR</div>
                                <div class="text-white-50">Hỗ trợ nhiều phương thức thanh toán nhanh chóng, minh bạch hóa đơn.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-4 mt-4 border-top border-white border-opacity-10">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-white bg-opacity-10 small">
                        <i class="bi bi-shield-check text-info"></i>
                        <span>Quyền mặc định: Khách hàng (Customer) · Mã hóa Bcrypt</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 p-4 p-md-5">
                <div class="mb-4">
                    <span class="text-primary fw-semibold small text-uppercase">Đăng ký thành viên</span>
                    <h1 class="h3 fw-bold mb-1 mt-1">Tạo tài khoản mới</h1>
                    <p class="small text-muted mb-0">Tài khoản đăng ký mới luôn được cấp quyền Khách hàng (Customer).</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3 ts-auth-input-group">
                        <label for="name" class="form-label fw-semibold small">Họ và tên *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-secondary"><i class="bi bi-person"></i></span>
                            <input id="name" name="name" type="text" maxlength="120" autocomplete="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="VD: Nguyễn Minh Tự" required autofocus>
                        </div>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3 ts-auth-input-group">
                        <div class="col-md-7">
                            <label for="email" class="form-label fw-semibold small">Email *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="bi bi-envelope"></i></span>
                                <input id="email" name="email" type="email" maxlength="150" autocomplete="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" placeholder="you@example.com" required>
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-5">
                            <label for="phone" class="form-label fw-semibold small">Số điện thoại</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="bi bi-telephone"></i></span>
                                <input id="phone" name="phone" type="text" maxlength="25" autocomplete="tel"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone') }}" placeholder="0912345678">
                            </div>
                            @error('phone')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 ts-auth-input-group">
                        <label for="password" class="form-label fw-semibold small">Mật khẩu *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-secondary"><i class="bi bi-lock"></i></span>
                            <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password"
                                   class="form-control @error('password') is-invalid @enderror" placeholder="Tối thiểu 8 ký tự" required>
                            <button type="button" class="btn btn-outline-secondary" data-ts-toggle-pwd="password" aria-label="Hiện hoặc ẩn mật khẩu">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Từ 8 đến 72 ký tự (tối đa 72 byte).</div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4 ts-auth-input-group">
                        <label for="password_confirmation" class="form-label fw-semibold small">Nhập lại mật khẩu *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-secondary"><i class="bi bi-shield-lock"></i></span>
                            <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" maxlength="72" autocomplete="new-password"
                                   class="form-control" placeholder="Nhập lại mật khẩu" required>
                            <button type="button" class="btn btn-outline-secondary" data-ts-toggle-pwd="password_confirmation" aria-label="Hiện hoặc ẩn mật khẩu xác nhận">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary ts-auth-submit w-100">
                        <i class="bi bi-check2-circle me-1"></i>Đăng ký tài khoản
                    </button>
                </form>

                <p class="text-center small text-muted mt-4 mb-0">
                    Đã có tài khoản? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Đăng nhập</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
    document.querySelectorAll('[data-ts-toggle-pwd]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = document.getElementById(btn.getAttribute('data-ts-toggle-pwd'));
            if (!target) return;
            var isHidden = target.type === 'password';
            target.type = isHidden ? 'text' : 'password';
            var icon = btn.querySelector('i');
            if (icon) {
                icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
        });
    });
</script>
@endpush
