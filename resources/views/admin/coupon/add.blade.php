{{-- resources/views/admin/coupon/add.blade.php --}}

@extends('layouts.admin')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet" />
@endpush


@section('content')
    <div class="container-fluid py-4">

        {{-- HEADER --}}
        <div class="page-header">

            <h2 class="page-title">
                Add Coupon
            </h2>

            <div class="page-subtitle">
                Create and manage discount coupons easily
            </div>

        </div>

        <form action="{{ route('coupon.store') }}" method="POST">

            @csrf

            <div class="row g-4">

                {{-- =========================
            COUPON DETAILS FIRST
            ========================= --}}
                <div class="col-12">

                    <div class="coupon-card">

                        <div class="coupon-card-header d-flex align-items-center justify-content-between">

                            <div>

                                <div class="section-title">
                                    Coupon Details
                                </div>

                                <small class="text-muted">
                                    Configure coupon pricing and conditions
                                </small>

                            </div>

                        </div>

                        <div class="coupon-card-body">

                            <div class="row g-4">

                                {{-- COUPON CODE --}}
                                <div class="col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <span>Coupon Code</span>
                                            <small>Unique coupon name</small>
                                        </label>
                                        <input type="text" name="code" class="form-control"
                                            placeholder="Enter coupon code" value="{{ old('code') }}" required>
                                    </div>
                                </div>

                                {{-- COUPON TYPE --}}
                                <div class="col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <span>Coupon Type</span>
                                            <small>Discount format</small>
                                        </label>
                                        <select name="type" id="couponTypeSelect" class="form-select">
                                            <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>
                                                Fixed Amount
                                            </option>
                                            <option value="percent" {{ old('type') === 'percent' ? 'selected' : '' }}>
                                                Percentage
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                @php $isPercent = old('type') === 'percent'; @endphp
                                {{-- VALUE --}}
                                <div class="col-lg-6 col-md-6 col-12" id="couponValueCol">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <span>Coupon Value</span>
                                            <small
                                                id="couponValueHelp">{{ $isPercent ? 'Discount percentage (%)' : 'Discount value (₹)' }}</small>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text" id="couponValueUnit">{{ $isPercent ? '%' : '₹' }}</span>
                                            <input type="number" name="value" id="couponValueInput" step="any" min="0"
                                                @if ($isPercent) max="100" @endif
                                                class="form-control" placeholder="{{ $isPercent ? 'e.g. 10' : '0' }}" value="{{ old('value') }}" required>
                                        </div>
                                    </div>
                                </div>

                                {{-- MIN AMOUNT --}}
                                <div class="col-lg-6 col-md-6 col-12" id="minAmountCol">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <span>Minimum Amount</span>
                                            <small>Optional (e.g. 2000 for ₹2000+)</small>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text">₹</span>
                                            <input type="number" name="minimum_amount" step="any" min="0" class="form-control"
                                                placeholder="0" value="{{ old('minimum_amount') }}">
                                        </div>
                                    </div>
                                </div>

                                {{-- START DATE --}}
                                <div class="col-lg-4 col-md-4 col-12">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <span>Start Date</span>
                                            <small>Coupon start date</small>
                                        </label>
                                        <input type="date" name="start_date" class="form-control"
                                            value="{{ old('start_date') }}" required>
                                    </div>
                                </div>

                                {{-- END DATE --}}
                                <div class="col-lg-4 col-md-4 col-12">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <span>End Date</span>
                                            <small>Coupon expiry date</small>
                                        </label>
                                        <input type="date" name="end_date" class="form-control"
                                            value="{{ old('end_date') }}" required>
                                    </div>
                                </div>

                                {{-- STATUS --}}
                                <div class="col-lg-4 col-md-4 col-12">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <span>Status</span>
                                            <small>Coupon status</small>
                                        </label>
                                        <select name="status" class="form-select" required>
                                            <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                                                Active
                                            </option>
                                            <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>
                                                Inactive
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                {{-- SHOW IN TOP HEADER --}}
                                <div class="col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label class="form-label d-flex justify-content-between align-items-center">
                                            <span>Show in Top Header</span>
                                            <small>Feature in website top bar (Max 2)</small>
                                        </label>
                                        <div class="form-check form-switch pt-2">
                                            <input class="form-check-input" type="checkbox" name="show_in_header"
                                                id="show_in_header" value="1"
                                                {{ old('show_in_header') ? 'checked' : '' }} role="switch">
                                            <label class="form-check-label ms-2 small fw-semibold text-secondary"
                                                for="show_in_header">
                                                Show in Top Header
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                {{-- USAGE LIMIT PER USER --}}
                                <div class="col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <span>Usage Limit Per User</span>
                                            <small>Default: 1 (1 user 1 coupon 1 time)</small>
                                        </label>
                                        <input type="number" name="usage_limit" class="form-control" placeholder="1"
                                            value="{{ old('usage_limit', 1) }}">
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- INCLUDE CATEGORY --}}
                <div class="col-xl-6 col-lg-6 col-12">

                    <div class="coupon-card">

                        <div class="coupon-card-header">

                            <div class="section-title include-title">
                                Include Categories
                            </div>

                        </div>

                        <div class="coupon-card-body">

                            <label class="form-label">
                                <span>Categories</span>

                                <small>
                                    Allowed categories
                                </small>
                            </label>

                            <select id="categories" name="categories[]" multiple>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>

                {{-- EXCLUDE CATEGORY --}}
                <div class="col-xl-6 col-lg-6 col-12">

                    <div class="coupon-card">

                        <div class="coupon-card-header">

                            <div class="section-title exclude-title">
                                Exclude Categories
                            </div>

                        </div>

                        <div class="coupon-card-body">

                            <label class="form-label">
                                <span>Excluded Categories</span>

                                <small>
                                    Restricted categories
                                </small>
                            </label>

                            <select id="excluded_categories" name="excluded_categories[]" multiple>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>

                {{-- INCLUDE PRODUCTS --}}
                <div class="col-xl-6 col-lg-6 col-12">

                    <div class="coupon-card">

                        <div class="coupon-card-header">

                            <div class="section-title include-title">
                                Include Products
                            </div>

                        </div>

                        <div class="coupon-card-body">

                            <label class="form-label">
                                <span>Products</span>

                                <small>
                                    Allowed products
                                </small>
                            </label>

                            <select id="products" name="products[]" multiple>

                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>

                {{-- EXCLUDE PRODUCTS --}}
                <div class="col-xl-6 col-lg-6 col-12">

                    <div class="coupon-card">

                        <div class="coupon-card-header">

                            <div class="section-title exclude-title">
                                Exclude Products
                            </div>

                        </div>

                        <div class="coupon-card-body">

                            <label class="form-label">
                                <span>Excluded Products</span>

                                <small>
                                    Restricted products
                                </small>
                            </label>

                            <select id="excluded_products" name="excluded_products[]" multiple>

                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>

                {{-- BUTTONS --}}
                <div class="col-12 d-flex flex-wrap gap-3">

                    <button type="submit" class="btn btn-save">

                        Save Coupon

                    </button>

                    <a href="{{ route('coupon.index') }}" class="btn btn-light btn-cancel">

                        Cancel

                    </a>

                </div>

            </div>

        </form>

    </div>
