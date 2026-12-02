@extends('layouts.app')

@section('title', 'Hồ sơ & Sổ địa chỉ - TechStore B2C')

@push('styles')
<style>
    .ts-profile-banner {
        background: linear-gradient(135deg, var(--ts-navy, #0f172a) 0%, #1e3a8a 60%, var(--ts-blue, #2563eb) 100%);
        border-radius: 20px;
        color: #ffffff;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.14);
        position: relative;
        overflow: hidden;
    }
    .ts-profile-banner::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.07);
        right: -50px;
        top: -70px;
        pointer-events: none;
    }
    .ts-profile-avatar {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
        border: 2px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        font-size: 1.65rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ts-profile-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #f8fafc;
    }
    .ts-profile-card {
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
    }
    .ts-address-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        transition: border-color 0.16s ease, box-shadow 0.16s ease;
    }
    .ts-address-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
    }
    .ts-address-card.is-default {
        border-color: var(--ts-blue, #2563eb);
        background: #f8fbff;
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.08);
    }
</style>
@endpush

@section('content')
@php
    $roleLabels = ['customer' => 'Khách hàng', 'staff' => 'Nhân viên', 'admin' => 'Quản trị viên'];
    $userInitial = mb_strtoupper(mb_substr(trim((string) $user->name), 0, 1, 'UTF-8'), 'UTF-8') ?: 'U';
@endphp

