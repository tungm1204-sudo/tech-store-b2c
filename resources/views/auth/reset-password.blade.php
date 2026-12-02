@extends('layouts.app')

@section('title', 'Đặt lại mật khẩu - TechStore B2C')

@push('styles')
<style>
    .ts-reset-card {
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        background: #ffffff;
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
    }
    .ts-reset-icon {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center my-4 my-lg-5">
    <div class="col-md-7 col-lg-5">
        <div class="ts-reset-card p-4 p-md-5">
            @if(! $tokenValid)
                <div class="text-center">
                    <span class="ts-reset-icon bg-danger bg-opacity-10 text-danger mb-3">
                        <i class="bi bi-shield-x"></i>
                    </span>
                    <h1 class="h4 fw-bold mb-2">Liên kết không hợp lệ</h1>
                    <div class="alert alert-danger small text-start rounded-3 mb-4">
                        Liên kết đặt lại mật khẩu không hợp lệ, đã hết hạn (quá 60 phút) hoặc đã được sử dụng.
                    </div>
                    <a href="{{ route('password.request') }}" class="btn btn-primary w-100 py-2 fw-semibold rounded-3">
                        <i class="bi bi-arrow-clockwise me-1"></i>Yêu cầu liên kết mới
                    </a>
                </div>
            @else
                <div class="text-center mb-4">
                    <span class="ts-reset-icon bg-primary bg-opacity-10 text-primary mb-3">
                        <i class="bi bi-shield-check"></i>
                    </span>
                    <h1 class="h4 fw-bold mb-1">Đặt lại mật khẩu</h1>
                    <p class="small text-muted mb-0">Thiết lập mật khẩu mới an toàn cho tài khoản của bạn.</p>
                </div>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-secondary"><i class="bi bi-envelope-check"></i></span>
                            <input id="email" name="email" type="email" class="form-control bg-light" value="{{ old('email', $email) }}" readonly required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small">Mật khẩu mới *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-secondary"><i class="bi bi-lock"></i></span>
                            <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password"
                                   class="form-control @error('password') is-invalid @enderror" placeholder="Tối thiểu 8 ký tự" required autofocus>
                            <button type="button" class="btn btn-outline-secondary" data-ts-toggle-pwd="password" aria-label="Hiện hoặc ẩn mật khẩu mới">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold small">Nhập lại mật khẩu mới *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-secondary"><i class="bi bi-shield-lock"></i></span>
                            <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" maxlength="72" autocomplete="new-password"
                                   class="form-control" placeholder="Nhập lại mật khẩu mới" required>
                            <button type="button" class="btn btn-outline-secondary" data-ts-toggle-pwd="password_confirmation" aria-label="Hiện hoặc ẩn xác nhận mật khẩu">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3">
                        <i class="bi bi-check2-circle me-1"></i>Lưu mật khẩu mới
                    </button>
                </form>
            @endif

            <p class="text-center small text-muted mt-4 mb-0">
                <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i>Quay lại đăng nhập
                </a>
            </p>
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