@endsection


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const settings = {
                plugins: ['remove_button'],
                create: false,
                maxItems: null,
                hidePlaceholder: true,
                dropdownParent: 'body'
            };

            // INIT SELECTS

            const includeCategories = new TomSelect('#categories', settings);

            const excludeCategories = new TomSelect('#excluded_categories', settings);

            const includeProducts = new TomSelect('#products', settings);

            const excludeProducts = new TomSelect('#excluded_products', settings);

            // CATEGORY SYNC

            function syncCategoryDropdowns() {

                const included = includeCategories.getValue();
                const excluded = excludeCategories.getValue();

                includeCategories.clearOptions();
                excludeCategories.clearOptions();

                @foreach ($categories as $category)

                    if (!excluded.includes('{{ $category->id }}')) {

                        includeCategories.addOption({
                            value: '{{ $category->id }}',
                            text: '{{ $category->name }}'
                        });

                    }

                    if (!included.includes('{{ $category->id }}')) {

                        excludeCategories.addOption({
                            value: '{{ $category->id }}',
                            text: '{{ $category->name }}'
                        });

                    }
                @endforeach

                includeCategories.refreshOptions(false);
                excludeCategories.refreshOptions(false);

            }

            // PRODUCT SYNC

            function syncProductDropdowns() {

                const included = includeProducts.getValue();
                const excluded = excludeProducts.getValue();

                includeProducts.clearOptions();
                excludeProducts.clearOptions();

                @foreach ($products as $product)

                    if (!excluded.includes('{{ $product->id }}')) {

                        includeProducts.addOption({
                            value: '{{ $product->id }}',
                            text: '{{ $product->name }}'
                        });

                    }

                    if (!included.includes('{{ $product->id }}')) {

                        excludeProducts.addOption({
                            value: '{{ $product->id }}',
                            text: '{{ $product->name }}'
                        });

                    }
                @endforeach

                includeProducts.refreshOptions(false);
                excludeProducts.refreshOptions(false);

            }

            // EVENTS

            includeCategories.on('change', syncCategoryDropdowns);

            excludeCategories.on('change', syncCategoryDropdowns);

            includeProducts.on('change', syncProductDropdowns);

            excludeProducts.on('change', syncProductDropdowns);

            // INITIAL LOAD

            syncCategoryDropdowns();
            syncProductDropdowns();

            // SYNC COUPON TYPE & VALUE UNIT (% vs ₹)
            const couponTypeSelect = document.getElementById('couponTypeSelect');
            const couponValueHelp = document.getElementById('couponValueHelp');
            const couponValueUnit = document.getElementById('couponValueUnit');
            const couponValueInput = document.getElementById('couponValueInput');

            function syncCouponType() {
                if (!couponTypeSelect) return;
                const isPercent = couponTypeSelect.value === 'percent';

                if (couponValueHelp) {
                    couponValueHelp.textContent = isPercent ? 'Discount percentage (%)' : 'Discount value (₹)';
                }
                if (couponValueUnit) {
                    couponValueUnit.textContent = isPercent ? '%' : '₹';
                }
                if (couponValueInput) {
                    if (isPercent) {
                        couponValueInput.setAttribute('max', '100');
                        couponValueInput.setAttribute('placeholder', 'e.g. 10');
                    } else {
                        couponValueInput.removeAttribute('max');
                        couponValueInput.setAttribute('placeholder', '0');
                    }
                }
            }

            if (couponTypeSelect) {
                couponTypeSelect.addEventListener('change', syncCouponType);
                syncCouponType();
            }

        });
    </script>
@endpush
