@extends('layouts.admin')

@section('title', 'Thống kê Doanh thu & Biểu đồ - Admin TechStore')
@section('page_title', 'Thống kê Doanh thu & Vận hành')

@push('styles')
<style>
    .ts-dash-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }
    .ts-tabular {
        font-variant-numeric: tabular-nums;
    }
    .ts-kpi-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }
    .ts-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
    }
    .ts-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    .ts-segmented {
        display: inline-flex;
        flex-wrap: wrap;
        max-width: 100%;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        gap: 4px;
    }
    .ts-segmented a {
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 600;
        color: #475569;
        text-decoration: none;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .ts-segmented a:hover {
        color: #0f172a;
    }
    .ts-segmented a.is-active {
        background: #0f172a;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.18);
    }
    .ts-dot-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 600;
    }
    .ts-chart-wrap {
        position: relative;
        width: 100%;
    }
    .ts-table-clean tbody td {
        padding-top: 11px;
        padding-bottom: 11px;
    }
</style>
@endpush

@section('content')
@php
    $completionRate = $kpis['total_orders'] > 0
        ? round(($kpis['delivered_orders'] / $kpis['total_orders']) * 100, 1)
        : 0;
    $catTotalRevenue = (float) $categoryStats->sum('revenue');
@endphp

{{-- Thanh điều khiển chu kỳ & Xuất CSV --}}
<div class="ts-dash-card p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <form action="{{ ts_route('admin.dashboard') }}" method="GET" class="d-flex align-items-center flex-wrap gap-2">
            <div class="ts-segmented" role="group" aria-label="Chu kỳ thống kê">
                <a href="{{ ts_route('admin.dashboard', ['period' => 'day']) }}" class="{{ $period === 'day' ? 'is-active' : '' }}">Ngày (14d)</a>
                <a href="{{ ts_route('admin.dashboard', ['period' => 'month', 'year' => $selectedYear]) }}" class="{{ $period === 'month' ? 'is-active' : '' }}">Tháng</a>
                <a href="{{ ts_route('admin.dashboard', ['period' => 'year']) }}" class="{{ $period === 'year' ? 'is-active' : '' }}">Năm</a>
            </div>

            <input type="hidden" name="period" value="{{ $period }}">
            <select name="year" class="form-select form-select-sm rounded-3" style="width:auto;" data-auto-submit="true">
                @foreach($availableYears as $y)
                    <option value="{{ $y }}" @selected($selectedYear == $y)>Năm {{ $y }}</option>
                @endforeach
            </select>

            <div class="d-flex align-items-center flex-wrap gap-1" style="max-width:100%;">
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control form-control-sm rounded-3" style="width: 138px; max-width: 100%;" title="Từ ngày">
                <span class="text-muted small">→</span>
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control form-control-sm rounded-3" style="width: 138px; max-width: 100%;" title="Đến ngày">
            </div>

            <button type="submit" class="btn btn-sm btn-primary rounded-3 px-3 fw-semibold">
                <i class="bi bi-funnel me-1"></i>Lọc
            </button>
            @if(request('from_date') || request('to_date'))
                <a href="{{ ts_route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary rounded-3">Đặt lại</a>
            @endif
        </form>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ ts_route('admin.reports.export', ['type' => 'revenue']) }}" class="btn btn-sm btn-success rounded-3 fw-semibold">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i>CSV Doanh thu
            </a>
            <a href="{{ ts_route('admin.reports.export', ['type' => 'inventory']) }}" class="btn btn-sm btn-outline-warning text-dark rounded-3 fw-semibold">
                <i class="bi bi-box-seam me-1"></i>CSV Tồn kho
            </a>
            <a href="{{ ts_route('admin.reports.export', ['type' => 'reviews']) }}" class="btn btn-sm btn-outline-primary rounded-3 fw-semibold">
                <i class="bi bi-star me-1"></i>CSV Đánh giá
            </a>
        </div>
    </div>
</div>

