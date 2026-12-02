{{--
    KHỐI ĐÁNH GIÁ & BÌNH LUẬN SẢN PHẨM (Phụ trách: Nguyễn Minh Tự - 20232059)
    Cách nhúng vào trang chi tiết sản phẩm:
        @includeIf('reviews._section', ['product' => $product])
--}}
@php
    $rs = app(\App\Services\ReviewService::class)->sectionData($product, request());
    $baseUrl = url()->current();
    $mine = $rs['myReview'];
    $currentStar = request()->filled('star') ? (int) request('star') : null;
    $verifiedOnly = request()->boolean('verified_only');
    $hasFilter = $currentStar !== null || $verifiedOnly;
    $verifiedTotal = $product->approvedReviews()->where('is_verified_purchase', true)->count();
    $ratingLabels = [
        5 => 'Xuất sắc',
        4 => 'Rất tốt',
        3 => 'Khá ổn',
        2 => 'Trung bình',
        1 => 'Chưa hài lòng',
    ];
    $selectedRating = (int) old('rating', $mine->rating ?? 5);
@endphp

@once
@push('styles')
<style>
    #reviews-section {
        scroll-margin-top: 88px;
    }
    .ts-review-shell {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    }
    .ts-tabular {
        font-variant-numeric: tabular-nums;
    }
    .ts-rating-hero {
        background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
        border: 1px solid #e2e8f0;
        border-radius: 14px;
    }
    .ts-breakdown-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 4px 8px;
        border-radius: 8px;
        text-decoration: none;
        color: inherit;
        transition: background-color 0.15s ease;
    }
    .ts-breakdown-row:hover,
    .ts-breakdown-row.is-active {
        background: rgba(37, 99, 235, 0.08);
    }
    .ts-filter-pill {
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 0.82rem;
        font-weight: 500;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #334155;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }
    .ts-filter-pill:hover {
        border-color: #93c5fd;
        color: #1d4ed8;
        background: #eff6ff;
    }
    .ts-filter-pill.is-active {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }
    .ts-filter-pill.is-verified.is-active {
        background: #059669;
        border-color: #059669;
        color: #ffffff;
    }
    .ts-review-form-box {
        border: 1px solid #dbeafe;
        border-radius: 14px;
        background: #f8fafc;
    }
    .ts-star-picker {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .ts-star-btn {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #cbd5e1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        cursor: pointer;
        transition: transform 0.12s ease, border-color 0.15s ease, color 0.15s ease, background-color 0.15s ease;
    }
    .ts-star-btn:hover {
        transform: translateY(-1px);
        border-color: #fbbf24;
    }
    .ts-star-btn.is-lit {
        color: #f59e0b;
        background: #fffbeb;
        border-color: #fcd34d;
    }
    .ts-review-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        background: #ffffff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .ts-review-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
    }
    .ts-avatar {
        width: 42px;
        height: 42px;
        border-radius: 999px;
        background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        letter-spacing: 0.02em;
    }
    .ts-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 999px;
    }
    .ts-status-pill.verified {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }
    .ts-pro-chip {
        background: #ecfdf5;
        border: 1px solid #d1fae5;
        color: #065f46;
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 0.84rem;
    }
    .ts-con-chip {
        background: #fff1f2;
        border: 1px solid #ffe4e6;
        color: #9f1239;
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 0.84rem;
    }
    .ts-admin-reply {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-left: 4px solid #2563eb;
        border-radius: 12px;
        padding: 12px 16px;
    }
</style>
@endpush
@endonce

