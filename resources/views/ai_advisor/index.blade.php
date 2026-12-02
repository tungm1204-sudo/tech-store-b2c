@extends('layouts.app')

@section('title', 'Trợ lý AI Tư vấn Thiết bị Công nghệ - TechStore B2C')

@push('styles')
<style>
    .ts-tabular { font-variant-numeric: tabular-nums; }
    .ts-ai-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #4f46e5 100%);
        border-radius: 20px;
        color: #ffffff;
    }
    .ts-preset-pill {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #f8fafc;
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 0.82rem;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }
    .ts-preset-pill:hover {
        background: #ffffff;
        color: #0f172a;
    }
    .ts-ai-form-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.05);
    }
    .ts-ai-result-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        overflow: hidden;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }
    .ts-ai-result-card:hover {
        transform: translateY(-4px);
        border-color: #93c5fd;
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
    }
    .ts-ai-img-stage {
        height: 195px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        position: relative;
        border-bottom: 1px solid #f1f5f9;
    }
    .ts-reason-box {
        background: #f0fdf4;
        border: 1px solid #dcfce7;
        border-radius: 12px;
        padding: 10px 12px;
    }
</style>
@endpush

@section('content')
@php
    $currentBudget = (int) request('budget', 35000000);
    $sliderBudget = min(60000000, max(5000000, $currentBudget));
@endphp

{{-- Hero Banner + Quick Presets --}}
<div class="ts-ai-hero p-4 p-md-5 mb-4 shadow-sm">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge bg-warning text-dark rounded-pill px-3 py-1 mb-2 fw-semibold">
                <i class="bi bi-stars me-1"></i>AI TECH GADGET ADVISOR
            </span>
            <h1 class="h2 fw-bold mb-2">Chấm Điểm Phù Hợp Cấu Hình Theo Nhu Cầu</h1>
            <p class="mb-3 text-white-50" style="max-width: 650px;">
                Thuật toán trọng số phân tích đồng thời nhu cầu sử dụng, mức ngân sách tối ưu (kèm biên độ +10% gợi ý nâng cấp), điểm đánh giá cộng đồng và ưu đãi đang có.
            </p>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="small text-white-50 me-1">Gợi ý nhanh:</span>
                <a href="{{ ts_route('ai_advisor.index', ['category' => 'laptop', 'budget' => 20000000, 'usage_type' => 'van-phong']) }}" class="ts-preset-pill">
                    <i class="bi bi-mortarboard"></i> Sinh viên IT (≤ 20tr)
                </a>
                <a href="{{ ts_route('ai_advisor.index', ['category' => 'laptop', 'budget' => 40000000, 'usage_type' => 'gaming']) }}" class="ts-preset-pill">
                    <i class="bi bi-controller"></i> Laptop Gaming (≤ 40tr)
                </a>
                <a href="{{ ts_route('ai_advisor.index', ['category' => 'all', 'budget' => 50000000, 'usage_type' => 'do-hoa']) }}" class="ts-preset-pill">
                    <i class="bi bi-palette"></i> Đồ họa / Dev (≤ 50tr)
                </a>
                <a href="{{ ts_route('ai_advisor.index', ['category' => 'dien-thoai', 'budget' => 35000000, 'usage_type' => 'all']) }}" class="ts-preset-pill">
                    <i class="bi bi-phone"></i> Flagship 5G (≤ 35tr)
                </a>
            </div>
        </div>
        <div class="col-lg-4 d-none d-lg-block text-end">
            <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-4 p-3 d-inline-block text-start">
                <div class="small text-info fw-semibold mb-1"><i class="bi bi-cpu me-1"></i>Thang chấm điểm 100%</div>
                <div class="small text-white-50">• Khớp nhu cầu phần cứng: <strong class="text-white">+25đ</strong></div>
                <div class="small text-white-50">• Tối ưu hiệu năng / giá: <strong class="text-white">+15đ</strong></div>
                <div class="small text-white-50">• Hãng, Ưu đãi &amp; Rating ≥4.5★: <strong class="text-white">+15đ</strong></div>
            </div>
        </div>
    </div>
</div>