{{-- 6 KPI Cards (2 hàng x 3 thẻ để số tiền VNĐ rộng rãi, không xuống dòng) --}}
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-4">
        <div class="ts-kpi-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <div class="text-uppercase text-muted fw-semibold" style="font-size: 11.5px; letter-spacing: .04em;">Tổng Doanh thu (Hợp lệ)</div>
                    <div class="h4 fw-bold text-dark ts-tabular mt-2 mb-1">{{ number_format($kpis['total_revenue'], 0, ',', '.') }}₫</div>
                    <div class="small text-success fw-medium ts-tabular">
                        <i class="bi bi-check-circle-fill me-1"></i>Thực thu đã giao: {{ number_format($kpis['delivered_revenue'], 0, ',', '.') }}₫
                    </div>
                </div>
                <span class="ts-kpi-icon bg-primary-subtle text-primary"><i class="bi bi-currency-dollar"></i></span>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="ts-kpi-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <div class="text-uppercase text-muted fw-semibold" style="font-size: 11.5px; letter-spacing: .04em;">Tổng Đơn hàng</div>
                    <div class="h4 fw-bold text-dark ts-tabular mt-2 mb-1">{{ number_format($kpis['total_orders']) }} đơn</div>
                    <div class="small text-muted ts-tabular">
                        Hoàn thành: <strong class="text-success">{{ $kpis['delivered_orders'] }}</strong> ({{ $completionRate }}%)
                    </div>
                </div>
                <span class="ts-kpi-icon bg-success-subtle text-success"><i class="bi bi-bag-check"></i></span>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="ts-kpi-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <div class="text-uppercase text-muted fw-semibold" style="font-size: 11.5px; letter-spacing: .04em;">Giá trị Đơn Trung bình (AOV)</div>
                    <div class="h4 fw-bold text-dark ts-tabular mt-2 mb-1">{{ number_format($kpis['avg_order_value'], 0, ',', '.') }}₫</div>
                    <div class="small text-muted ts-tabular">
                        Danh mục đang kinh doanh: <strong>{{ $kpis['total_products'] }}</strong> sản phẩm
                    </div>
                </div>
                <span class="ts-kpi-icon bg-info-subtle text-info"><i class="bi bi-graph-up"></i></span>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="ts-kpi-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <div class="text-uppercase text-muted fw-semibold" style="font-size: 11.5px; letter-spacing: .04em;">Điểm Đánh giá Toàn sàn</div>
                    <div class="h4 fw-bold text-dark ts-tabular mt-2 mb-1">{{ $kpis['avg_rating'] }} <small class="fs-6 text-warning">★ / 5.0</small></div>
                    <div class="small text-muted ts-tabular">
                        Tổng cộng <strong>{{ $kpis['total_reviews'] }}</strong> lượt bình luận
                    </div>
                </div>
                <span class="ts-kpi-icon bg-warning-subtle text-warning"><i class="bi bi-star-fill"></i></span>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="ts-kpi-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <div class="text-uppercase text-muted fw-semibold" style="font-size: 11.5px; letter-spacing: .04em;">Cảnh báo Sắp hết kho</div>
                    <div class="h4 fw-bold {{ $kpis['low_stock_count'] > 0 ? 'text-danger' : 'text-success' }} ts-tabular mt-2 mb-1">
                        {{ $kpis['low_stock_count'] }} sản phẩm
                    </div>
                    <div class="small text-muted">
                        Tồn kho hiện tại ≤ ngưỡng cảnh báo
                    </div>
                </div>
                <span class="ts-kpi-icon bg-danger-subtle text-danger"><i class="bi bi-exclamation-triangle-fill"></i></span>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="ts-kpi-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <div class="text-uppercase text-muted fw-semibold" style="font-size: 11.5px; letter-spacing: .04em;">Tác vụ Vận hành Chờ xử lý</div>
                    <div class="h4 fw-bold text-dark ts-tabular mt-2 mb-1">{{ $kpis['pending_rma_count'] }} RMA / {{ $kpis['pending_receipts'] }} Nhập</div>
                    <div class="small text-muted">
                        Yêu cầu bảo hành &amp; phiếu nhập kho chờ duyệt
                    </div>
                </div>
                <span class="ts-kpi-icon bg-secondary-subtle text-secondary"><i class="bi bi-tools"></i></span>
            </div>
        </div>
    </div>
</div>

