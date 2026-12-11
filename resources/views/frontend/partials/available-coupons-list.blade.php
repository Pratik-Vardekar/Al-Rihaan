@forelse(($availableCoupons ?? collect()) as $offer)
    @php
        $offerCoupon = $offer['coupon'];
        $isApplied = !empty($couponCode) && strtoupper($couponCode) === strtoupper($offerCoupon->code);
        $cardStateClass = $isApplied ? 'is-applied' : ($offer['can_apply'] ? '' : 'is-disabled');
    @endphp

    <div class="coupon-offer-card border rounded-3 p-3 mb-3 bg-white {{ $cardStateClass }}">
        <div class="coupon-offer-row-top d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
            <div class="coupon-offer-head d-flex flex-wrap align-items-center gap-2">
                <strong class="coupon-code-text fs-5 text-dark">{{ $offerCoupon->code }}</strong>
                @if ($offerCoupon->type === 'percent')
                    <span class="badge bg-warning text-dark coupon-discount-badge text-bg-orange">
                        {{ rtrim(rtrim(number_format($offerCoupon->value, 2), '0'), '.') }}% OFF
                    </span>
                @else
                    <span class="badge bg-warning text-dark coupon-discount-badge text-bg-orange">
                        ₹{{ number_format($offerCoupon->value, 2) }} OFF
                    </span>
                @endif
                @if ($isApplied)
                    <span class="badge bg-success text-white coupon-applied-badge">Applied</span>
                @endif
            </div>

            <div class="coupon-offer-status text-sm-end">
                @if ($offer['can_apply'])
                    <span class="coupon-save-text txtorange fw-bold">
                        You save ₹{{ number_format($offer['discount'], 2) }}
                    </span>
                @elseif(!empty($offer['message']))
                    <span class="coupon-ineligible-text text-danger small">{{ $offer['message'] }}</span>
                @endif
            </div>
        </div>

        <div class="coupon-offer-row-mid d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
            <div class="coupon-offer-desc text-secondary small">
                {{ $offer['applicability']['label'] ?? 'Valid on selected items' }}
            </div>

            <div class="coupon-offer-btn-wrap">
                @if ($isApplied)
                    <button type="button"
                        class="btn btn-sm btn-success text-white rounded-pill coupon-apply-btn applied-red bg-success"
                        data-code="{{ $offerCoupon->code }}" disabled>✓ Applied</button>
                @elseif($offer['can_apply'])
                    <button type="button"
                        class="btn btn-sm btn-primary btn-purple text-white rounded-pill coupon-apply-btn"
                        data-code="{{ $offerCoupon->code }}">
                        Apply
                    </button>
                @else
                    <button type="button"
                        class="btn btn-sm btn-outline-secondary btn-outline-purple rounded-pill coupon-disabled-btn"
                        disabled>Not applicable</button>
                @endif
            </div>
        </div>

        <div class="coupon-offer-meta d-flex flex-wrap gap-3 small">
            <div class="coupon-meta-item">
                <span class="coupon-meta-label text-secondary">Min. order:</span>
                @if ($offer['minimum_amount'])
                    <strong>₹{{ number_format($offer['minimum_amount'], 2) }}</strong>
                    @if ($offer['meets_minimum'])
                        <span class="coupon-met-text txtgreen text-success fw-semibold">(met)</span>
                    @else
                        <span class="coupon-need-text text-danger fw-semibold">(need
                            ₹{{ number_format(max(0, $offer['minimum_amount'] - ($offer['eligible_subtotal'] ?? 0)), 2) }}
                            more)</span>
                    @endif
                @else
                    <strong>None</strong>
                @endif
            </div>
            <div class="coupon-meta-item">
                <span class="coupon-meta-label text-secondary">Eligible on selling price:</span>0987ytrfe6ugsz
                <strong>₹{{ number_format($offer['eligible_subtotal'], 2) }}</strong>
            </div>
        </div>
    </div>
@empty
    <div class="coupon-empty-state text-center py-4 text-secondary">
        {{ $emptyMessage ?? 'No coupons available for this order.' }}
    </div>
@endforelse
