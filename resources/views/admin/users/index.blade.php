@extends('layouts.admin')

@section('title', 'Quản lý Tài khoản & RBAC')
@section('page_title', 'Quản lý Tài khoản & Phân quyền RBAC')

@push('styles')
<style>
    .ts-tabular {
        font-variant-numeric: tabular-nums;
    }
    .ts-user-kpi {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }
    .ts-user-kpi:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
    }
    .ts-user-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .ts-user-card {
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
    }
    .ts-user-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 13px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        transition: all 0.15s ease;
    }
    .ts-user-pill:hover {
        color: #0f172a;
        background: #e2e8f0;
    }
    .ts-user-pill.is-active {
        background: var(--ts-navy, #0f172a);
        color: #ffffff;
        border-color: var(--ts-navy, #0f172a);
    }
    .ts-user-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        font-size: 0.88rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ts-dot-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 600;
    }
    .ts-dot-status::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }
    .ts-user-table tbody td {
        padding-top: 13px;
        padding-bottom: 13px;
    }
</style>
@endpush

@section('content')
@php
    $hasActiveFilter = request()->filled('q') || request()->filled('role') || request()->filled('status');
    $currentRole = request('role');
    $currentStatus = request('status');
@endphp

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card kpi-card ts-user-kpi p-3 h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small text-muted fw-semibold">Tổng tài khoản</div>
                    <div class="fs-3 fw-bold text-dark ts-tabular mt-1">{{ $summary['total'] }}</div>
                </div>
                <span class="ts-user-kpi-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-people-fill"></i>
                </span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card kpi-card ts-user-kpi p-3 h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small text-muted fw-semibold">Admin / Staff</div>
                    <div class="fs-3 fw-bold text-dark ts-tabular mt-1">{{ $summary['admin'] }} / {{ $summary['staff'] }}</div>
                </div>
                <span class="ts-user-kpi-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-shield-lock-fill"></i>
                </span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card kpi-card ts-user-kpi p-3 h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small text-muted fw-semibold">Khách hàng</div>
                    <div class="fs-3 fw-bold text-success ts-tabular mt-1">{{ $summary['customer'] }}</div>
                </div>
                <span class="ts-user-kpi-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-person-check-fill"></i>
                </span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card kpi-card ts-user-kpi p-3 h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small text-muted fw-semibold">Đang tạm khóa</div>
                    <div class="fs-3 fw-bold text-danger ts-tabular mt-1">{{ $summary['locked'] }}</div>
                </div>
                <span class="ts-user-kpi-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-person-lock"></i>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="ts-user-card p-3 p-md-4">
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.users.index') }}"
           class="ts-user-pill {{ ! $hasActiveFilter ? 'is-active' : '' }}">
            Tất cả <span class="opacity-75 ts-tabular">({{ $summary['total'] }})</span>
        </a>
        <a href="{{ route('admin.users.index', ['role' => 'admin']) }}"
           class="ts-user-pill {{ $currentRole === 'admin' && ! $currentStatus ? 'is-active' : '' }}">
            Quản trị viên <span class="opacity-75 ts-tabular">({{ $summary['admin'] }})</span>
        </a>
        <a href="{{ route('admin.users.index', ['role' => 'staff']) }}"
           class="ts-user-pill {{ $currentRole === 'staff' && ! $currentStatus ? 'is-active' : '' }}">
            Nhân viên <span class="opacity-75 ts-tabular">({{ $summary['staff'] }})</span>
        </a>
        <a href="{{ route('admin.users.index', ['role' => 'customer']) }}"
           class="ts-user-pill {{ $currentRole === 'customer' && ! $currentStatus ? 'is-active' : '' }}">
            Khách hàng <span class="opacity-75 ts-tabular">({{ $summary['customer'] }})</span>
        </a>
        <a href="{{ route('admin.users.index', ['status' => 'locked']) }}"
           class="ts-user-pill {{ $currentStatus === 'locked' ? 'is-active' : '' }}">
            Đang khóa <span class="opacity-75 ts-tabular">({{ $summary['locked'] }})</span>
        </a>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-center mb-4">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-light text-secondary"><i class="bi bi-search"></i></span>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm theo tên, email hoặc SĐT...">
            </div>
        </div>
        <div class="col-md-3">
            <select name="role" class="form-select">
                <option value="">Tất cả vai trò</option>
                @foreach($roleLabels as $key => $label)
                    <option value="{{ $key }}" @selected($currentRole === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Mọi trạng thái</option>
                <option value="active" @selected($currentStatus === 'active')>Hoạt động</option>
                <option value="locked" @selected($currentStatus === 'locked')>Đã khóa</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1 fw-semibold"><i class="bi bi-funnel me-1"></i>Lọc</button>
            @if($hasActiveFilter)
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary" title="Xóa bộ lọc">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 ts-user-table">
            <thead class="table-light">
                <tr class="small text-uppercase text-secondary">
                    <th>ID</th>
                    <th>Người dùng</th>
                    <th class="text-center">Hoạt động</th>
                    <th>Vai trò (RBAC)</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            @forelse($users as $u)
                @php
                    $isSelf = (int) $u->id === (int) auth()->id();
                    $avatarInitial = mb_strtoupper(mb_substr(trim((string) $u->name), 0, 1, 'UTF-8'), 'UTF-8') ?: 'U';
                    $avatarClass = match ($u->role) {
                        'admin' => 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25',
                        'staff' => 'bg-info bg-opacity-10 text-info border border-info border-opacity-25',
                        default => 'bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25',
                    };
                @endphp
                <tr class="{{ $u->is_active ? '' : 'table-light text-muted' }}">
                    <td class="text-muted fw-semibold ts-tabular">#{{ $u->id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <span class="ts-user-avatar {{ $avatarClass }}">{{ $avatarInitial }}</span>
                            <div>
                                <div class="fw-semibold text-dark d-flex align-items-center gap-2">
                                    <span>{{ $u->name }}</span>
                                    @if($isSelf)
                                        <span class="badge rounded-pill bg-info bg-opacity-25 text-dark" style="font-size: 0.7rem;">Bạn</span>
                                    @endif
                                </div>
                                <div class="small text-muted">
                                    {{ $u->email }}
                                    @if($u->phone)
                                        <span class="mx-1">•</span>{{ $u->phone }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="text-center small">
                        <span class="badge bg-light text-dark border ts-tabular">{{ $u->orders_count }} đơn</span>
                        <span class="badge bg-light text-dark border ts-tabular">{{ $u->reviews_count }} đánh giá</span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.role', $u) }}" class="d-flex gap-1 align-items-center">
                            @csrf @method('PATCH')
                            <select name="role" class="form-select form-select-sm" style="width: 150px;" @disabled($isSelf)>
                                @foreach($roleLabels as $key => $label)
                                    <option value="{{ $key }}" @selected($u->role === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @if(! $isSelf)
                                <button class="btn btn-sm btn-outline-primary" type="submit" title="Lưu vai trò">
                                    <i class="bi bi-check2"></i>
                                </button>
                            @endif
                        </form>
                    </td>
                    <td class="text-center">
                        @if($u->is_active)
                            <span class="ts-dot-status bg-success bg-opacity-10 text-success">Hoạt động</span>
                        @else
                            <span class="ts-dot-status bg-danger bg-opacity-10 text-danger">Đã khóa</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if(! $isSelf)
                            <form method="POST" action="{{ route('admin.users.toggle_status', $u) }}" class="d-inline"
                                  onsubmit="return confirm('{{ $u->is_active ? 'Khóa' : 'Mở khóa' }} tài khoản {{ $u->email }}?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm rounded-3 {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" type="submit">
                                    <i class="bi {{ $u->is_active ? 'bi-lock' : 'bi-unlock' }} me-1"></i>{{ $u->is_active ? 'Khóa' : 'Mở khóa' }}
                                </button>
                            </form>
                        @else
                            <span class="small text-muted">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-people fs-3 d-block mb-2 opacity-50"></i>
                        Không tìm thấy tài khoản nào phù hợp với bộ lọc hiện tại.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