{{-- Hàng biểu đồ 1: Xu hướng Doanh thu & Tỷ trọng Danh mục --}}
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="ts-dash-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Xu hướng Doanh thu &amp; Số lượng Đơn hàng</h6>
                    <small class="text-muted">Chu kỳ hiển thị: <span class="text-uppercase fw-semibold">{{ $period }}</span> (Loại trừ đơn hủy)</small>
                </div>
            </div>
            <div class="ts-chart-wrap" style="height: 290px;">
                <canvas id="revenueTrendChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ts-dash-card p-4 h-100 d-flex flex-column">
            <div class="mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-pie-chart-fill text-success me-2"></i>Tỷ trọng Theo Danh mục</h6>
                <small class="text-muted ts-tabular">Tổng: {{ number_format($catTotalRevenue, 0, ',', '.') }}₫</small>
            </div>
            <div class="ts-chart-wrap flex-grow-1" style="height: 270px;">
                <canvas id="categoryShareChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Hàng biểu đồ 2: Top Bán chạy, Trạng thái Đơn & Điểm Đánh giá --}}
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="ts-dash-card p-4 h-100">
            <div class="mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-trophy-fill text-warning me-2"></i>Top Sản phẩm Bán chạy</h6>
                <small class="text-muted">Xếp hạng theo số lượng đã bán</small>
            </div>
            <div class="ts-chart-wrap" style="height: 260px;">
                <canvas id="topProductsChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ts-dash-card p-4 h-100">
            <div class="mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-diagram-3-fill text-primary me-2"></i>Phân bố Trạng thái Đơn</h6>
                <small class="text-muted">Theo 6 trạng thái xử lý</small>
            </div>
            <div class="ts-chart-wrap" style="height: 260px;">
                <canvas id="orderStatusChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="ts-dash-card p-4 h-100">
            <div class="mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-star-half text-warning me-2"></i>Phổ Điểm Đánh giá</h6>
                <small class="text-muted">Phân bố 5★ → 1★</small>
            </div>
            <div class="ts-chart-wrap" style="height: 260px;">
                <canvas id="ratingDistChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Bảng Cảnh báo Tồn kho & Đơn hàng Gần nhất --}}
<div class="row g-4">
    <div class="col-lg-6">
        <div class="ts-dash-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold text-danger mb-0"><i class="bi bi-exclamation-triangle-fill me-2"></i>Cảnh báo Sản phẩm Sắp hết hàng</h6>
                    <small class="text-muted">Ưu tiên nhập bổ sung kịp thời</small>
                </div>
                <a href="{{ ts_route('admin.stock_receipts.index') }}" class="btn btn-sm btn-outline-danger rounded-3 fw-semibold">
                    Lập Phiếu nhập
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 ts-table-clean">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th>SKU</th>
                            <th>Tên thiết bị</th>
                            <th class="text-center">Tồn / Ngưỡng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockProducts as $lp)
                            <tr>
                                <td class="small"><code>{{ $lp->sku }}</code></td>
                                <td class="small fw-semibold text-dark">{{ Str::limit($lp->name, 38) }}</td>
                                <td class="text-center ts-tabular">
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-2">
                                        {{ $lp->stock_quantity }} / {{ $lp->low_stock_threshold }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-success small py-4">
                                    <i class="bi bi-check-circle-fill me-1"></i>Tất cả sản phẩm đều đủ tồn kho an toàn.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="ts-dash-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Đơn hàng Gần nhất</h6>
                    <small class="text-muted">6 đơn mới phát sinh trên hệ thống</small>
                </div>
                <a href="{{ ts_route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary rounded-3 fw-semibold">
                    Quản lý Đơn
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 ts-table-clean">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th class="text-end">Tổng tiền</th>
                            <th class="text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $ro)
                            <tr>
                                <td>
                                    <a href="{{ ts_route('admin.orders.show', $ro) }}" class="fw-bold text-decoration-none ts-tabular">
                                        {{ $ro->order_code }}
                                    </a>
                                </td>
                                <td class="small text-dark">{{ $ro->customer_name }}</td>
                                <td class="small fw-bold text-danger text-end ts-tabular">{{ number_format($ro->total_amount, 0, ',', '.') }}₫</td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $ro->status_badge }} rounded-pill">{{ $ro->status_label }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
Chart.defaults.font.family = "'Segoe UI', system-ui, -apple-system, sans-serif";
Chart.defaults.color = '#64748b';

const trendLabels   = @json($trendLabels);
const trendRevenues = @json($trendRevenues);
const trendCounts   = @json($trendCounts);
const catLabels     = @json($categoryStats->pluck('name'));
const catValues     = @json($categoryStats->pluck('revenue'));
const topLabels     = @json($topProducts->pluck('name')->map(fn($n) => Str::limit($n, 24)));
const topValues     = @json($topProducts->pluck('sold_count'));
const statusLabels  = @json($orderStatusStats->pluck('label'));
const statusValues  = @json($orderStatusStats->pluck('count'));
const ratingLabels  = @json(collect($ratingStats)->pluck('label'));
const ratingValues  = @json(collect($ratingStats)->pluck('count'));

