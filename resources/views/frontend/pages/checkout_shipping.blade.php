@extends('layouts.front')


@section('content')
    @php
        $states = [
            'Andhra Pradesh',
            'Arunachal Pradesh',
            'Assam',
            'Bihar',
            'Chhattisgarh',
            'Goa',
            'Gujarat',
            'Haryana',
            'Himachal Pradesh',
            'Jammu and Kashmir',
            'Jharkhand',
            'Karnataka',
            'Kerala',
            'Madhya Pradesh',
            'Maharashtra',
            'Manipur',
            'Meghalaya',
            'Mizoram',
            'Nagaland',
            'Odisha',
            'Punjab',
            'Rajasthan',
            'Sikkim',
            'Tamil Nadu',
            'Telangana',
            'Tripura',
            'Uttar Pradesh',
            'Uttarakhand',
            'West Bengal',
            'Andaman and Nicobar Islands',
            'Chandigarh',
            'Dadra and Nagar Haveli',
            'Daman and Diu',
            'Delhi',
            'Lakshadweep',
            'Puducherry',
            'Ladakh',
        ];
        $user = $user ?? auth()->user();
        $defaultAddress = $defaultAddress ?? ($addresses->firstWhere('is_default', true) ?? $addresses->first());
        $shippingMode = old('shipping_same_diff_address', 'same');

        // Extract clean 10-digit phone from registered user
        $userRawPhone = preg_replace('/\D+/', '', $user?->phone ?? '');
        $userPhone10 = strlen($userRawPhone) >= 10 ? substr($userRawPhone, -10) : $userRawPhone;

        // Extract clean 10-digit phone from default address if available
        $addrRawPhone = preg_replace('/\D+/', '', $defaultAddress?->phone ?? '');
        $addrPhone10 = strlen($addrRawPhone) >= 10 ? substr($addrRawPhone, -10) : $addrRawPhone;

        $hasAddresses = $addresses->isNotEmpty();

        $billingNameDefault = old('billing_name', $hasAddresses ? '' : $user?->name ?? '');
        $billingPhoneDefault = old('billing_phone', $hasAddresses ? '' : $userPhone10);
        $billingEmailDefault = old('billing_email', $hasAddresses ? '' : $user?->email ?? '');

        $shippingNameDefault = old('shipping_name', $hasAddresses ? '' : $user?->name ?? '');
        $shippingPhoneDefault = old('shipping_phone', $hasAddresses ? '' : $userPhone10);
        $shippingEmailDefault = old('shipping_email', $hasAddresses ? '' : $user?->email ?? '');

        $registeredUserJson = json_encode(
            [
                'name' => $user?->name ?? '',
                'email' => $user?->email ?? '',
                'phone' => $userPhone10 ?? '',
            ],
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT,
        );
    @endphp

    <main class="pageWrapper checkout-page">

        <section class="py-3">
            <div class="container">
                <nav class="breadcrumb mb-0">
                    <a class="breadcrumb-item" href="{{ url('/') }}">Home</a>
                    <a class="breadcrumb-item active" href="">Checkout</a>
                </nav>
            </div>
        </section>

        <section class="mb-5">
            <div class="container">

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <div class="row justify-content-between">

                    <div class="col-12">
                        <div class="mb-4 d-flex align-items-center">
                            <h1 class="sectTitle mb-0 d-inline-flex align-items-center gap-3">Checkout</h1>
                        </div>
                    </div>

                    {{-- ======== LEFT COLUMN: Forms ======== --}}
                    <div class="col-xl-7 col-lg-8 mb-5">

                        <form action="{{ route('checkout.place') }}" method="POST" class="formFormat" id="checkoutForm"
                            autocomplete="off">
                            @csrf


                            {{-- ========== BILLING ADDRESS ========== --}}
                            <div class="shippingFormWrap mb-4 pb-4">

                                <h2 class="fs-6 fw-bold mb-3 border-bottom border-dark pb-2">Billing Address</h2>

                                {{-- Saved address picker --}}
                                @if ($addresses->isNotEmpty())
                                    <div class="mb-3 filterList">
                                        @foreach ($addresses as $addr)
                                            <div class="form-check addressCheck mb-2 border rounded-3 p-3">
                                                <input class="form-check-input billing-address-toggle" type="radio"
                                                    name="billing_address_id" id="billing_addr_{{ $addr->id }}"
                                                    value="{{ $addr->id }}"
                                                    {{ old('billing_address_id', $defaultAddress?->id) == $addr->id ? 'checked' : '' }}>
                                                <label class="form-check-label w-100"
                                                    for="billing_addr_{{ $addr->id }}">
                                                    <strong>{{ $addr->name }}</strong>
                                                    <small class="d-block text-secondary">
                                                        {{ $addr->address }}{{ $addr->landmark ? ', ' . $addr->landmark : '' }},
                                                        {{ $addr->city }}, {{ $addr->state }} – {{ $addr->pincode }}
                                                    </small>
                                                    <small class="text-secondary">{{ $addr->phone }}</small>
                                                </label>
                                            </div>
                                        @endforeach
                                        <div class="form-check addressCheck mb-2 border rounded-3 p-3">
                                            <input class="form-check-input billing-address-toggle" type="radio"
                                                name="billing_address_id" id="billing_addr_new" value="new"
                                                {{ old('billing_address_id', $defaultAddress?->id) === 'new' || $addresses->isEmpty() ? 'checked' : '' }}>
                                            <label class="form-check-label" for="billing_addr_new">
                                                <strong>Enter a new address</strong>
                                            </label>
                                        </div>
                                    </div>
                                @endif

                                {{-- New billing address fields --}}
                                <div id="billingFields"
                                    class="{{ $addresses->isNotEmpty() && old('billing_address_id', $defaultAddress?->id) !== 'new' ? 'd-none' : '' }}">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <small>Full Name <span class="txtRed">*</span></small>
                                            <input type="text" class="form-control" name="billing_name"
                                                value="{{ $billingNameDefault }}" required placeholder="Enter Full Name">
                                        </div>
                                        <div class="col-md-6">
                                            <small>Email Address <span class="txtRed">*</span></small>
                                            <input type="email" class="form-control" name="billing_email"
                                                value="{{ $billingEmailDefault }}" required
                                                placeholder="Enter Email Address">
                                        </div>
                                        <div class="col-md-6">
                                            <small>Phone <span class="txtRed">*</span></small>
                                            <input type="text" class="form-control" name="billing_phone"
                                                value="{{ $billingPhoneDefault }}" required pattern="^[0-9]{10}$"
                                                maxlength="10" inputmode="numeric"
                                                title="Please enter a valid 10 digit phone number"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
                                                placeholder="Enter 10 digit phone number">
                                        </div>



                                        <div class="col-12 m-0"></div>
                                        <div class="col-md-6">
                                            <small>Address Line 1 <span class="txtRed">*</span></small>
                                            <input type="text" class="form-control" name="billing_address_line_1"
                                                value="{{ old('billing_address_line_1') }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <small>Address Line 2</small>
                                            <input type="text" class="form-control" name="billing_address_line_2"
                                                value="{{ old('billing_address_line_2') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <small>State <span class="txtRed">*</span></small>
                                            <select class="form-select" name="billing_state" required>
                                                <option value="">Select State</option>
                                                @foreach ($states as $state)
                                                    <option value="{{ $state }}"
                                                        {{ old('billing_state') === $state ? 'selected' : '' }}>
                                                        {{ $state }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <small>City <span class="txtRed">*</span></small>
                                            <input type="text" class="form-control" name="billing_city"
                                                value="{{ old('billing_city') }}" required>
                                        </div>
                                        {{-- <div class="col-md-6">
                                        <small>Pincode <span class="txtRed">*</span></small>
                                        <input type="number" class="form-control" name="billing_pincode"
                                               value="{{ old('billing_pincode') }}" required>
                                </div> --}}
                                        <div class="col-md-6">
                                            <small>Pincode <span class="txtRed">*</span></small>
                                            <input type="text" class="form-control" name="billing_pincode"
                                                value="{{ old('billing_pincode') }}" required pattern="^[0-9]{6}$"
                                                maxlength="6" minlength="6" inputmode="numeric"
                                                title="Please enter a valid 6 digit pincode"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);">
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input" type="checkbox"
                                                    name="save_billing_address" id="save_billing_address" value="1"
                                                    {{ old('save_billing_address') ? 'checked' : '' }}>
                                                <label class="form-check-label ms-2" for="save_billing_address">Save this
                                                    address</label>
                                                {{-- <button type="button" class="btn btn-primary btn-sm ms-3" id="billingSaveAddressBtn">Save Address</button> --}}
                                            </div>
                                            {{-- <div class="small mt-1 text-success d-none" id="billingSaveAddressSuccess"></div>
                                        <div class="small mt-1 text-danger d-none" id="billingSaveAddressError"></div> --}}
                                        </div>
                                    </div>
                                </div>

                            </div>

                            {{-- ========== SHIPPING ADDRESS ========== --}}
                            <div class="billingFormWrap mb-4 pb-4">

                                <h2 class="fs-6 fw-bold mb-3 border-bottom border-dark pb-2">Shipping Address</h2>

                                <div class="mb-4 filterList">
                                    <div class="form-check form-check-inline addressCheck">
                                        <input class="form-check-input shipping-toggle" type="radio" id="sameAddress"
                                            name="shipping_same_diff_address" value="same"
                                            {{ $shippingMode === 'same' ? 'checked' : '' }}>
                                        <label class="form-check-label mt-1" for="sameAddress">Same as billing
                                            address</label>
                                    </div>
                                    <div class="form-check form-check-inline addressCheck">
                                        <input class="form-check-input shipping-toggle" type="radio" id="diffAddress"
                                            name="shipping_same_diff_address" value="different"
                                            {{ $shippingMode === 'different' ? 'checked' : '' }}>
                                        <label class="form-check-label mt-1" for="diffAddress">Use a different shipping
                                            address</label>
                                    </div>
                                </div>

                                {{-- Different shipping address form --}}
                                <div id="shippingAddressForm"
                                    style="{{ $shippingMode === 'different' ? '' : 'display:none;' }}">

                                    {{-- Saved address picker for shipping --}}
                                    @if ($addresses->isNotEmpty())
                                        <div class="mb-3 filterList">
                                            @foreach ($addresses as $addr)
                                                <div class="form-check addressCheck mb-2 border rounded-3 p-3">
                                                    <input class="form-check-input shipping-address-toggle" type="radio"
                                                        name="shipping_address_id" id="shipping_addr_{{ $addr->id }}"
                                                        value="{{ $addr->id }}"
                                                        {{ old('shipping_address_id') == $addr->id ? 'checked' : '' }}>
                                                    <label class="form-check-label w-100"
                                                        for="shipping_addr_{{ $addr->id }}">
                                                        <strong>{{ $addr->name }}</strong>
                                                        <small class="d-block text-secondary">
                                                            {{ $addr->address }}{{ $addr->landmark ? ', ' . $addr->landmark : '' }},
                                                            {{ $addr->city }}, {{ $addr->state }} –
                                                            {{ $addr->pincode }}
                                                        </small>
                                                    </label>
                                                </div>
                                            @endforeach
                                            <div class="form-check addressCheck mb-2 border rounded-3 p-3">
                                                <input class="form-check-input shipping-address-toggle" type="radio"
                                                    name="shipping_address_id" id="shipping_addr_new" value="new"
                                                    {{ old('shipping_address_id', 'new') === 'new' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="shipping_addr_new">
                                                    <strong>Enter a new address</strong>
                                                </label>
                                            </div>
                                        </div>
                                    @endif

                                    <div id="shippingFields"
                                        class="{{ $addresses->isNotEmpty() && old('shipping_address_id', 'new') !== 'new' ? 'd-none' : '' }}">
                                        <div class="row g-4">
                                            <div class="col-md-6">
                                                <small>Full Name <span class="txtRed">*</span></small>
                                                <input type="text" class="form-control" name="shipping_name"
                                                    value="{{ $shippingNameDefault }}" placeholder="Enter Full Name">
                                            </div>
                                            <div class="col-md-6">
                                                <small>Email Address</small>
                                                <input type="email" class="form-control" name="shipping_email"
                                                    value="{{ $shippingEmailDefault }}"
                                                    placeholder="Enter Email Address">
                                            </div>
                                            <div class="col-md-6">
                                                <small>Phone <span class="txtRed">*</span></small>
                                                <input type="text" class="form-control" name="shipping_phone"
                                                    value="{{ $shippingPhoneDefault }}" required pattern="^[0-9]{10}$"
                                                    maxlength="10" inputmode="numeric"
                                                    title="Please enter a valid 10 digit phone number"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
                                                    placeholder="Enter 10 digit phone number">
                                            </div>

                                            <div class="col-12 m-0"></div>
                                            <div class="col-md-6">
                                                <small>Address Line 1 <span class="txtRed">*</span></small>
                                                <input type="text" class="form-control" name="shipping_address_line_1"
                                                    value="{{ old('shipping_address_line_1') }}">
                                            </div>
                                            <div class="col-md-6">
                                                <small>Address Line 2</small>
                                                <input type="text" class="form-control" name="shipping_address_line_2"
                                                    value="{{ old('shipping_address_line_2') }}">
                                            </div>
                                            <div class="col-md-6">
                                                <small>State <span class="txtRed">*</span></small>
                                                <select class="form-select" name="shipping_state">
                                                    <option value="">Select State</option>
                                                    @foreach ($states as $state)
                                                        <option value="{{ $state }}"
                                                            {{ old('shipping_state') === $state ? 'selected' : '' }}>
                                                            {{ $state }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <small>City <span class="txtRed">*</span></small>
                                                <input type="text" class="form-control" name="shipping_city"
                                                    value="{{ old('shipping_city') }}">
                                            </div>
                                            {{-- <div class="col-md-6">
                                            <small>Pincode <span class="txtRed">*</span></small>
                                            <input type="number" class="form-control" name="shipping_pincode"
                                                   value="{{ old('shipping_pincode') }}">
                            </div> --}}
                                            <div class="col-md-6">
                                                <small>Pincode <span class="txtRed">*</span></small>
                                                <input type="text" class="form-control" name="shipping_pincode"
                                                    value="{{ old('shipping_pincode') }}" required pattern="^[0-9]{6}$"
                                                    maxlength="6" minlength="6" inputmode="numeric"
                                                    title="Please enter a valid 6 digit pincode"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);">
                                            </div>
                                            <div class="col-12">
                                                <div class="form-check d-flex align-items-center">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="save_shipping_address" id="save_shipping_address"
                                                        value="1"
                                                        {{ old('save_shipping_address') ? 'checked' : '' }}>
                                                    <label class="form-check-label ms-2" for="save_shipping_address">Save
                                                        this address</label>
                                                    {{-- <button type="button" class="btn btn-primary btn-sm ms-3" id="shippingSaveAddressBtn">Save Address</button> --}}
                                                </div>
                                                {{-- <div class="small mt-1 text-success d-none" id="shippingSaveAddressSuccess"></div>
                                            <div class="small mt-1 text-danger d-none" id="shippingSaveAddressError"></div> --}}
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>

                            {{-- ========== PAYMENT METHOD ========== --}}
                            <div class="paymentFormWrap mt-4 pt-4 border-top">
                                <h2 class="fs-6 fw-bold mb-3 border-bottom border-dark pb-2">Payment Method</h2>
                                <div class="filterList d-flex flex-column gap-3">
                                    <div class="form-check addressCheck border rounded-3 p-3 position-relative"
                                        id="codOptionWrapper">
                                        <div class="d-flex align-items-start justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <input class="form-check-input mt-0" type="radio" name="payment_method"
                                                    id="payment_cod" value="cod"
                                                    {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }} required>
                                                <label class="form-check-label ms-2 cursor-pointer" for="payment_cod">
                                                    <strong>Cash on Delivery (COD)</strong>
                                                    {{-- 10% Advance commented code:
                                                    <span class="badge bg-danger text-white ms-2 rounded-pill px-2 py-1"
                                                        style="font-size:0.75rem;">10% Advance</span>
                                                    --}}
                                                </label>
                                            </div>
                                            {{-- 10% Advance commented code:
                                            <button type="button"
                                                class="btn btn-sm btn-link text-decoration-none text-danger fw-semibold p-0"
                                                id="viewCodDetailsBtn" style="font-size: 0.85rem;">
                                                10% Policy Details <i class="bi bi-info-circle"></i>
                                            </button>
                                            --}}
                                        </div>
                                        <small class="d-block text-secondary mt-1 ps-4">Pay with cash upon delivery of your
                                            order.</small>
                                        {{-- 10% Advance commented code:
                                        <div class="mt-2 ps-4 text-secondary small" id="codBreakdownNotice">
                                            <span>Pay <strong>10% (<span
                                                        class="codAdvanceAmountText">₹{{ number_format($grandTotal * 0.1, 2) }}</span>)</strong>
                                                online to confirm order + <strong>90% (<span
                                                        class="codRemainingAmountText">₹{{ number_format($grandTotal * 0.9, 2) }}</span>)</strong>
                                                cash on delivery.</span>
                                        </div>
                                        --}}
                                    </div>
                                    <div class="form-check addressCheck border rounded-3 p-3">
                                        <div class="d-flex align-items-center">
                                            <input class="form-check-input mt-0" type="radio" name="payment_method"
                                                id="payment_razorpay" value="razorpay"
                                                {{ old('payment_method') === 'razorpay' ? 'checked' : '' }} required>
                                            <label class="form-check-label ms-2 w-100 cursor-pointer"
                                                for="payment_razorpay">
                                                <strong>Pay Online (Razorpay)</strong>
                                                <span
                                                    class="badge bg-success-subtle text-success border border-success-subtle ms-2 rounded-pill px-2 py-1"
                                                    style="font-size:0.75rem;">100% Secure</span>
                                                <small class="d-block text-secondary mt-1">UPI (GPay, PhonePe, Paytm),
                                                    Credit/Debit Cards, Net Banking & Wallets.</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>

                    </div>

                    {{-- ======== RIGHT COLUMN: Order Summary ======== --}}
                    <div class="col-lg-4 mb-lg-5">

                        <div class="summaryWrap overflow-hidden rounded-2 shadow-lg">
                            <h3 class="px-4 py-3 swTitle text-white">Order Summary</h3>

                            <div class="px-4 py-3">

                                {{-- Cart items --}}
                                @foreach ($cartItems as $cartItem)
                                    @if ($cartItem->product)
                                        @php
                                            $product = $cartItem->product;
                                            $origPrice =
                                                (float) ($cartItem->resolved_price ??
                                                    ($cartItem->custom_price ?? ($product->price ?? 0)));
                                            $sellingPrice =
                                                (float) ($cartItem->resolved_selling_price ??
                                                    ($cartItem->custom_selling_price ??
                                                        ($product->selling_price ?? 0)));

                                            if (!empty($cartItem->variant)) {
                                                if ((float) ($cartItem->variant->selling_price ?? 0) > 0) {
                                                    $sellingPrice = (float) $cartItem->variant->selling_price;
                                                }
                                                if ((float) ($cartItem->variant->price ?? 0) > 0) {
                                                    $origPrice = (float) $cartItem->variant->price;
                                                }
                                            }

                                            if ($sellingPrice <= 0) {
                                                $sellingPrice = $origPrice;
                                            }

                                            $hasDiscount =
                                                $origPrice > 0 && $sellingPrice > 0 && $origPrice > $sellingPrice;
                                            $itemDiscount = 0;
                                            if ($hasDiscount) {
                                                $itemDiscount = (int) round(
                                                    (($origPrice - $sellingPrice) / $origPrice) * 100,
                                                );
                                            }
                                            $lineTotal = $sellingPrice * $cartItem->quantity;

                                            // Resolve size label
                                            $sizeLabel = $cartItem->size ?? null;
                                            if (!$sizeLabel && !empty($cartItem->variant)) {
                                                $attr = $cartItem->variant->variantAttributes
                                                    ? $cartItem->variant->variantAttributes->first()
                                                    : null;
                                                $sizeLabel = $attr
                                                    ? optional($attr->attributeValue)->value
                                                    : ($cartItem->variant->sku ?:
                                                    null);
                                            }

                                            // Resolve image
                                            $defaultProductImage = method_exists($product, 'getProductImageUrl')
                                                ? $product->getProductImageUrl($product->thumbnail)
                                                : asset('frontend/assets/images/no-image.png');
                                            $productImage = null;
                                            if (!empty($cartItem->variant) && !empty($cartItem->variant->image)) {
                                                $resolvedVariantImg = method_exists($product, 'resolveImageUrl')
                                                    ? $product->resolveImageUrl($cartItem->variant->image, '')
                                                    : asset('backend/assets/images/product/' . $cartItem->variant->image);
                                                if ($resolvedVariantImg !== '') {
                                                    $productImage = $resolvedVariantImg;
                                                }
                                            }
                                            if (!$productImage) {
                                                $productImage = $defaultProductImage;
                                            }
                                        @endphp
                                        <div class="d-flex w-100 mb-3 gap-3 align-items-start checkoutSummaryItem">
                                            <a href="{{ route('product.details', ['slug' => $product->slug]) }}"
                                                class="flex-shrink-0">
                                                <img src="{{ $productImage }}" alt="{{ $product->name }}"
                                                    class="checkoutSummaryImg bgiImg"
                                                    onerror="this.onerror=null;this.src='{{ $defaultProductImage }}';"
                                                    style="width:60px;height:60px;object-fit:contain;">
                                            </a>
                                            <div class="flex-grow-1 min-w-0">
                                                <a href="{{ route('product.details', ['slug' => $product->slug]) }}"
                                                    class="checkoutSummaryName d-block fw-semibold text-decoration-none mb-1"
                                                    title="{{ $product->name }}">
                                                    {{ Str::limit($product->name, 40) }}
                                                </a>
                                                <div
                                                    class="d-flex flex-wrap align-items-center gap-2 small text-secondary mb-1">
                                                    <span>Qty: {{ $cartItem->quantity }}</span>
                                                    @if (!empty($sizeLabel))
                                                        <span class="checkout-size-pill">Size: {{ $sizeLabel }}</span>
                                                    @endif
                                                    @if ($hasDiscount && $itemDiscount > 0)
                                                        <span class="txtRed fw-semibold">{{ $itemDiscount }}% Off</span>
                                                    @endif
                                                </div>
                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                    @if ($hasDiscount)
                                                        <span
                                                            class="pip_ProdStrike small">₹{{ number_format($origPrice, 2) }}</span>
                                                    @endif
                                                    <strong class="prod_Price"
                                                        style="font-size:1rem;">₹{{ number_format($lineTotal, 2) }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach

                                <hr class="border-secondary-subtle my-3">

                                <div class="d-flex w-100 mb-3 swItem">
                                    <div class="fw-medium">Subtotal</div>
                                    <div class="ms-auto fw-semibold"><span
                                            class="price">₹{{ number_format($subtotal, 2) }}</span></div>
                                </div>

                                <div class="d-flex w-100 mb-3 swItem">
                                    <div class="fw-medium">Shipping Charges</div>
                                    <div class="ms-auto fw-semibold">
                                        @if ($shippingCharge <= 0)
                                            <span class="txtRed">Free</span>
                                        @else
                                            <span
                                                class="pip_ProdStrike price">₹{{ number_format($shippingCharge, 2) }}</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Promo Code --}}
                                <div class="swPromoBox mb-3">
                                    <div class="swPromoForm">

                                        {{-- Promo Header --}}
                                        <div class="fw-medium d-flex flex-nowrap align-items-center swPromoHead"
                                            role="button" data-bs-toggle="collapse" data-bs-target="#promoCheckout"
                                            aria-expanded="{{ !empty($couponCode) ? 'true' : 'false' }}">

                                            <svg class="promoIcon" viewBox="0 0 512 512"
                                                xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                                                <circle cx="256.001" cy="346.888" r="17.133"></circle>
                                                <circle cx="256.001" cy="165.11" r="17.133"></circle>
                                                <path
                                                    d="m498.198 13.815c-8.897-8.909-20.734-13.815-33.331-13.815h-179.488c-12.591 0-24.429 4.904-33.333 13.809l-238.235 238.235c-8.907 8.906-13.811 20.743-13.811 33.331 0 12.59 4.906 24.427 13.811 33.326l179.484 179.485c8.902 8.908 20.739 13.814 33.329 13.814 12.589 0 24.426-4.904 33.332-13.811l238.235-238.235c8.905-8.904 13.809-20.742 13.809-33.333v-179.488c0-12.597-4.906-24.435-13.802-33.318zm-242.197 104.162c25.989 0 47.133 21.144 47.133 47.133s-21.144 47.133-47.133 47.133-47.133-21.144-47.133-47.133 21.144-47.133 47.133-47.133zm0 276.044c-25.989 0-47.133-21.144-47.133-47.133s21.144-47.133 47.133-47.133 47.133 21.144 47.133 47.133-21.144 47.133-47.133 47.133zm96.399-123.022h-192.798c-8.284 0-15-6.716-15-15s6.716-15 15-15h192.798c8.284 0 15 6.716 15 15s-6.715 15-15 15zm64.267-160.666c-8.28 0-15-6.72-15-15s6.72-15 15-15 15 6.72 15 15-6.72 15-15 15z">
                                                </path>
                                            </svg>

                                            <span>Do you have a Promo Code?</span>
                                        </div>

                                        {{-- Promo Content --}}
                                        <div class="collapse {{ !empty($couponCode) ? 'show' : '' }}" id="promoCheckout">

                                            {{-- Applied Coupon --}}
                                            <div id="promoAppliedBox" class="{{ !empty($couponCode) ? '' : 'd-none' }}">

                                                <div class="d-flex align-items-center justify-content-between mt-2">

                                                    <div class="ps-2">
                                                        <strong id="appliedCouponCode">
                                                            {{ $couponCode }}
                                                        </strong>

                                                        <small class="d-block" id="appliedCouponValue">
                                                            @if ($coupon && $coupon->type === 'percent')
                                                                {{ rtrim(rtrim(number_format($coupon->value, 2), '0'), '.') }}%
                                                                off
                                                            @elseif($coupon)
                                                                ₹{{ number_format($coupon->value, 2) }} off
                                                            @endif
                                                        </small>
                                                    </div>

                                                    <button type="button" class="btn btn-sm" id="removePromoBtn">
                                                        Remove
                                                    </button>

                                                </div>
                                            </div>

                                            {{-- Enter Promo Code --}}
                                            <form id="promoApplyForm"
                                                class="input-group mt-2 {{ !empty($couponCode) ? 'd-none' : '' }}">
                                                <input type="text" name="coupon_code" class="form-control nlInput"
                                                    placeholder="Enter Promo Code" value="{{ old('coupon_code') }}"
                                                    required>
                                                <button type="submit" class="promoApplyBtn">
                                                    APPLY
                                                </button>
                                            </form>

                                            <div class="small mt-2 text-danger d-none" id="promoError"></div>

                                            <div class="small mt-2 text-success d-none" id="promoSuccess"></div>

                                            <button type="button"
                                                class="btn btn-link p-0 mt-2 text-decoration-none fw-semibold text-blue"
                                                data-bs-toggle="modal" id="showCouponModalBtn"
                                                data-bs-target="#couponModal">
                                                View {{ $availableCoupons->count() }} available coupons
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- Discount row --}}
                                <div id="discountRow"
                                    class="d-flex w-100 mb-3 swItem {{ ($discount ?? 0) > 0 ? '' : 'd-none' }}">
                                    <div class="fw-medium txtRed" style="color: #dc3545 !important;">Discount <span
                                            id="discountCodeText"
                                            style="color: #dc3545 !important;">{{ !empty($couponCode) ? '(' . $couponCode . ')' : '' }}</span>
                                    </div>
                                    <div class="ms-auto fw-semibold txtRed" id="discountAmountText"
                                        style="color: #dc3545 !important;">-₹{{ number_format($discount ?? 0, 2) }}</div>
                                </div>

                                {{-- GST Row - Shows 18% inclusive --}}
                                <div class="d-flex w-100 mb-3 swItem">
                                    <div class="fw-medium" id="gstLabel">{{ $gstRateLabel ?? 'GST (18% inclusive)' }}
                                    </div>
                                    <div class="ms-auto fw-semibold">
                                        <span class="price" id="gstAmount">₹{{ number_format($gstTotal, 2) }}</span>
                                    </div>
                                </div>

                                {{-- Total --}}
                                <div class="d-flex w-100 mb-3 swItem total">
                                    <div class="">Total</div>
                                    <div class="ms-auto"><span class="price"
                                            id="grandTotalAmount">₹{{ number_format($grandTotal, 2) }}</span></div>
                                </div>

                                <div class="w-100 mt-5 d-flex justify-content-center">
                                    <button type="button" class="ctaBtn" id="checkoutSubmitBtn">
                                        <span class="btnTxt" id="checkoutBtnText">Place Order</span>
                                        <span class="arw"></span>
                                    </button>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </section>

        {{-- Coupon Modal --}}
        <div class="coupon-modal modal fade" id="couponModal" tabindex="-1" aria-labelledby="couponModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="couponModalLabel">Available Coupons</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="couponModalBody">
                        <p class="text-secondary small mb-3">Coupons are calculated on selling price. Minimum order and maximum discount rules are checked against your order.</p>
                        <div id="couponList">
                            @include('frontend.partials.available-coupons-list', [
                                'availableCoupons' => $availableCoupons ?? collect(),
                                'couponCode' => $couponCode ?? null,
                                'subtotal' => $subtotal ?? 0,
                                'emptyMessage' => 'No coupons available for this order.',
                                // Passing button colorize variables to partial
                                'btnClasses' => [
                                    'apply' => 'coupon-apply-btn apply-blue btn btn-sm rounded-pill me-2',
                                    'applied' => 'coupon-apply-btn applied-red btn btn-sm rounded-pill me-2',
                                ],
                            ])
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 10% Advance Notice Modal commented code:
        <div class="modal fade" id="codPartialPayModal" tabindex="-1" aria-labelledby="codPartialPayModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-light border-bottom px-4 py-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 38px; height: 38px; background-color: #ffebee; color: #e31c23;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                    <line x1="2" y1="10" x2="22" y2="10"></line>
                                </svg>
                            </div>
                            <h5 class="modal-title fw-bold mb-0 text-dark" id="codPartialPayModalLabel"
                                style="font-size: 1.1rem;">Cash on Delivery (10% Advance)</h5>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-warning border-0 rounded-3 mb-3 d-flex gap-3 align-items-start"
                            style="background-color: #fff8e1; color: #856404;">
                            <svg class="flex-shrink-0 mt-1" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <div class="small">
                                <strong>10% Advance Required:</strong> To confirm and secure your Cash on Delivery order, a
                                10% advance payment is required online. The remaining 90% is payable in cash upon delivery.
                            </div>
                        </div>

                        <div class="p-3 rounded-3 mb-3" style="background-color: #f8f9fa; border: 1px dashed #ced4da;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-secondary small">Total Order Value</span>
                                <span class="fw-bold modalGrandTotalText">₹{{ number_format($grandTotal, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2 text-danger">
                                <span class="small fw-semibold">Pay Now Online (10% Advance)</span>
                                <span
                                    class="fw-bold fs-6 modalAdvanceText">₹{{ number_format($grandTotal * 0.1, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="small text-secondary">Pay on Delivery (Remaining 90%)</span>
                                <span
                                    class="fw-bold text-dark modalRemainingText">₹{{ number_format($grandTotal * 0.9, 2) }}</span>
                            </div>
                        </div>

                        <p class="text-secondary small mb-0">
                            When you click <strong>Place Order</strong>, you will complete the 10% advance payment securely
                            via UPI (GPay, PhonePe, Paytm), Card, or Net Banking.
                        </p>
                    </div>
                    <div class="modal-footer bg-light border-top px-4 py-3 d-flex flex-column gap-2">
                        <button type="button" class="btn btn-danger w-100 py-2 fw-semibold rounded-pill"
                            data-bs-dismiss="modal" id="btnConfirmCodAdvance">
                            Pay 10% Advance (<span
                                class="modalAdvanceBtnText">₹{{ number_format($grandTotal * 0.1, 2) }}</span>) & Continue
                            COD
                        </button>
                        <button type="button"
                            class="btn btn-outline-secondary w-100 py-2 fw-semibold rounded-pill border-0 text-muted small"
                            id="btnSwitchToOnline">
                            Or Pay 100% Online via Razorpay
                        </button>
                    </div>
                </div>
            </div>
        </div>
        --}}
        <div id="checkoutConfigData" data-registered-user="{{ base64_encode($registeredUserJson) }}"
            data-grand-total="{{ (float) $grandTotal }}" style="display:none !important;"></div>

    </main>
@endsection

@push('scripts')
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        function initCheckout() {

            var billingFields = document.getElementById('billingFields');
            var shippingAddressForm = document.getElementById('shippingAddressForm');
            var shippingFields = document.getElementById('shippingFields');
            var billingToggles = document.querySelectorAll('.billing-address-toggle');
            var shippingRadios = document.querySelectorAll('.shipping-toggle');
            var shippingToggles = document.querySelectorAll('.shipping-address-toggle');
            var checkoutForm = document.getElementById('checkoutForm');
            var checkoutSubmitBtn = document.getElementById('checkoutSubmitBtn');
            var checkoutPageLoader = document.getElementById('checkoutPageLoader');
            var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            function showCheckoutLoader(text) {
                if (checkoutPageLoader) {
                    var textEl = checkoutPageLoader.querySelector('.checkoutPageLoaderText');
                    if (textEl && text) {
                        textEl.textContent = text;
                    }
                    checkoutPageLoader.classList.add('is-visible');
                }
                if (checkoutSubmitBtn) checkoutSubmitBtn.disabled = true;
            }

            function hideCheckoutLoader() {
                if (checkoutPageLoader) {
                    checkoutPageLoader.classList.remove('is-visible');
                    var textEl = checkoutPageLoader.querySelector('.checkoutPageLoaderText');
                    if (textEl) {
                        textEl.textContent = 'Placing your order...';
                    }
                }
                if (checkoutSubmitBtn) checkoutSubmitBtn.disabled = false;
            }

            var checkoutConfigEl = document.getElementById('checkoutConfigData');
            var currentGrandTotal = checkoutConfigEl ? (parseFloat(checkoutConfigEl.getAttribute('data-grand-total')) ||
                0) : 0;
            var registeredUser = {};
            if (checkoutConfigEl && checkoutConfigEl.getAttribute('data-registered-user')) {
                try {
                    registeredUser = JSON.parse(atob(checkoutConfigEl.getAttribute('data-registered-user')));
                } catch (e) {
                    registeredUser = {};
                }
            }

            // -------- billing same/diff address toggle --------
            function toggleBillingFields() {
                var selected = document.querySelector('.billing-address-toggle:checked');
                var isNew = !selected || selected.value === 'new';
                if (billingFields) {
                    billingFields.classList.toggle('d-none', !isNew);
                    setRequired(billingFields, isNew);
                }
            }

            // -------- shipping same/diff address toggle --------
            function toggleShippingFields() {
                if (!shippingAddressForm) return;
                var modeEl = document.querySelector('.shipping-toggle:checked');
                var isDifferent = modeEl && modeEl.value === 'different';

                shippingAddressForm.style.display = isDifferent ? '' : 'none';

                if (!isDifferent) {
                    setRequired(shippingFields, false);
                    shippingAddressForm.querySelectorAll('input.shipping-address-toggle').forEach(function(f) {
                        f.disabled = true;
                    });
                    return;
                }

                shippingAddressForm.querySelectorAll('input.shipping-address-toggle').forEach(function(f) {
                    f.disabled = false;
                });

                var selShip = document.querySelector('.shipping-address-toggle:checked');
                var isNew = !selShip || selShip.value === 'new';
                if (shippingFields) {
                    shippingFields.classList.toggle('d-none', !isNew);
                    setRequired(shippingFields, isNew);
                }
            }

            function setRequired(container, enabled) {
                if (!container) return;
                container.querySelectorAll('input, select').forEach(function(f) {
                    if (f.type === 'hidden') return;

                    f.disabled = !enabled;

                    if (f.type === 'checkbox' || f.type === 'radio') return;
                    if (f.name && (f.name.indexOf('address_line_2') !== -1 || f.name.indexOf('shipping_email') !== -
                            1)) {
                        f.required = false;
                        return;
                    }
                    f.required = enabled;
                });
            }

            billingToggles.forEach(function(r) {
                r.addEventListener('change', toggleBillingFields);
            });
            shippingRadios.forEach(function(r) {
                r.addEventListener('change', toggleShippingFields);
            });
            shippingToggles.forEach(function(r) {
                r.addEventListener('change', toggleShippingFields);
            });

            toggleBillingFields();
            toggleShippingFields();

            // -------- Promo code --------
            var promoApplyForm = document.getElementById('promoApplyForm');
            var promoAppliedBox = document.getElementById('promoAppliedBox');
            var promoError = document.getElementById('promoError');
            var promoSuccess = document.getElementById('promoSuccess');
            var removePromoBtn = document.getElementById('removePromoBtn');
            var discountRow = document.getElementById('discountRow');
            var discountAmountText = document.getElementById('discountAmountText');
            var discountCodeText = document.getElementById('discountCodeText');
            var gstAmountEl = document.getElementById('gstAmount');
            var gstLabelEl = document.getElementById('gstLabel');
            var grandTotalEl = document.getElementById('grandTotalAmount');
            var appliedCouponCode = document.getElementById('appliedCouponCode');
            var appliedCouponValue = document.getElementById('appliedCouponValue');

            function updateSummary(data) {
                var discountRow = document.getElementById('discountRow');
                var discountAmountText = document.getElementById('discountAmountText');
                var discountCodeText = document.getElementById('discountCodeText');
                var gstAmountEl = document.getElementById('gstAmount');
                var gstLabelEl = document.getElementById('gstLabel');
                var grandTotalEl = document.getElementById('grandTotalAmount');

                if ('discount' in data) {
                    var discountAmount = parseFloat(data.discount) || 0;
                    if (discountAmount > 0) {
                        if (discountRow) {
                            discountRow.classList.remove('d-none');
                            discountRow.style.display = 'flex';
                        }
                        if (discountAmountText) {
                            discountAmountText.textContent = '-₹' + discountAmount.toFixed(2);
                            discountAmountText.style.color = '#dc3545';
                        }
                        if (discountCodeText) {
                            discountCodeText.textContent = data.coupon_code ? '(' + data.coupon_code + ')' : '';
                            discountCodeText.style.color = '#dc3545';
                        }
                    } else {
                        if (discountRow) {
                            discountRow.classList.add('d-none');
                            discountRow.style.display = 'none';
                        }
                        if (discountAmountText) {
                            discountAmountText.textContent = '-₹0.00';
                        }
                        if (discountCodeText) {
                            discountCodeText.textContent = '';
                        }
                    }
                }
                if ('gstTotal' in data && gstAmountEl) {
                    gstAmountEl.textContent = '₹' + Number(data.gstTotal).toFixed(2);
                }
                if ('gstRateLabel' in data && gstLabelEl) {
                    gstLabelEl.textContent = data.gstRateLabel;
                }
                if ('grandTotal' in data) {
                    currentGrandTotal = parseFloat(data.grandTotal) || 0;
                    if (grandTotalEl) {
                        grandTotalEl.textContent = '₹' + currentGrandTotal.toFixed(2);
                    }
                    updateCodAmounts(currentGrandTotal);
                }
            }

            if (promoApplyForm) {
                promoApplyForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    promoError.classList.add('d-none');
                    promoSuccess.classList.add('d-none');
                    var code = promoApplyForm.coupon_code.value.trim();
                    if (!code) {
                        promoError.textContent = 'Please enter a promo code.';
                        promoError.classList.remove('d-none');
                        return;
                    }
                    promoApplyForm.querySelector('.promoApplyBtn').disabled = true;

                    // Ensure that the Blade directive is not causing unclosed parentheses or PHP syntax issues
                    fetch("{{ route('cart.coupon.apply') }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            },
                            body: new URLSearchParams({
                                coupon_code: code
                            })
                        })
                        .then(function(r) {
                            return r.json();
                        })
                        .then(function(data) {
                            promoApplyForm.querySelector('.promoApplyBtn').disabled = false;
                            if (data.status) {
                                promoApplyForm.classList.add('d-none');
                                promoAppliedBox.classList.remove('d-none');
                                appliedCouponCode.textContent = data.coupon_code;
                                appliedCouponValue.textContent = data.coupon_type === 'percent' ?
                                    String(data.coupon_value).replace(/\.00$/, '') + '% off' :
                                    '₹' + Number(data.coupon_value).toFixed(2) + ' off';
                                promoSuccess.textContent = data.message ? data.message : 'Coupon applied!';
                                promoSuccess.classList.remove('d-none');
                                updateSummary(data);

                                // Update coupon list buttons in the modal for their color/status
                                document.querySelectorAll('.coupon-apply-btn').forEach(function(btn) {
                                    var btnCode = btn.getAttribute('data-code');
                                    if (data.coupon_code && btnCode && btnCode === data.coupon_code) {
                                        btn.classList.remove('apply-blue', 'btn-primary', 'btn-purple');
                                        btn.classList.add('applied-red', 'btn-success', 'bg-success');
                                        btn.textContent = '✓ Applied';
                                        btn.disabled = true;
                                    } else {
                                        btn.classList.remove('applied-red', 'btn-success', 'bg-success');
                                        btn.classList.add('apply-blue', 'btn-primary', 'btn-purple');
                                        btn.textContent = 'Apply';
                                        btn.disabled = false;
                                    }
                                });

                            } else {
                                promoError.textContent = data.message || 'Invalid or expired code.';
                                promoError.classList.remove('d-none');
                            }
                        })
                        .catch(function() {
                            promoApplyForm.querySelector('.promoApplyBtn').disabled = false;
                            promoError.textContent = 'Something went wrong. Try again.';
                            promoError.classList.remove('d-none');
                        });
                });
            }

            if (removePromoBtn) {
                removePromoBtn.addEventListener('click', function() {
                    removePromoBtn.disabled = true;
                    promoError.classList.add('d-none');
                    promoSuccess.classList.add('d-none');
                    fetch('{{ route('cart.coupon.remove') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        })
                        .then(function(r) {
                            return r.json();
                        })
                        .then(function(data) {
                            removePromoBtn.disabled = false;
                            if (data.status) {
                                promoAppliedBox.classList.add('d-none');
                                promoApplyForm.classList.remove('d-none');
                                promoApplyForm.reset();
                                promoSuccess.textContent = data.message ?? 'Promo code removed.';
                                promoSuccess.classList.remove('d-none');
                                updateSummary(data);

                                // update coupon modal buttons
                                document.querySelectorAll('.coupon-apply-btn').forEach(function(btn) {
                                    btn.classList.remove('applied-red', 'btn-success', 'bg-success');
                                    btn.classList.add('apply-blue', 'btn-primary', 'btn-purple');
                                    btn.textContent = 'Apply';
                                    btn.disabled = false;
                                });

                            } else {
                                promoError.textContent = data.message || 'Could not remove promo.';
                                promoError.classList.remove('d-none');
                            }
                        })
                        .catch(function() {
                            removePromoBtn.disabled = false;
                            promoError.textContent = 'Failed to remove coupon. Try again.';
                            promoError.classList.remove('d-none');
                        });
                });
            }

            function bindCouponApplyButtons() {
                document.querySelectorAll('.coupon-apply-btn').forEach(function(btn) {
                    if (btn.dataset.bound === '1') return;
                    btn.dataset.bound = '1';

                    // Set correct classes for initial state
                    var code = btn.getAttribute('data-code');
                    var applied = false;
                    @if (!empty($couponCode))
                        applied = (btn.getAttribute('data-code') === "{{ $couponCode }}");
                    @endif
                    if (applied) {
                        btn.classList.remove('apply-blue', 'btn-primary', 'btn-purple');
                        btn.classList.add('applied-red', 'btn-success', 'bg-success');
                        btn.textContent = '✓ Applied';
                        btn.disabled = true;
                    } else {
                        btn.classList.remove('applied-red', 'btn-success', 'bg-success');
                        btn.classList.add('apply-blue', 'btn-primary', 'btn-purple');
                        btn.textContent = 'Apply';
                        btn.disabled = false;
                    }

                    btn.addEventListener('click', function() {
                        var codeInput = document.querySelector('#promoApplyForm input[name="coupon_code"]');
                        if (codeInput) {
                            codeInput.value = btn.getAttribute('data-code');
                        }
                        var promoCollapse = document.getElementById('promoCheckout');
                        if (promoCollapse && !promoCollapse.classList.contains('show') && window
                            .bootstrap) {
                            new bootstrap.Collapse(promoCollapse, {
                                show: true
                            });
                        }
                        if (promoApplyForm) {
                            promoApplyForm.dispatchEvent(new Event('submit', {
                                cancelable: true
                            }));
                        }
                        var closeBtn = document.querySelector('#couponModal .btn-close');
                        if (closeBtn) closeBtn.click();
                    });
                });
            }

            bindCouponApplyButtons();

            // -------- COD 10% Modal & Amount Sync --------
            var codModalEl = document.getElementById('codPartialPayModal');
            var codModalInstance = null;

            function getCodModal() {
                if (codModalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    codModalInstance = bootstrap.Modal.getInstance(codModalEl) || new bootstrap.Modal(codModalEl);
                }
                return codModalInstance;
            }

            function openCodModal() {
                var modal = getCodModal();
                if (modal) {
                    modal.show();
                } else if (window.jQuery && typeof window.jQuery(codModalEl).modal === 'function') {
                    window.jQuery(codModalEl).modal('show');
                } else if (codModalEl) {
                    codModalEl.classList.add('show');
                    codModalEl.style.display = 'block';
                    document.body.classList.add('modal-open');
                }
            }

            function closeCodModal() {
                var modal = getCodModal();
                if (modal) {
                    modal.hide();
                } else if (window.jQuery && typeof window.jQuery(codModalEl).modal === 'function') {
                    window.jQuery(codModalEl).modal('hide');
                } else if (codModalEl) {
                    codModalEl.classList.remove('show');
                    codModalEl.style.display = 'none';
                    document.body.classList.remove('modal-open');
                    var backdrop = document.querySelector('.modal-backdrop');
                    if (backdrop) backdrop.remove();
                }
            }

            function updateCodAmounts(total) {
                var advance = (total * 0.10).toFixed(2);
                var remaining = (total * 0.90).toFixed(2);

                var advanceFormatted = '₹' + Number(advance).toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                var remainingFormatted = '₹' + Number(remaining).toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                var totalFormatted = '₹' + Number(total).toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

                document.querySelectorAll('.codAdvanceAmountText').forEach(function(el) {
                    el.textContent = advanceFormatted;
                });
                document.querySelectorAll('.codRemainingAmountText').forEach(function(el) {
                    el.textContent = remainingFormatted;
                });
                document.querySelectorAll('.modalGrandTotalText').forEach(function(el) {
                    el.textContent = totalFormatted;
                });
                document.querySelectorAll('.modalAdvanceText').forEach(function(el) {
                    el.textContent = advanceFormatted;
                });
                document.querySelectorAll('.modalRemainingText').forEach(function(el) {
                    el.textContent = remainingFormatted;
                });
                document.querySelectorAll('.modalAdvanceBtnText').forEach(function(el) {
                    el.textContent = advanceFormatted;
                });

                updateSubmitButtonText();
            }

            function updateSubmitButtonText() {
                var checkoutBtnText = document.getElementById('checkoutBtnText');
                if (!checkoutBtnText) return;
                checkoutBtnText.textContent = 'Place Order';
            }

            var paymentRadios = document.querySelectorAll('input[name="payment_method"]');
            paymentRadios.forEach(function(r) {
                r.addEventListener('change', function() {
                    updateSubmitButtonText();
                    if (this.value === 'cod' && this.checked) {
                        // 10% Advance commented code:
                        // openCodModal();
                    }
                });
            });

            var codRadio = document.getElementById('payment_cod');
            if (codRadio) {
                codRadio.addEventListener('click', function() {
                    // 10% Advance commented code:
                    // openCodModal();
                });
            }

            var viewCodDetailsBtn = document.getElementById('viewCodDetailsBtn');
            if (viewCodDetailsBtn) {
                viewCodDetailsBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    openCodModal();
                });
            }

            var btnSwitchToOnline = document.getElementById('btnSwitchToOnline');
            if (btnSwitchToOnline) {
                btnSwitchToOnline.addEventListener('click', function() {
                    var rpRadio = document.getElementById('payment_razorpay');
                    if (rpRadio) {
                        rpRadio.checked = true;
                        rpRadio.dispatchEvent(new Event('change'));
                    }
                    closeCodModal();
                });
            }

            var btnConfirmCodAdvance = document.getElementById('btnConfirmCodAdvance');
            if (btnConfirmCodAdvance) {
                btnConfirmCodAdvance.addEventListener('click', function() {
                    closeCodModal();
                });
            }

            // Initialize amounts & button text on page load
            updateCodAmounts(currentGrandTotal);

            // -------- Unified Submit Handler for Place Order --------
            function submitCheckoutOrder() {
                if (!checkoutForm) return;
                if (checkoutSubmitBtn && checkoutSubmitBtn.disabled) return;

                if (!checkoutForm.checkValidity()) {
                    checkoutForm.reportValidity();
                    var firstInvalid = checkoutForm.querySelector(':invalid');
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        firstInvalid.focus();
                    }
                    return;
                }

                var paymentMethod = checkoutForm.querySelector('input[name="payment_method"]:checked');
                var isCod = paymentMethod && paymentMethod.value === 'cod';

                // 10% Advance commented code:
                // var advanceFormatted = (currentGrandTotal * 0.10).toFixed(2);
                // var loaderText = isCod ?
                //     'Initiating 10% advance payment (₹' + advanceFormatted + ')...' :
                //     'Initiating secure payment...';
                var loaderText = isCod ? 'Placing your order...' : 'Initiating secure payment...';

                showCheckoutLoader(loaderText);

                fetch(checkoutForm.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new FormData(checkoutForm),
                    })
                    .then(function(r) {
                        return r.json().then(function(d) {
                            return {
                                ok: r.ok,
                                data: d
                            };
                        });
                    })
                    .then(function(res) {
                        if (!res.ok || !res.data.status) {
                            throw new Error(res.data.message || 'Unable to place order. Please try again.');
                        }

                        if (res.data.razorpay) {
                            var rp = res.data.razorpay;
                            hideCheckoutLoader();
                            var options = {
                                key: rp.key,
                                amount: rp.amount,
                                currency: rp.currency,
                                name: rp.name,
                                description: rp.description,
                                order_id: rp.order_id,
                                prefill: rp.prefill || {},
                                theme: rp.theme || {
                                    color: '#e31c23'
                                },
                                handler: function(response) {
                                    showCheckoutLoader('Verifying payment...');
                                    fetch('{{ route('checkout.razorpay.verify') }}', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json',
                                                'Accept': 'application/json',
                                                'X-CSRF-TOKEN': csrfToken,
                                                'X-Requested-With': 'XMLHttpRequest'
                                            },
                                            body: JSON.stringify({
                                                order_id: res.data.order_id,
                                                razorpay_order_id: response.razorpay_order_id,
                                                razorpay_payment_id: response.razorpay_payment_id,
                                                razorpay_signature: response.razorpay_signature,
                                            }),
                                        })
                                        .then(function(vr) {
                                            return vr.json().then(function(vd) {
                                                return {
                                                    ok: vr.ok,
                                                    data: vd
                                                };
                                            });
                                        })
                                        .then(function(v) {
                                            if (v.ok && v.data.status && v.data.redirect_url) {
                                                showCheckoutLoader('Payment verified! Redirecting...');
                                                setTimeout(function() {
                                                    window.location.href = v.data.redirect_url;
                                                }, 600);
                                            } else {
                                                throw new Error(v.data.message ||
                                                    'Payment verification failed.');
                                            }
                                        })
                                        .catch(function(err) {
                                            hideCheckoutLoader();
                                            if (window.showToast) {
                                                window.showToast(err.message ||
                                                    'Payment verification failed.', 'error');
                                            } else {
                                                alert(err.message || 'Payment verification failed.');
                                            }
                                        });
                                },
                                modal: {
                                    ondismiss: function() {
                                        hideCheckoutLoader();
                                        if (res && res.data && res.data.order_id) {
                                            fetch('{{ route('checkout.razorpay.dismiss') }}', {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'Accept': 'application/json',
                                                    'X-CSRF-TOKEN': csrfToken,
                                                    'X-Requested-With': 'XMLHttpRequest'
                                                },
                                                body: JSON.stringify({
                                                    order_id: res.data.order_id
                                                })
                                            }).catch(function() {});
                                        }
                                    }
                                }
                            };
                            new Razorpay(options).open();
                        } else if (res.data.redirect_url) {
                            showCheckoutLoader('Order placed successfully! Redirecting...');
                            setTimeout(function() {
                                window.location.href = res.data.redirect_url;
                            }, 600);
                        } else {
                            window.location.href = '{{ route('checkout.success') }}';
                        }
                    })
                    .catch(function(err) {
                        hideCheckoutLoader();
                        if (window.showToast) {
                            window.showToast(err.message || 'Unable to place order. Please try again.', 'error');
                        } else {
                            alert(err.message || 'Unable to place order. Please try again.');
                        }
                    });
            }

            // Click handler for Place Order button outside the form
            if (checkoutSubmitBtn) {
                checkoutSubmitBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    submitCheckoutOrder();
                });
            }

            // Form submit handler (e.g. Enter pressed in an input)
            if (checkoutForm) {
                checkoutForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    submitCheckoutOrder();
                });
            }

        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCheckout);
        } else {
            initCheckout();
        }
    </script>
@endpush
