@extends('layouts.app')

@section('title', 'Quên mật khẩu - TechStore B2C')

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
        background: rgba(37, 99, 235, 0.1);
        color: var(--ts-blue, #2563eb);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .ts-reset-steps {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }
    .ts-reset-step {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 8px 10px;
        text-align: center;
        font-size: 0.75rem;
        color: #475569;
    }
    .ts-reset-step.is-active {
        background: rgba(37, 99, 235, 0.08);
        border-color: rgba(37, 99, 235, 0.3);
        color: var(--ts-blue, #2563eb);
        font-weight: 600;
    }
    .ts-demo-reset-box {
        background: #f0f9ff;
        border: 1px dashed #38bdf8;
        border-radius: 14px;
        color: #0c4a6e;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center my-4 my-lg-5">
    <div class="col-md-7 col-lg-5">
        <div class="ts-reset-card p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="ts-reset-icon mb-3"><i class="bi bi-key-fill"></i></span>
                <h1 class="h4 fw-bold mb-1">Quên mật khẩu?</h1>
                <p class="small text-muted mb-0">
                    Nhập email đã đăng ký. Hệ thống sẽ tạo liên kết đặt lại mật khẩu có hiệu lực trong 60 phút (chỉ sử dụng một lần).
                </p>
            </div>

            <div class="ts-reset-steps mb-4">
                <div class="ts-reset-step is-active">1. Nhập email</div>
                <div class="ts-reset-step">2. Mở liên kết 60 phút</div>
                <div class="ts-reset-step">3. Đặt mật khẩu mới</div>
            </div>

            @if(session('demo_reset_url'))
                <div class="ts-demo-reset-box p-3 small mb-4">
                    <div class="fw-bold mb-1"><i class="bi bi-terminal me-1"></i>[Môi trường Local - Kiểm thử không cần SMTP]</div>
                    <div class="text-muted mb-1">Liên kết đặt lại mật khẩu:</div>
                    <a href="{{ session('demo_reset_url') }}" class="text-break fw-semibold">{{ session('demo_reset_url') }}</a>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Địa chỉ email *</label>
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
                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3">
                    <i class="bi bi-envelope-arrow-up me-1"></i>Gửi liên kết đặt lại
                </button>
            </form>

            <p class="text-center small text-muted mt-4 mb-0">
                <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i>Quay lại đăng nhập
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