<div class="ts-profile-banner p-4 p-md-5 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative">
        <div class="d-flex align-items-center gap-3 gap-md-4">
            <span class="ts-profile-avatar">{{ $userInitial }}</span>
            <div>
                <div class="small text-white-50 text-uppercase fw-semibold mb-1">Tài khoản của tôi</div>
                <h1 class="h3 fw-bold mb-1">{{ $user->name }}</h1>
                <div class="small text-white-50 d-flex flex-wrap align-items-center gap-2">
                    <span><i class="bi bi-envelope me-1"></i>{{ $user->email }}</span>
                    @if($user->phone)
                        <span>•</span>
                        <span><i class="bi bi-telephone me-1"></i>{{ $user->phone }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="ts-profile-chip">
                <i class="bi bi-person-badge"></i>{{ $roleLabels[$user->role] ?? $user->role }}
            </span>
            <span class="ts-profile-chip">
                <i class="bi bi-geo-alt"></i>{{ $addresses->count() }} địa chỉ
            </span>
            @if(Route::has('orders.index'))
                <a href="{{ route('orders.index') }}" class="btn btn-light btn-sm fw-semibold rounded-pill px-3">
                    <i class="bi bi-receipt-cutoff me-1"></i>Đơn hàng của tôi
                </a>
            @endif
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Cột trái: Thông tin cá nhân + Đổi mật khẩu --}}
    <div class="col-lg-5">
        <div class="ts-profile-card p-4 mb-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="bg-primary bg-opacity-10 text-primary rounded-3 px-2 py-1">
                    <i class="bi bi-person-vcard"></i>
                </span>
                <h5 class="fw-bold mb-0">Thông tin cá nhân</h5>
            </div>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="profile_name" class="form-label small fw-semibold">Họ và tên *</label>
                    <input id="profile_name" type="text" name="name" maxlength="120"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="mb-3">
                    <label for="profile_email" class="form-label small fw-semibold">Email đăng nhập *</label>
                    <input id="profile_email" type="email" name="email" maxlength="150"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="mb-3">
                    <label for="profile_phone" class="form-label small fw-semibold">Số điện thoại</label>
                    <input id="profile_phone" type="text" name="phone" maxlength="25"
                           class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $user->phone) }}" placeholder="VD: 0912345678">
                </div>
                <div class="mb-3">
                    <label for="profile_address" class="form-label small fw-semibold">Địa chỉ mặc định nhanh</label>
                    <textarea id="profile_address" name="address" rows="2" maxlength="500"
                              class="form-control @error('address') is-invalid @enderror"
                              placeholder="Số nhà, đường, quận/huyện...">{{ old('address', $user->address) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-sm px-4 py-2 rounded-3 fw-semibold">
                    <i class="bi bi-check2 me-1"></i>Lưu thông tin
                </button>
            </form>
        </div>

        <div class="ts-profile-card p-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="bg-warning bg-opacity-10 text-warning rounded-3 px-2 py-1">
                    <i class="bi bi-shield-lock"></i>
                </span>
                <h5 class="fw-bold mb-0">Đổi mật khẩu</h5>
            </div>

            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="current_password" class="form-label small fw-semibold">Mật khẩu hiện tại *</label>
                    <div class="input-group input-group-sm">
                        <input id="current_password" type="password" name="current_password" autocomplete="current-password"
                               class="form-control @error('current_password') is-invalid @enderror" required>
                        <button type="button" class="btn btn-outline-secondary" data-ts-toggle-pwd="current_password" aria-label="Hiện hoặc ẩn mật khẩu hiện tại">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="new_password" class="form-label small fw-semibold">Mật khẩu mới *</label>
                    <div class="input-group input-group-sm">
                        <input id="new_password" type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        <button type="button" class="btn btn-outline-secondary" data-ts-toggle-pwd="new_password" aria-label="Hiện hoặc ẩn mật khẩu mới">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="new_password_confirmation" class="form-label small fw-semibold">Nhập lại mật khẩu mới *</label>
                    <div class="input-group input-group-sm">
                        <input id="new_password_confirmation" type="password" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password"
                               class="form-control" required>
                        <button type="button" class="btn btn-outline-secondary" data-ts-toggle-pwd="new_password_confirmation" aria-label="Hiện hoặc ẩn xác nhận mật khẩu">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-outline-primary btn-sm px-4 py-2 rounded-3 fw-semibold">
                    <i class="bi bi-shield-check me-1"></i>Cập nhật mật khẩu
                </button>
            </form>
        </div>
    </div>

    {{-- Cột phải: Sổ địa chỉ giao hàng --}}
    <div class="col-lg-7">
        <div class="ts-profile-card p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="bg-primary bg-opacity-10 text-primary rounded-3 px-2 py-1">
                        <i class="bi bi-geo-alt"></i>
                    </span>
                    <h5 class="fw-bold mb-0">Sổ địa chỉ giao hàng ({{ $addresses->count() }})</h5>
                </div>
                <button class="btn btn-primary btn-sm rounded-3 px-3 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#addAddressForm">
                    <i class="bi bi-plus-lg me-1"></i>Thêm địa chỉ mới
                </button>
            </div>

            {{-- Form thêm mới --}}
            <div class="collapse {{ $addresses->isEmpty() ? 'show' : '' }} mb-4" id="addAddressForm">
                <form method="POST" action="{{ route('profile.addresses.store') }}" class="border rounded-4 p-3 bg-light">
                    @csrf
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-pin-map me-1"></i>Thêm địa chỉ giao hàng</h6>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Người nhận *</label>
                            <input type="text" name="recipient_name" maxlength="120" class="form-control form-control-sm" value="{{ old('recipient_name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Số điện thoại *</label>
                            <input type="text" name="recipient_phone" maxlength="25" class="form-control form-control-sm" value="{{ old('recipient_phone', $user->phone) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tỉnh / Thành phố *</label>
                            <input type="text" name="province" maxlength="100" class="form-control form-control-sm" placeholder="VD: Hà Nội" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Quận / Huyện *</label>
                            <input type="text" name="district" maxlength="100" class="form-control form-control-sm" placeholder="VD: Cầu Giấy" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Phường / Xã</label>
                            <input type="text" name="ward" maxlength="100" class="form-control form-control-sm" placeholder="VD: Dịch Vọng">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Địa chỉ cụ thể (số nhà, đường) *</label>
                            <input type="text" name="street_address" maxlength="255" class="form-control form-control-sm" placeholder="Số nhà, tên đường, tòa nhà..." required>
                        </div>
                        <div class="col-12">
                            <div class="form-check small mt-1">
                                <input class="form-check-input" type="checkbox" name="is_default" value="1" id="new_addr_default">
                                <label class="form-check-label" for="new_addr_default">Đặt làm địa chỉ mặc định</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm mt-3 px-3 rounded-3 fw-semibold">
                        <i class="bi bi-check2-circle me-1"></i>Lưu địa chỉ
                    </button>
                </form>
            </div>

            @forelse($addresses as $addr)
                <div class="ts-address-card p-3 mb-3 {{ $addr->is_default ? 'is-default' : '' }}">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                        <div>
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <strong class="text-dark">{{ $addr->recipient_name }}</strong>
                                <span class="text-muted">•</span>
                                <span class="text-secondary fw-medium">{{ $addr->recipient_phone }}</span>
                                @if($addr->is_default)
                                    <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">
                                        <i class="bi bi-check-circle-fill me-1"></i>Mặc định
                                    </span>
                                @endif
                            </div>
                            <div class="small text-secondary mt-2">
                                <i class="bi bi-geo-alt-fill text-muted me-1"></i>{{ $addr->full_address }}
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-1">
                            @if(! $addr->is_default)
                                <form method="POST" action="{{ route('profile.addresses.default', $addr) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-outline-primary btn-sm rounded-3" type="submit">Đặt mặc định</button>
                                </form>
                            @endif
                            <button class="btn btn-outline-secondary btn-sm rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#editAddr{{ $addr->id }}">
                                <i class="bi bi-pencil me-1"></i>Sửa
                            </button>
                            <form method="POST" action="{{ route('profile.addresses.destroy', $addr) }}" data-confirm="Xóa địa chỉ này?">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm rounded-3" type="submit" aria-label="Xóa địa chỉ">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="collapse mt-3" id="editAddr{{ $addr->id }}">
                        <form method="POST" action="{{ route('profile.addresses.update', $addr) }}" class="border-top pt-3">
                            @csrf @method('PUT')
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Người nhận *</label>
                                    <input type="text" name="recipient_name" maxlength="120" class="form-control form-control-sm" value="{{ $addr->recipient_name }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Số điện thoại *</label>
                                    <input type="text" name="recipient_phone" maxlength="25" class="form-control form-control-sm" value="{{ $addr->recipient_phone }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Tỉnh / TP *</label>
                                    <input type="text" name="province" maxlength="100" class="form-control form-control-sm" value="{{ $addr->province }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Quận / Huyện *</label>
                                    <input type="text" name="district" maxlength="100" class="form-control form-control-sm" value="{{ $addr->district }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Phường / Xã</label>
                                    <input type="text" name="ward" maxlength="100" class="form-control form-control-sm" value="{{ $addr->ward }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Địa chỉ cụ thể *</label>
                                    <input type="text" name="street_address" maxlength="255" class="form-control form-control-sm" value="{{ $addr->street_address }}" required>
                                </div>
                                <div class="col-12">
                                    <div class="form-check small mt-1">
                                        <input class="form-check-input" type="checkbox" name="is_default" value="1" id="def_{{ $addr->id }}" @checked($addr->is_default)>
                                        <label class="form-check-label" for="def_{{ $addr->id }}">Đặt làm địa chỉ mặc định</label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm mt-2 rounded-3 fw-semibold">Cập nhật địa chỉ</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center border rounded-4 p-4 bg-light text-muted">
                    <i class="bi bi-geo-alt fs-2 d-block mb-2 text-primary opacity-75"></i>
                    <div class="fw-semibold text-dark mb-1">Chưa có địa chỉ giao hàng</div>
                    <p class="small mb-0">Địa chỉ đầu tiên bạn thêm sẽ tự động được chọn làm mặc định khi thanh toán.</p>
                </div>
            @endforelse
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