<div id="reviews-section" class="ts-review-shell p-4 mb-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="bi bi-star-fill text-warning me-2"></i>Đánh giá & Nhận xét
            </h4>
            <p class="small text-muted mb-0">Phản hồi thực tế từ khách hàng sử dụng {{ $product->name }}</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="ts-status-pill verified ts-tabular">
                <i class="bi bi-patch-check-fill"></i>
                {{ $verifiedTotal }} đánh giá đã mua hàng
            </span>
        </div>
    </div>

    {{-- Tổng quan điểm & Phân bố 5★ -> 1★ (clickable để lọc nhanh) --}}
    <div class="ts-rating-hero p-3 p-md-4 mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-4 text-center border-md-end">
                <div class="display-4 fw-bold text-dark ts-tabular lh-1">
                    {{ number_format((float) $rs['avgRating'], 1) }}<span class="fs-4 text-muted fw-normal">/5</span>
                </div>
                <div class="text-warning fs-5 my-2">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi {{ $i <= round($rs['avgRating']) ? 'bi-star-fill' : 'bi-star' }}"></i>
                    @endfor
                </div>
                <div class="small text-muted fw-medium ts-tabular">
                    Dựa trên <strong>{{ $rs['totalReviews'] }}</strong> lượt đánh giá hợp lệ
                </div>
            </div>

            <div class="col-md-8">
                <div class="d-flex flex-column gap-1">
                    @foreach($rs['ratingBreakdown'] as $star => $info)
                        @php
                            $rowParams = array_filter([
                                'star' => $currentStar === $star ? null : $star,
                                'verified_only' => $verifiedOnly ? 1 : null,
                            ]);
                            $rowUrl = $rowParams ? $baseUrl . '?' . http_build_query($rowParams) . '#reviews-section' : $baseUrl . '#reviews-section';
                        @endphp
                        <a href="{{ $rowUrl }}" class="ts-breakdown-row {{ $currentStar === $star ? 'is-active' : '' }}" title="Lọc đánh giá {{ $star }} sao">
                            <span class="small fw-semibold ts-tabular text-nowrap" style="width: 48px;">
                                {{ $star }} <i class="bi bi-star-fill text-warning"></i>
                            </span>
                            <div class="progress flex-grow-1 bg-white border" style="height: 10px; border-radius: 999px;">
                                <div class="progress-bar bg-warning" style="width: {{ $info['percent'] }}%; border-radius: 999px;"></div>
                            </div>
                            <span class="small text-muted ts-tabular text-end text-nowrap" style="width: 78px;">
                                {{ $info['count'] }} ({{ $info['percent'] }}%)
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Thanh lọc Pill Tabs (giữ kết hợp cả star + verified_only) --}}
    <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
        <a href="{{ $baseUrl }}#reviews-section" class="ts-filter-pill {{ !$hasFilter ? 'is-active' : '' }}">
            Tất cả <span class="ts-tabular opacity-75">({{ $rs['totalReviews'] }})</span>
        </a>
        @for($s = 5; $s >= 1; $s--)
            @php
                $starParams = array_filter([
                    'star' => $currentStar === $s ? null : $s,
                    'verified_only' => $verifiedOnly ? 1 : null,
                ]);
                $starUrl = $starParams ? $baseUrl . '?' . http_build_query($starParams) . '#reviews-section' : $baseUrl . '#reviews-section';
            @endphp
            <a href="{{ $starUrl }}" class="ts-filter-pill ts-tabular {{ $currentStar === $s ? 'is-active' : '' }}">
                <i class="bi bi-star-fill text-warning"></i> {{ $s }} Sao ({{ $rs['ratingBreakdown'][$s]['count'] }})
            </a>
        @endfor

        @php
            $verParams = array_filter([
                'star' => $currentStar,
                'verified_only' => $verifiedOnly ? null : 1,
            ]);
            $verUrl = $verParams ? $baseUrl . '?' . http_build_query($verParams) . '#reviews-section' : $baseUrl . '#reviews-section';
        @endphp
        <a href="{{ $verUrl }}" class="ts-filter-pill is-verified {{ $verifiedOnly ? 'is-active' : '' }}">
            <i class="bi bi-patch-check-fill"></i> Chỉ khách đã mua hàng
        </a>

        @if($hasFilter)
            <a href="{{ $baseUrl }}#reviews-section" class="btn btn-link btn-sm text-decoration-none text-danger ms-auto">
                <i class="bi bi-x-circle me-1"></i>Xóa bộ lọc
            </a>
        @endif
    </div>

    {{-- Form viết / chỉnh sửa đánh giá --}}
    @auth
        <div class="ts-review-form-box p-3 p-md-4 mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>{{ $mine ? 'Chỉnh sửa đánh giá của bạn' : 'Chia sẻ đánh giá của bạn' }}
                </h6>
                @if($rs['hasPurchased'])
                    <span class="ts-status-pill verified">
                        <i class="bi bi-patch-check-fill"></i> Bạn đã mua sản phẩm — tự động gắn huy hiệu "Đã mua hàng"
                    </span>
                @else
                    <span class="badge bg-light text-secondary border rounded-pill fw-normal">
                        Mỗi tài khoản lưu tối đa 1 đánh giá cho mỗi sản phẩm
                    </span>
                @endif
            </div>

            <form action="{{ route('reviews.store', $product) }}" method="POST" class="ts-review-form">
                @csrf
                <input type="hidden" name="rating" id="tsRatingValue" value="{{ $selectedRating }}">

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark d-block mb-2">Chấm điểm của bạn *</label>
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        <div class="ts-star-picker" role="radiogroup" aria-label="Chọn số sao">
                            @for($s = 1; $s <= 5; $s++)
                                <button type="button"
                                        class="ts-star-btn {{ $s <= $selectedRating ? 'is-lit' : '' }}"
                                        data-star="{{ $s }}"
                                        data-label="{{ $ratingLabels[$s] }}"
                                        aria-label="{{ $s }} sao - {{ $ratingLabels[$s] }}">
                                    <i class="bi bi-star-fill"></i>
                                </button>
                            @endfor
                        </div>
                        <span id="tsRatingText" class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2 rounded-pill fw-semibold">
                            {{ $selectedRating }} Sao — {{ $ratingLabels[$selectedRating] ?? 'Xuất sắc' }}
                        </span>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Tiêu đề ngắn gọn</label>
                        <input type="text" name="title" maxlength="180" value="{{ old('title', $mine->title ?? '') }}"
                               class="form-control bg-white" placeholder="VD: Hiệu năng mạnh, màn hình OLED rất sắc nét">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-success">
                            <i class="bi bi-plus-circle me-1"></i>Ưu điểm
                        </label>
                        <input type="text" name="pros" maxlength="255" value="{{ old('pros', $mine->pros ?? '') }}"
                               class="form-control bg-white" placeholder="VD: Pin trâu, sạc nhanh, build chắc chắn">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-danger">
                            <i class="bi bi-dash-circle me-1"></i>Nhược điểm
                        </label>
                        <input type="text" name="cons" maxlength="255" value="{{ old('cons', $mine->cons ?? '') }}"
                               class="form-control bg-white" placeholder="VD: Hơi nặng khi mang theo hàng ngày">
                    </div>
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-semibold mb-0">Nội dung nhận xét chi tiết *</label>
                            <small class="text-muted ts-tabular" id="tsCommentCounter">{{ mb_strlen((string) old('comment', $mine->comment ?? '')) }}/2000</small>
                        </div>
                        <textarea name="comment" id="tsCommentInput" rows="3" minlength="5" maxlength="2000"
                                  class="form-control bg-white" required
                                  placeholder="Chia sẻ trải nghiệm thực tế của bạn (tối thiểu 5 ký tự)...">{{ old('comment', $mine->comment ?? '') }}</textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4 fw-semibold rounded-3">
                            <i class="bi bi-send-fill me-1"></i>{{ $mine ? 'Cập nhật đánh giá' : 'Gửi đánh giá' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @else
        <div class="alert alert-light border rounded-4 d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
            <span class="small text-secondary">
                <i class="bi bi-person-lock text-primary me-2"></i>Bạn cần đăng nhập để gửi nhận xét cho sản phẩm này.
            </span>
            <a href="{{ ts_route(['login', 'home']) }}" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">
                Đăng nhập ngay
            </a>
        </div>
    @endauth

    {{-- Danh sách đánh giá --}}
    <div class="d-flex flex-column gap-3">
        @forelse($rs['reviews'] as $rv)
            @php
                $authorName = $rv->user?->name ?? 'Khách hàng';
                $initial = mb_strtoupper(mb_substr(trim($authorName), 0, 1));
            @endphp
            <div class="ts-review-card">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                    <div class="d-flex align-items-center gap-3">
                        <span class="ts-avatar">{{ $initial }}</span>
                        <div>
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <strong class="text-dark">{{ $authorName }}</strong>
                                @if($rv->is_verified_purchase)
                                    <span class="ts-status-pill verified">
                                        <i class="bi bi-patch-check-fill"></i> Đã mua hàng tại TechStore
                                    </span>
                                @endif
                            </div>
                            <div class="d-flex align-items-center gap-2 small mt-1">
                                <span class="text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi {{ $i <= $rv->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    @endfor
                                </span>
                                <span class="text-muted ts-tabular">{{ $rv->updated_at?->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                    </div>

                    @if(auth()->check() && ((int) auth()->id() === (int) $rv->user_id || auth()->user()->isStaffOrAdmin()))
                        <form action="{{ route('reviews.destroy', $rv) }}" method="POST" onsubmit="return confirm('Xóa đánh giá này?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm rounded-3" title="Xóa đánh giá">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    @endif
                </div>

                @if($rv->title)
                    <div class="fw-bold text-dark mt-2">{{ $rv->title }}</div>
                @endif

                @if($rv->pros || $rv->cons)
                    <div class="row g-2 mt-2">
                        @if($rv->pros)
                            <div class="col-md-6">
                                <div class="ts-pro-chip">
                                    <i class="bi bi-plus-circle-fill me-1"></i><strong>Ưu điểm:</strong> {{ $rv->pros }}
                                </div>
                            </div>
                        @endif
                        @if($rv->cons)
                            <div class="col-md-6">
                                <div class="ts-con-chip">
                                    <i class="bi bi-dash-circle-fill me-1"></i><strong>Nhược điểm:</strong> {{ $rv->cons }}
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <p class="text-secondary mt-3 mb-0" style="line-height: 1.65;">{{ $rv->comment }}</p>

                @if($rv->admin_reply)
                    <div class="ts-admin-reply ms-md-4 mt-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-1">
                            <span class="small fw-bold text-primary">
                                <i class="bi bi-shield-check me-1"></i>Phản hồi chính thức từ TechStore
                                @if($rv->replier)
                                    <span class="fw-normal text-muted">({{ $rv->replier->name }})</span>
                                @endif
                            </span>
                            <small class="text-muted ts-tabular">{{ $rv->replied_at?->format('d/m/Y H:i') }}</small>
                        </div>
                        <div class="small text-dark mb-0" style="line-height: 1.55;">{{ $rv->admin_reply }}</div>
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center py-5 border rounded-4 bg-light">
                <i class="bi bi-chat-square-text fs-1 text-muted d-block mb-2"></i>
                <div class="fw-semibold text-dark">Chưa có đánh giá nào khớp bộ lọc</div>
                <p class="small text-muted mb-3">Hãy là người đầu tiên chia sẻ trải nghiệm thực tế về sản phẩm này.</p>
                @if($hasFilter)
                    <a href="{{ $baseUrl }}#reviews-section" class="btn btn-sm btn-outline-primary rounded-pill px-3">Xem tất cả đánh giá</a>
                @endif
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $rs['reviews']->fragment('reviews-section')->links('pagination::bootstrap-5') }}</div>
</div>

@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ratingInput = document.getElementById('tsRatingValue');
    const ratingText = document.getElementById('tsRatingText');
    const starBtns = document.querySelectorAll('.ts-star-btn');

    function paintStars(value) {
        starBtns.forEach(btn => {
            const s = Number(btn.dataset.star);
            btn.classList.toggle('is-lit', s <= value);
        });
    }

    if (ratingInput && starBtns.length) {
        starBtns.forEach(btn => {
            btn.addEventListener('mouseenter', () => paintStars(Number(btn.dataset.star)));
            btn.addEventListener('click', () => {
                const val = Number(btn.dataset.star);
                ratingInput.value = val;
                paintStars(val);
                if (ratingText) {
                    ratingText.textContent = val + ' Sao — ' + (btn.dataset.label || '');
                }
            });
        });

        const picker = document.querySelector('.ts-star-picker');
        if (picker) {
            picker.addEventListener('mouseleave', () => paintStars(Number(ratingInput.value || 5)));
        }
    }

    const commentInput = document.getElementById('tsCommentInput');
    const commentCounter = document.getElementById('tsCommentCounter');
    if (commentInput && commentCounter) {
        const updateCounter = () => {
            commentCounter.textContent = commentInput.value.length + '/2000';
        };
        commentInput.addEventListener('input', updateCounter);
        updateCounter();
    }
});
</script>
@endpush
@endonce
