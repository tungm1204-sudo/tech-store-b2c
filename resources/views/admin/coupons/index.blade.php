@extends('layouts.admin')
@section('title', 'Mã giảm giá')
@section('page_title', 'Mã giảm giá')

@section('content')
<div class="card kpi-card p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <div class="input-group">
                <span class="input-group-text bg-light text-secondary"><i class="bi bi-search"></i></span>
                <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm mã...">
            </div>
            <button class="btn btn-outline-primary text-nowrap"><i class="bi bi-funnel me-1"></i>Tìm</button>
            @if(request()->filled('q'))
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary text-nowrap">Đặt lại</a>
            @endif
        </form>
        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary text-nowrap">
            <i class="bi bi-plus-lg me-1"></i>Thêm mã
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-uppercase text-secondary">
                    <th>Mã</th>
                    <th>Giảm</th>
                    <th>Đơn tối thiểu</th>
                    <th>Đã dùng</th>
                    <th>Hết hạn</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            @forelse($coupons as $c)
                <tr>
                    <td class="fw-bold text-nowrap">{{ $c->code }}</td>
                    <td class="fw-semibold text-nowrap">{{ $c->discount_type === 'percent' ? (int) $c->discount_value . '%' : number_format($c->discount_value, 0, ',', '.') . '₫' }}</td>
                    <td class="text-nowrap">{{ number_format($c->min_order_amount, 0, ',', '.') }}₫</td>
                    <td class="text-nowrap">{{ $c->used_count }} / {{ $c->max_uses }}</td>
                    <td class="text-nowrap">{{ $c->expires_at ? $c->expires_at->format('d/m/Y H:i') : '—' }}</td>
                    <td class="text-nowrap">
                        @if(!$c->is_active)
                            <span class="badge bg-secondary">Đã khóa</span>
                        @elseif($c->expires_at && $c->expires_at->isPast())
                            <span class="badge bg-warning text-dark">Hết hạn</span>
                        @elseif($c->used_count >= $c->max_uses)
                            <span class="badge bg-warning text-dark">Hết lượt</span>
                        @else
                            <span class="badge bg-success">Hoạt động</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.coupons.edit', $c) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil me-1"></i>Sửa
                        </a>
                        <form action="{{ route('admin.coupons.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa mã {{ $c->code }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">Chưa có mã giảm giá.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $coupons->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