const vndFormatter = new Intl.NumberFormat('vi-VN');
const gridStyle = { color: 'rgba(148, 163, 184, 0.16)', drawBorder: false };
const cleanTooltip = {
    backgroundColor: '#0f172a',
    titleColor: '#f8fafc',
    bodyColor: '#e2e8f0',
    padding: 10,
    cornerRadius: 8,
};

new Chart(document.getElementById('revenueTrendChart'), {
    type: 'bar',
    data: {
        labels: trendLabels,
        datasets: [
            {
                label: @json(app()->getLocale() === 'en' ? 'Revenue (VND)' : 'Doanh thu (VNĐ)'),
                data: trendRevenues,
                backgroundColor: 'rgba(37, 99, 235, 0.82)',
                hoverBackgroundColor: '#1d4ed8',
                borderRadius: 8,
                borderSkipped: false,
                yAxisID: 'y',
            },
            {
                label: @json(app()->getLocale() === 'en' ? 'Orders' : 'Số đơn hàng'),
                data: trendCounts,
                type: 'line',
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.15)',
                pointBackgroundColor: '#f59e0b',
                pointRadius: 3.5,
                tension: 0.35,
                yAxisID: 'y1',
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { position: 'top', align: 'end', labels: { usePointStyle: true, boxWidth: 8 } },
            tooltip: {
                ...cleanTooltip,
                callbacks: {
                    label: (ctx) => ctx.datasetIndex === 0
                        ? ` ${@json(app()->getLocale() === 'en' ? 'Revenue' : 'Doanh thu')}: ${vndFormatter.format(ctx.parsed.y)}₫`
                        : ` ${@json(app()->getLocale() === 'en' ? 'Orders' : 'Số đơn')}: ${ctx.parsed.y}${@json(app()->getLocale() === 'en' ? '' : ' đơn')}`
                }
            }
        },
        scales: {
            x: { grid: { display: false } },
            y: {
                beginAtZero: true,
                position: 'left',
                grid: gridStyle,
                ticks: {
                    callback: (v) => v >= 1000000 ? (v / 1000000).toFixed(0) + @json(app()->getLocale() === 'en' ? 'M' : 'tr') : (v >= 1000 ? (v / 1000).toFixed(0) + 'k' : v)
                }
            },
            y1: {
                beginAtZero: true,
                position: 'right',
                grid: { drawOnChartArea: false },
                ticks: { stepSize: 1 }
            }
        }
    }
});

new Chart(document.getElementById('categoryShareChart'), {
    type: 'doughnut',
    data: {
        labels: catLabels,
        datasets: [{
            data: catValues,
            backgroundColor: ['#2563eb', '#10b981', '#f59e0b', '#8b5cf6', '#0ea5e9'],
            borderColor: '#ffffff',
            borderWidth: 3,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '66%',
        plugins: {
            legend: { position: 'bottom', labels: { usePointStyle: true, padding: 14, boxWidth: 9 } },
            tooltip: {
                ...cleanTooltip,
                callbacks: {
                    label: (ctx) => ` ${ctx.label}: ${vndFormatter.format(ctx.parsed)}₫`
                }
            }
        }
    }
});

new Chart(document.getElementById('topProductsChart'), {
    type: 'bar',
    data: {
        labels: topLabels,
        datasets: [{
            label: @json(app()->getLocale() === 'en' ? 'Sold' : 'Đã bán'),
            data: topValues,
            backgroundColor: '#0ea5e9',
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: cleanTooltip
        },
        scales: {
            x: { beginAtZero: true, grid: gridStyle },
            y: { grid: { display: false } }
        }
    }
});

new Chart(document.getElementById('orderStatusChart'), {
    type: 'bar',
    data: {
        labels: statusLabels,
        datasets: [{
            label: @json(app()->getLocale() === 'en' ? 'Orders' : 'Số đơn'),
            data: statusValues,
            backgroundColor: ['#f59e0b', '#0ea5e9', '#4f46e5', '#64748b', '#10b981', '#e11d48'],
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: cleanTooltip },
        scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true, grid: gridStyle, ticks: { stepSize: 1 } }
        }
    }
});

new Chart(document.getElementById('ratingDistChart'), {
    type: 'bar',
    data: {
        labels: ratingLabels,
        datasets: [{
            label: @json(app()->getLocale() === 'en' ? 'Reviews' : 'Lượt đánh giá'),
            data: ratingValues,
            backgroundColor: '#f59e0b',
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: cleanTooltip },
        scales: {
            x: { beginAtZero: true, grid: gridStyle, ticks: { stepSize: 1 } },
            y: { grid: { display: false } }
        }
    }
});
</script>
@endpush
