@extends('layouts.app')

@section('title', 'Đăng nhập - TechStore B2C')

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
        padding: 0.62rem 0.85rem;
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
                        <i class="bi bi-cpu-fill"></i>TechStore B2C Official
                    </span>
                    <h2 class="h3 fw-bold mb-2">Chào mừng bạn trở lại</h2>
                    <p class="small text-white-50 mb-4">
                        Đăng nhập để đồng bộ giỏ hàng, theo dõi đơn hàng theo thời gian thực và quản lý bảo hành điện tử.
                    </p>

                    <div class="d-flex flex-column gap-3 small">
                        <div class="d-flex align-items-start gap-3">
                            <span class="ts-auth-feature-icon"><i class="bi bi-truck"></i></span>
                            <div>
                                <div class="fw-semibold text-white">Theo dõi đơn &amp; RMA</div>
                                <div class="text-white-50">Kiểm tra tiến trình giao hàng 6 trạng thái và yêu cầu đổi trả nhanh.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="ts-auth-feature-icon"><i class="bi bi-geo-alt"></i></span>
                            <div>
                                <div class="fw-semibold text-white">Sổ địa chỉ đa điểm</div>
                                <div class="text-white-50">Lưu sẵn nhiều địa chỉ giao nhận, chọn mặc định chỉ với 1 lần chạm.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="ts-auth-feature-icon"><i class="bi bi-patch-check"></i></span>
                            <div>
                                <div class="fw-semibold text-white">Đánh giá đã xác thực</div>
                                <div class="text-white-50">Chia sẻ trải nghiệm thực tế và nhận huy hiệu Đã mua hàng.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-4 mt-4 border-top border-white border-opacity-10 small text-white-50 d-none d-lg-flex align-items-center gap-2">
                    <i class="bi bi-shield-lock text-info"></i>
                    <span>Phiên đăng nhập được bảo vệ chuẩn CSRF &amp; Bcrypt</span>
                </div>
            </div>

            <div class="col-lg-7 p-4 p-md-5 d-flex flex-column justify-content-center">
                <div class="mb-4">
                    <span class="text-primary fw-semibold small text-uppercase">Tài khoản thành viên</span>
                    <h1 class="h3 fw-bold mb-1 mt-1">Đăng nhập TechStore</h1>
                    <p class="small text-muted mb-0">Nhập thông tin tài khoản của bạn để tiếp tục mua sắm.</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3 ts-auth-input-group">
                        <label for="email" class="form-label fw-semibold small">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-secondary"><i class="bi bi-envelope"></i></span>
                            <input id="email" name="email" type="email" maxlength="150" autocomplete="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 ts-auth-input-group">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label fw-semibold small mb-0">Mật khẩu</label>
                            <a href="{{ route('password.request') }}" class="small text-decoration-none fw-semibold">Quên mật khẩu?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-secondary"><i class="bi bi-lock"></i></span>
                            <input id="password" name="password" type="password" autocomplete="current-password"
                                   class="form-control @error('password') is-invalid @enderror" placeholder="Nhập mật khẩu" required>
                            <button type="button" class="btn btn-outline-secondary" data-ts-toggle-pwd="password" aria-label="Hiện hoặc ẩn mật khẩu">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember" @checked(old('remember'))>
                        <label class="form-check-label small text-secondary" for="remember">Ghi nhớ đăng nhập trên thiết bị này</label>
                    </div>

                    <button type="submit" class="btn btn-primary ts-auth-submit w-100">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập
                    </button>
                </form>

                <p class="text-center small text-muted mt-4 mb-0">
                    Chưa có tài khoản? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Đăng ký ngay</a>
                </p>

                @if(app()->environment('local') && Route::has('dev.login'))
                    <div class="mt-4 pt-3 border-top">
                        <div class="small text-muted text-center mb-2">
                            <i class="bi bi-lightning-charge-fill text-warning me-1"></i>Đăng nhập nhanh kiểm thử (APP_ENV=local)
                        </div>
                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            <a href="{{ route('dev.login', 'admin') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">Admin</a>
                            <a href="{{ route('dev.login', 'staff') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Staff</a>
                            <a href="{{ route('dev.login', 'customer') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Customer</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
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