{{-- Form tư vấn tương tác --}}
<div class="ts-ai-form-card p-4 mb-4">
    <form action="{{ ts_route('ai_advisor.index') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-6 col-lg-3">
            <label class="form-label small fw-semibold"><i class="bi bi-grid text-primary me-1"></i>Danh mục mong muốn</label>
            <select name="category" class="form-select rounded-3">
                <option value="all">-- Tất cả danh mục --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label small fw-semibold mb-0"><i class="bi bi-cash-coin text-success me-1"></i>Ngân sách tối đa</label>
                <span id="budgetReadout" class="small fw-bold text-primary ts-tabular">{{ number_format($currentBudget, 0, ',', '.') }}₫</span>
            </div>
            <input type="range" id="budgetSlider" min="5000000" max="60000000" step="500000" value="{{ $sliderBudget }}" class="form-range mb-1">
            <input type="number" name="budget" id="budgetInput" value="{{ $currentBudget }}" step="500000" min="1000000"
                   class="form-control form-control-sm rounded-3 ts-tabular">
        </div>

        <div class="col-md-6 col-lg-3">
            <label class="form-label small fw-semibold"><i class="bi bi-lightning-charge text-warning me-1"></i>Nhu cầu chính</label>
            <select name="usage_type" class="form-select rounded-3">
                <option value="all" @selected(request('usage_type') === 'all')>Đa nhiệm tổng hợp</option>
                <option value="gaming" @selected(request('usage_type') === 'gaming')>Gaming &amp; Esports</option>
                <option value="do-hoa" @selected(request('usage_type') === 'do-hoa')>Đồ họa / Dựng phim / Lập trình</option>
                <option value="van-phong" @selected(request('usage_type') === 'van-phong')>Văn phòng &amp; Học tập</option>
            </select>
        </div>

        <div class="col-md-6 col-lg-3">
            <label class="form-label small fw-semibold"><i class="bi bi-award text-info me-1"></i>Thương hiệu ưu tiên</label>
            <select name="brand" class="form-select rounded-3">
                <option value="">-- Không giới hạn --</option>
                @foreach($brands as $br)
                    <option value="{{ $br->slug }}" @selected(request('brand') === $br->slug)>{{ $br->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12 d-flex justify-content-end pt-2">
            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold rounded-3">
                <i class="bi bi-magic me-2"></i>Phân tích &amp; Gợi ý Ngay
            </button>
        </div>
    </form>
</div>

{{-- Kết quả hoặc Hướng dẫn ban đầu --}}
@if($recommendations !== null)
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h5 class="fw-bold text-dark mb-0 ts-tabular">
            <i class="bi bi-stars text-warning me-2"></i>Kết quả AI Gợi ý: <span class="text-primary">{{ $recommendations->count() }}</span> thiết bị phù hợp nhất
        </h5>
        <span class="small text-muted ts-tabular">Ngân sách xét duyệt (kèm biên độ +10%): tối đa {{ number_format($currentBudget * 1.1, 0, ',', '.') }}₫</span>
    </div>

    <div class="row g-4">
        @forelse($recommendations as $idx => $item)
            @php
                $score = (int) $item->ai_match_score;
                $scoreTone = $score >= 85 ? 'success' : ($score >= 70 ? 'primary' : 'warning');
                $thumbUrl = $item->thumbnail ? asset(ltrim($item->thumbnail, '/')) : null;
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="ts-ai-result-card h-100 d-flex flex-column">
                    <div class="ts-ai-img-stage">
                        <span class="position-absolute top-0 start-0 m-2 badge {{ $idx === 0 ? 'bg-dark' : 'bg-secondary' }} rounded-pill">
                            {{ $idx === 0 ? '#1 Gợi ý tối ưu' : '#' . ($idx + 1) }}
                        </span>
                        <span class="position-absolute top-0 end-0 m-2 badge bg-{{ $scoreTone }} {{ $scoreTone === 'warning' ? 'text-dark' : '' }} rounded-pill ts-tabular px-3 py-1 fw-bold">
                            Khớp {{ $score }}%
                        </span>
                        @if($thumbUrl)
                            <img src="{{ $thumbUrl }}" alt="{{ $item->name }}" class="img-fluid" style="max-height: 155px; object-fit: contain;">
                        @else
                            <i class="bi bi-laptop display-3 text-secondary"></i>
                        @endif
                    </div>

                    <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                        <div class="small text-muted mb-1">
                            {{ $item->brand?->name ?? 'Chính hãng' }} • {{ $item->category?->name ?? '' }}
                        </div>
                        <a href="{{ ts_route(['products.show', 'reviews.index'], $item->slug) }}" class="fw-bold text-dark text-decoration-none fs-6 mb-2">
                            {{ $item->name }}
                        </a>

                        {{-- Thanh mức độ phù hợp --}}
                        <div class="mb-2">
                            <div class="progress bg-light" style="height: 6px; border-radius: 999px;">
                                <div class="progress-bar bg-{{ $scoreTone }}" style="width: {{ $score }}%; border-radius: 999px;"></div>
                            </div>
                        </div>

                        <div class="d-flex align-items-baseline flex-wrap gap-2 mb-2 ts-tabular">
                            <span class="fs-5 fw-bold text-danger">{{ number_format($item->effective_price, 0, ',', '.') }}₫</span>
                            @if($item->discount_percent > 0)
                                <small class="text-muted text-decoration-line-through">{{ number_format($item->price, 0, ',', '.') }}₫</small>
                                <span class="badge bg-danger rounded-pill">-{{ $item->discount_percent }}%</span>
                            @endif
                        </div>

                        <div class="mb-3">
                            @if($item->cpu)<span class="spec-pill">{{ Str::limit($item->cpu, 22) }}</span>@endif
                            @if($item->ram)<span class="spec-pill">{{ $item->ram }}</span>@endif
                            @if($item->rom)<span class="spec-pill">{{ $item->rom }}</span>@endif
                            @if($item->gpu)<span class="spec-pill">{{ Str::limit($item->gpu, 18) }}</span>@endif
                        </div>

                        <div class="ts-reason-box small text-success-emphasis mb-3">
                            <div class="fw-semibold text-success mb-1"><i class="bi bi-check2-all me-1"></i>Lý do AI đề xuất:</div>
                            <ul class="ps-3 mb-0">
                                @foreach($item->ai_reasons as $rs)
                                    <li>{{ $rs }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                            <small class="text-muted ts-tabular">
                                <i class="bi bi-star-fill text-warning"></i>
                                {{ ($item->approved_reviews_count ?? 0) > 0 ? number_format((float) $item->approved_reviews_avg_rating, 1) : 'Mới' }}
                                ({{ $item->approved_reviews_count ?? 0 }})
                            </small>
                            <div class="d-flex gap-2">
                                <a href="{{ ts_route('reviews.index', $item->slug) }}" class="btn btn-sm btn-outline-secondary rounded-3">
                                    Đánh giá
                                </a>
                                <a href="{{ ts_route(['products.show', 'reviews.index'], $item->slug) }}" class="btn btn-sm btn-primary rounded-3 fw-semibold">
                                    Xem chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning rounded-4 border p-4 text-center">
                    <i class="bi bi-search fs-2 d-block mb-2"></i>
                    <strong>Chưa tìm thấy thiết bị phù hợp tầm ngân sách này.</strong>
                    <div class="small mt-1">Hãy kéo tăng ngân sách thêm một chút hoặc chọn "Tất cả danh mục" để AI mở rộng gợi ý!</div>
                </div>
            </div>
        @endforelse
    </div>
@else
    <div class="row g-3">
        <div class="col-md-4">
            <div class="ts-ai-form-card p-4 h-100">
                <span class="badge bg-primary-subtle text-primary rounded-pill mb-2">Bước 1</span>
                <h6 class="fw-bold">Chọn Danh mục &amp; Ngân sách</h6>
                <p class="small text-muted mb-0">Kéo thanh trượt ngân sách mong muốn. Hệ thống tự động mở biên độ +10% để đề xuất thêm lựa chọn nâng cấp hợp lý.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="ts-ai-form-card p-4 h-100">
                <span class="badge bg-success-subtle text-success rounded-pill mb-2">Bước 2</span>
                <h6 class="fw-bold">Chấm điểm Trọng số Thông minh</h6>
                <p class="small text-muted mb-0">AI đánh giá cấu hình (Gaming / Đồ họa / Văn phòng), tỷ lệ hiệu năng trên giá thành, đánh giá Verified Purchase và khuyến mãi.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="ts-ai-form-card p-4 h-100">
                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill mb-2">Bước 3</span>
                <h6 class="fw-bold">So sánh Lý do &amp; Đặt mua</h6>
                <p class="small text-muted mb-0">Xem trực tiếp điểm phù hợp (0–100%) kèm giải thích từng tiêu chí, đọc đánh giá thật và bấm sang trang chi tiết để đặt hàng.</p>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function () {
    const slider = document.getElementById('budgetSlider');
    const input = document.getElementById('budgetInput');
    const readout = document.getElementById('budgetReadout');
    const fmt = new Intl.NumberFormat('vi-VN');

    function syncReadout(val) {
        if (readout && !Number.isNaN(Number(val))) {
            readout.textContent = fmt.format(Number(val)) + '₫';
        }
    }

    if (slider && input) {
        slider.addEventListener('input', () => {
            input.value = slider.value;
            syncReadout(slider.value);
        });
        input.addEventListener('input', () => {
            const v = Number(input.value || 0);
            if (v >= 5000000 && v <= 60000000) slider.value = v;
            syncReadout(v);
        });
    }
});
</script>
@endpush
