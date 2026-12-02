@extends('layouts.admin')
@section('title', 'Phiếu Nhập kho')
@section('page_title', 'Phiếu Nhập kho')

@section('content')
@if($lowStock->isNotEmpty())
    <div class="alert alert-warning rounded-4 border-0 shadow-sm mb-3">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $lowStock->count() }} sản phẩm sắp hết hàng</div>
        <div class="small d-flex flex-wrap gap-1 mt-2">
            @foreach($lowStock->take(8) as $p)
                <span class="badge bg-white text-dark border">{{ $p->name }}: còn {{ $p->stock_quantity }}</span>
            @endforeach
            @if($lowStock->count() > 8) <span class="text-muted align-self-center ms-1">và {{ $lowStock->count() - 8 }} sản phẩm khác...</span>@endif
        </div>
    </div>
@endif

@php
    $badge = ['pending' => 'warning', 'approved' => 'success', 'cancelled' => 'secondary'];
    $label = ['pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'cancelled' => 'Đã hủy'];
@endphp

<div class="card kpi-card p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <form method="GET" class="d-flex align-items-center gap-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Tất cả trạng thái</option>
                <option value="pending" @selected(request('status') === 'pending')>Chờ duyệt</option>
                <option value="approved" @selected(request('status') === 'approved')>Đã duyệt</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Đã hủy</option>
            </select>
        </form>
        <a href="{{ route('admin.stock_receipts.create') }}" class="btn btn-primary text-nowrap">
            <i class="bi bi-plus-lg me-1"></i>Lập phiếu nhập
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-uppercase text-secondary">
                    <th>Mã phiếu</th>
                    <th>Nhà cung cấp</th>
                    <th class="text-center">Tổng SL</th>
                    <th class="text-end">Tổng giá trị</th>
                    <th>Trạng thái</th>
                    <th>Người lập</th>
                    <th>Ngày lập</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            @forelse($receipts as $r)
                <tr>
                    <td class="fw-bold text-nowrap">{{ $r->receipt_code }}</td>
                    <td>{{ $r->supplier_name }}</td>
                    <td class="text-center">{{ $r->total_qty ?? 0 }}</td>
                    <td class="text-end fw-semibold text-nowrap">{{ number_format($r->total_cost, 0, ',', '.') }}₫</td>
                    <td class="text-nowrap"><span class="badge bg-{{ $badge[$r->status] ?? 'secondary' }}">{{ $label[$r->status] ?? $r->status }}</span></td>
                    <td>{{ $r->creator->name ?? '—' }}</td>
                    <td class="text-nowrap">{{ $r->created_at->format('d/m/Y') }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.stock_receipts.show', $r) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye me-1"></i>Chi tiết
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Chưa có phiếu nhập nào.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $receipts->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
