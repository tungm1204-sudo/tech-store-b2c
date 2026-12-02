@extends('layouts.admin')

@section('title', 'Quản lý Đánh giá & Bình luận - Admin TechStore')
@section('page_title', 'Kiểm duyệt Đánh giá & Phản hồi')

@push('styles')
<style>
    .ts-tabular { font-variant-numeric: tabular-nums; }
    .ts-mod-kpi {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }
    .ts-kpi-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    .ts-mod-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        padding: 18px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .ts-mod-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
    }
    .ts-mod-card.is-hidden {
        background: #f8fafc;
        border-style: dashed;
        opacity: 0.85;
    }
    .ts-mod-avatar {
        width: 40px;
        height: 40px;
        border-radius: 999px;
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ts-dot-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
{{-- 4 KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="ts-mod-kpi p-3 h-100 d-flex justify-content-between align-items-center gap-2">
            <div>
                <div class="small text-muted fw-medium">Tổng đánh giá</div>
                <div class="h4 fw-bold text-dark ts-tabular mb-0 mt-1">{{ $summary['total'] }}</div>
            </div>
            <span class="ts-kpi-icon bg-primary-subtle text-primary"><i class="bi bi-chat-square-quote"></i></span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="ts-mod-kpi p-3 h-100 d-flex justify-content-between align-items-center gap-2">
            <div>
                <div class="small text-muted fw-medium">Điểm TB toàn sàn</div>
                <div class="h4 fw-bold text-warning ts-tabular mb-0 mt-1">{{ $summary['avg_rating'] }} <small class="fs-6 text-muted">/ 5★</small></div>
            </div>
            <span class="ts-kpi-icon bg-warning-subtle text-warning"><i class="bi bi-star-fill"></i></span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="ts-mod-kpi p-3 h-100 d-flex justify-content-between align-items-center gap-2">
            <div>
                <div class="small text-muted fw-medium">Khách đã mua</div>
                <div class="h4 fw-bold text-success ts-tabular mb-0 mt-1">{{ $summary['verified_count'] }}</div>
            </div>
            <span class="ts-kpi-icon bg-success-subtle text-success"><i class="bi bi-patch-check-fill"></i></span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="ts-mod-kpi p-3 h-100 d-flex justify-content-between align-items-center gap-2">
            <div>
                <div class="small text-muted fw-medium">Chờ trả lời / Đang ẩn</div>
                <div class="h4 fw-bold text-danger ts-tabular mb-0 mt-1">{{ $summary['pending_reply'] }} / {{ $summary['hidden_count'] }}</div>
            </div>
            <span class="ts-kpi-icon bg-danger-subtle text-danger"><i class="bi bi-eye-slash"></i></span>
        </div>
    </div>
</div>

{{-- Bộ lọc đa tiêu chí --}}
<div class="ts-mod-kpi p-3 mb-4">
    <form action="{{ ts_route('admin.reviews.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-lg-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm rounded-3"
                   placeholder="Tìm tên sản phẩm, khách hàng hoặc nội dung...">
        </div>
        <div class="col-6 col-lg-2">
            <select name="rating" class="form-select form-select-sm rounded-3">
                <option value="">-- Số sao --</option>
                @for($s = 5; $s >= 1; $s--)
                    <option value="{{ $s }}" @selected((int) request('rating') === $s)>{{ $s }} Sao</option>
                @endfor
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <select name="status" class="form-select form-select-sm rounded-3">
                <option value="">-- Trạng thái --</option>
                <option value="approved" @selected(request('status') === 'approved')>Đang hiển thị</option>
                <option value="hidden" @selected(request('status') === 'hidden')>Đang ẩn</option>
            </select>
        </div>
        <div class="col-auto">
            <div class="form-check form-check-inline mb-0 small">
                <input type="checkbox" name="verified_only" value="1" class="form-check-input" id="verOnly" @checked(request('verified_only'))>
                <label class="form-check-label" for="verOnly">Đã mua hàng</label>
            </div>
            <div class="form-check form-check-inline mb-0 small">
                <input type="checkbox" name="unreplied_only" value="1" class="form-check-input" id="unrep" @checked(request('unreplied_only'))>
                <label class="form-check-label" for="unrep">Chưa phản hồi</label>
            </div>
        </div>
        <div class="col-lg-auto ms-lg-auto d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-primary rounded-3 px-3 fw-semibold">
                <i class="bi bi-funnel me-1"></i>Lọc
            </button>
            @if(request()->hasAny(['q', 'rating', 'status', 'verified_only', 'unreplied_only']))
                <a href="{{ ts_route('admin.reviews.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">Đặt lại</a>
            @endif
        </div>
    </form>
</div>

{{-- Danh sách kiểm duyệt --}}
<div class="d-flex flex-column gap-3">
    @forelse($reviews as $rv)
        @php
            $custName = $rv->user?->name ?? 'Khách hàng';
            $initial = mb_strtoupper(mb_substr(trim($custName), 0, 1));
        @endphp
        <div class="ts-mod-card {{ !$rv->is_approved ? 'is-hidden' : '' }}">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-2">
                <div class="d-flex align-items-start gap-3">
                    <span class="ts-mod-avatar">{{ $initial }}</span>
                    <div>
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <strong class="text-dark">{{ $custName }}</strong>
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill ts-tabular">
                                {{ $rv->rating }} ★
                            </span>
                            @if($rv->is_verified_purchase)
                                <span class="ts-dot-badge bg-success-subtle text-success border border-success-subtle">
                                    ● Đã mua hàng
                                </span>
                            @endif
                            <span class="ts-dot-badge {{ $rv->is_approved ? 'bg-info-subtle text-info-emphasis' : 'bg-secondary-subtle text-secondary' }}">
                                ● {{ $rv->is_approved ? 'Hiển thị' : 'Đang ẩn' }}
                            </span>
                            <span class="ts-dot-badge {{ $rv->admin_reply ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning-emphasis' }}">
                                ● {{ $rv->admin_reply ? 'Đã phản hồi' : 'Chờ phản hồi' }}
                            </span>
                        </div>

                        <div class="small text-muted mt-1 d-flex align-items-center flex-wrap gap-2">
                            @if($rv->product)
                                <a href="{{ ts_route(['products.show', 'reviews.index'], $rv->product->slug) }}"
                                   class="text-decoration-none fw-semibold text-primary" target="_blank" rel="noopener noreferrer">
                                    <i class="bi bi-laptop me-1"></i>{{ $rv->product->name }}
                                </a>
                                <span>•</span>
                            @endif
                            <span class="ts-tabular">{{ $rv->updated_at?->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <form action="{{ ts_route('admin.reviews.toggle', $rv) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm rounded-3 {{ $rv->is_approved ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                            <i class="bi {{ $rv->is_approved ? 'bi-eye-slash' : 'bi-eye' }} me-1"></i>{{ $rv->is_approved ? 'Tạm ẩn' : 'Duyệt hiển thị' }}
                        </button>
                    </form>
                    <form action="{{ ts_route('admin.reviews.destroy', $rv) }}" method="POST" onsubmit="return confirm('Xóa vĩnh viễn đánh giá này?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger rounded-3" title="Xóa vĩnh viễn">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>

            @if($rv->title)
                <div class="fw-bold text-dark mt-2">{{ $rv->title }}</div>
            @endif
            @if($rv->pros || $rv->cons)
                <div class="d-flex flex-wrap gap-2 mt-2 small">
                    @if($rv->pros)
                        <span class="badge bg-success-subtle text-success border border-success-subtle fw-normal px-2 py-1">
                            <i class="bi bi-plus-circle me-1"></i>Ưu điểm: {{ $rv->pros }}
                        </span>
                    @endif
                    @if($rv->cons)
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-normal px-2 py-1">
                            <i class="bi bi-dash-circle me-1"></i>Nhược điểm: {{ $rv->cons }}
                        </span>
                    @endif
                </div>
            @endif
            <p class="small text-secondary mt-2 mb-3" style="line-height: 1.6;">{{ $rv->comment }}</p>

            @if($rv->admin_reply)
                <div class="bg-primary-subtle bg-opacity-50 border border-primary-subtle rounded-3 p-2 px-3 mb-2 small">
                    <span class="fw-bold text-primary"><i class="bi bi-shield-check me-1"></i>Đã phản hồi</span>
                    @if($rv->replier)<span class="text-muted">bởi {{ $rv->replier->name }}</span>@endif
                    @if($rv->replied_at)<span class="text-muted ts-tabular">({{ $rv->replied_at->format('d/m/Y H:i') }})</span>@endif
                    : <span class="text-dark">{{ $rv->admin_reply }}</span>
                </div>
            @endif

            <form action="{{ ts_route('admin.reviews.reply', $rv) }}" method="POST" class="d-flex gap-2">
                @csrf
                <input type="text" name="admin_reply" value="{{ $rv->admin_reply }}"
                       class="form-control form-control-sm rounded-3"
                       placeholder="Nhập phản hồi chính thức từ TechStore Admin/CSKH..." required>
                <button class="btn btn-sm btn-primary rounded-3 text-nowrap px-3 fw-semibold">
                    <i class="bi bi-reply-fill me-1"></i>{{ $rv->admin_reply ? 'Cập nhật Reply' : 'Gửi Reply' }}
                </button>
            </form>
        </div>
    @empty
        <div class="ts-mod-kpi p-5 text-center text-muted">
            <i class="bi bi-chat-square-dots fs-1 d-block mb-2"></i>
            Không có đánh giá nào phù hợp bộ lọc.
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $reviews->links('pagination::bootstrap-5') }}</div>
@endsection
