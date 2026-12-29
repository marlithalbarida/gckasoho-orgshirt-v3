<!DOCTYPE html>
<html lang="en" class="light-style customizer-hide" dir="ltr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Order Department Apparel - OrgShirt</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('admin-assets/assets/vendor/fonts/boxicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin-assets/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin-assets/assets/vendor/css/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin-assets/assets/css/demo.css') }}" />

    <style>
        body.orgshirt-bg {
            min-height: 100vh;
            background: linear-gradient(135deg, #eef2ff 0%, #f5f3ff 48%, #ecfeff 100%);
            font-family: 'Public Sans', sans-serif;
        }

        .hero-banner {
            background: linear-gradient(120deg, #4f46e5 0%, #696cff 55%, #06b6d4 100%);
            border-radius: 1rem;
            color: #ffffff;
            padding: 1.5rem 1.75rem;
            box-shadow: 0 12px 28px rgba(79, 70, 229, 0.22);
        }

        .main-order-card {
            border-radius: 1rem;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 14px 34px rgba(30, 41, 59, 0.08);
        }

        .shirt-option-card {
            cursor: pointer;
            border: 2px solid #e2e8f0;
            border-radius: 0.85rem;
            padding: 0.65rem;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            transition: all 0.2s ease-in-out;
        }

        .shirt-option-card:hover {
            transform: translateY(-3px);
            border-color: #818cf8;
            box-shadow: 0 8px 18px rgba(105, 108, 255, 0.14);
        }

        .form-check-input:checked + .shirt-option-card {
            border-color: #4f46e5;
            background: linear-gradient(180deg, #eef2ff 0%, #e0e7ff 100%);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.2);
        }

        .design-preview-box {
            height: 135px;
            border-radius: 0.65rem;
            background: linear-gradient(145deg, #f1f5f9, #e2e8f0);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 0.55rem;
        }

        .design-preview-box img {
            max-height: 125px;
            width: 100%;
            object-fit: contain;
        }

        .summary-panel {
            background: linear-gradient(135deg, #eff6ff 0%, #f0fdf4 100%);
            border: 1px solid #bfdbfe;
            border-radius: 0.85rem;
        }

        .payment-box {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border: 1px solid #fde68a;
            border-radius: 0.85rem;
        }

        .btn-submit-order {
            background: linear-gradient(135deg, #4f46e5 0%, #696cff 60%, #2563eb 100%);
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.28);
        }

        .btn-submit-order:hover {
            filter: brightness(1.05);
        }
    </style>
</head>

<body class="orgshirt-bg">

@php
    $campaignList = collect($campaigns ?? []);

    $badges = [
        'bg-label-danger',
        'bg-label-info',
        'bg-label-primary',
        'bg-label-dark'
    ];

    /*
    |--------------------------------------------------------------------------
    | IMPORTANT FR-09 FIX
    |--------------------------------------------------------------------------
    | No fallback campaigns are used.
    | Only campaigns supplied by the controller are displayed.
    */

    $designs = $campaignList->values()->map(function ($c, $i) use ($badges) {
        $timezone = config('app.timezone', 'Asia/Manila');
        $deadline = $c->deadline ?? null;

        $isExpired = $deadline
            ? \Carbon\Carbon::today($timezone)->gt(
                \Carbon\Carbon::parse($deadline, $timezone)->startOfDay()
            )
            : false;

        $rawSizes = $c->available_sizes ?? 'XS,S,M,L,XL,2XL,3XL';

        $sizes = array_values(array_filter(array_map(
            fn ($s) => strtoupper(trim($s)),
            explode(',', (string) $rawSizes)
        )));

        return [
            'id' => $c->id,
            'value' => $c->title ?? 'Official Apparel',
            'img' => $c->image_path ?: 'images/design1.jpg',
            'price' => (float) ($c->price ?? 350),
            'sizes' => !empty($sizes)
                ? $sizes
                : ['XS','S','M','L','XL','2XL','3XL'],
            'badge' => $badges[$i % count($badges)],
            'expired' => $isExpired,
            'deadline' => $deadline,
        ];
    })->all();

    $selectedCampaignId = old('shirt_campaign_id', $designs[0]['id'] ?? null);

    $selectedDesign = collect($designs)->firstWhere('id', $selectedCampaignId)
        ?? ($designs[0] ?? null);

    $activeSizes = $selectedDesign['sizes'] ?? [];

    $initialPrice = (float) ($selectedDesign['price'] ?? 350);

    $allExpired = empty($designs)
        || collect($designs)->every(fn ($d) => !empty($d['expired']));

    $authUser = auth()->user();

    $roleLower = strtolower((string) ($authUser->role ?? ''));

    $noAvailableCampaigns = empty($designs);
@endphp

<div class="container-xxl container-p-y py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">

            <!-- Top Bar -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <span class="badge bg-label-primary px-3 py-2 rounded-pill fw-semibold">
                    <i class="bx bx-user-check me-1"></i>
                    @auth
                        {{ $authUser->name }} ({{ $authUser->role ?? 'Student' }})
                    @else
                        Student / Member Ordering Portal
                    @endauth
                </span>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    @auth
                        <a href="{{ route('orders.mine') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                            <i class="bx bx-package me-1"></i> Track Your Org Shirt
                        </a>

                        @if(in_array($roleLower, ['admin', 'administrator', 'treasurer'], true))
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-info btn-sm rounded-pill px-3 shadow-sm">
                                <i class="bx bx-bar-chart-alt-2 me-1"></i> Go to Admin Dashboard
                            </a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                                <i class="bx bx-log-out me-1"></i> Log Out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                            <i class="bx bx-log-in me-1"></i> Sign In
                        </a>

                        <a href="{{ route('admin.dashboard') }}" class="btn btn-info btn-sm rounded-pill px-3 shadow-sm">
                            <i class="bx bx-bar-chart-alt-2 me-1"></i> Go to Admin Dashboard
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Hero Header -->
            <div class="hero-banner mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h4 class="text-white fw-bold mb-1">
                            <i class="bx bx-t-shirt me-2"></i>Campus Organization Apparel Ordering
                        </h4>
                        <p class="mb-0 text-white-50 small">
                            Select your design, enter your order details, and submit your payment for verification.
                        </p>
                    </div>

                    @if($allExpired)
                        <span class="badge bg-danger text-white fw-semibold px-3 py-2 rounded-pill">
                            <i class="bx bx-time-five me-1"></i>
                            {{ $noAvailableCampaigns ? 'No Available Campaign' : 'Campaign Closed' }}
                        </span>
                    @else
                        <span class="badge bg-white text-primary fw-semibold px-3 py-2 rounded-pill">
                            <i class="bx bx-check-circle me-1"></i> Active Campaign
                        </span>
                    @endif
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <strong><i class="bx bx-error-circle me-1"></i> Please fix the following errors:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($noAvailableCampaigns)

                <!-- No Campaign Available -->
                <div class="card main-order-card border-0 mb-4">
                    <div class="card-body p-5 text-center">
                        <i class="bx bx-info-circle text-primary" style="font-size: 3rem;"></i>

                        <h4 class="fw-bold mt-3 mb-2">
                            No Available Campaign
                        </h4>

                        <p class="text-muted mb-0">
                            There are currently no apparel campaigns available for your department.
                            Please check again when your department has an active campaign.
                        </p>
                    </div>
                </div>

            @else

                <div class="card main-order-card border-0 mb-4">
                    <div class="card-body p-4">

                        <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <input
                                type="hidden"
                                name="shirt_campaign_id"
                                id="shirt_campaign_id"
                                value="{{ $selectedCampaignId }}"
                            />

                            <!-- Design Selection -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-3">
                                    Select Apparel Design <span class="text-danger">*</span>
                                </label>

                                <div class="row g-3">
                                    @foreach($designs as $index => $design)
                                        @php
                                            $isChecked =
                                                (string) $design['id'] === (string) $selectedCampaignId;
                                        @endphp

                                        <div class="col-6 col-md-3 text-center">
                                            <input
                                                class="form-check-input d-none"
                                                type="radio"
                                                name="shirt_design"
                                                id="design_{{ $index }}"
                                                value="{{ $design['value'] }}"
                                                data-campaign-id="{{ $design['id'] }}"
                                                data-price="{{ $design['price'] }}"
                                                data-sizes="{{ implode(',', $design['sizes']) }}"
                                                data-expired="{{ !empty($design['expired']) ? '1' : '0' }}"
                                                {{ $isChecked ? 'checked' : '' }}
                                                {{ !empty($design['expired']) ? 'disabled' : '' }}
                                                required
                                            >

                                            <label
                                                class="w-100 shirt-option-card d-block {{ !empty($design['expired']) ? 'opacity-50' : '' }}"
                                                for="design_{{ $index }}"
                                            >
                                                <div class="design-preview-box">
                                                    <img
                                                        src="{{ asset($design['img']) }}"
                                                        alt="{{ $design['value'] }}"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                    >

                                                    <div class="d-none flex-column align-items-center justify-content-center text-muted small px-2">
                                                        <i class="bx bx-image fs-2 mb-1 text-primary"></i>
                                                        <span>{{ $design['value'] }}</span>
                                                    </div>
                                                </div>

                                                <span class="badge {{ $design['badge'] }} w-100 py-2 fw-semibold">
                                                    {{ $design['value'] }}
                                                </span>

                                                <div class="small text-muted mt-1">
                                                    ₱{{ number_format($design['price'], 2) }}

                                                    @if(!empty($design['deadline']))
                                                        · {{ !empty($design['expired']) ? 'Closed' : 'Due ' . $design['deadline'] }}
                                                    @endif
                                                </div>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Student Name -->
                            <div class="mb-3">
                                <label for="student_name" class="form-label fw-semibold">
                                    Full Name <span class="text-danger">*</span>
                                </label>

                                <div class="input-group input-group-merge">
                                    <span class="input-group-text">
                                        <i class="bx bx-user text-primary"></i>
                                    </span>

                                    <input
                                        type="text"
                                        name="student_name"
                                        id="student_name"
                                        class="form-control"
                                        value="{{ old('student_name', $authUser->name ?? '') }}"
                                        placeholder="e.g. Juan Dela Cruz"
                                        required
                                    />
                                </div>
                            </div>

                            <!-- Department, Year Level, Section -->
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="department" class="form-label fw-semibold">
                                        Department <span class="text-danger">*</span>
                                    </label>

                                    @php
                                        $deptVal = old('department', $authUser->department ?? 'BSIT');
                                    @endphp

                                    <select name="department" id="department" class="form-select" required>
                                        <option value="BSIT" {{ $deptVal === 'BSIT' ? 'selected' : '' }}>BSIT</option>
                                        <option value="BSCS" {{ $deptVal === 'BSCS' ? 'selected' : '' }}>BSCS</option>
                                        <option value="BSED" {{ $deptVal === 'BSED' ? 'selected' : '' }}>BSED</option>
                                        <option value="BSBA" {{ $deptVal === 'BSBA' ? 'selected' : '' }}>BSBA</option>
                                        <option value="Other" {{ $deptVal === 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="year_level" class="form-label fw-semibold">
                                        Year Level <span class="text-danger">*</span>
                                    </label>

                                    @php
                                        $yearVal = old('year_level', $authUser->year_level ?? '');
                                    @endphp

                                    <select name="year_level" id="year_level" class="form-select" required>
                                        <option value="" disabled {{ $yearVal ? '' : 'selected' }}>Select Year Level</option>
                                        <option value="1st Year" {{ $yearVal === '1st Year' ? 'selected' : '' }}>1st Year</option>
                                        <option value="2nd Year" {{ $yearVal === '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                                        <option value="3rd Year" {{ $yearVal === '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                                        <option value="4th Year" {{ $yearVal === '4th Year' ? 'selected' : '' }}>4th Year</option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="section" class="form-label fw-semibold">
                                        Section
                                    </label>

                                    <input
                                        type="text"
                                        name="section"
                                        id="section"
                                        class="form-control"
                                        value="{{ old('section', $authUser->section ?? '') }}"
                                        placeholder="e.g. 3A / Block B"
                                    />
                                </div>
                            </div>

                            <!-- Apparel Type, Size, Quantity -->
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="apparel_type" class="form-label fw-semibold">
                                        Apparel Type
                                    </label>

                                    <select name="apparel_type" id="apparel_type" class="form-select">
                                        <option value="T-Shirt" {{ old('apparel_type', 'T-Shirt') === 'T-Shirt' ? 'selected' : '' }}>T-Shirt</option>
                                        <option value="Jersey" {{ old('apparel_type') === 'Jersey' ? 'selected' : '' }}>Jersey</option>
                                        <option value="Polo" {{ old('apparel_type') === 'Polo' ? 'selected' : '' }}>Polo</option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="size" class="form-label fw-semibold">
                                        Size <span class="text-danger">*</span>
                                    </label>

                                    <select name="size" id="size" class="form-select" required>
                                        <option value="" disabled {{ old('size') ? '' : 'selected' }}>Select Size</option>

                                        @foreach($activeSizes as $sz)
                                            <option value="{{ $sz }}" {{ old('size') === $sz ? 'selected' : '' }}>
                                                {{ $sz }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="quantity" class="form-label fw-semibold">
                                        Quantity <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        name="quantity"
                                        id="quantity"
                                        class="form-control"
                                        value="{{ old('quantity', 1) }}"
                                        min="1"
                                        max="100"
                                        required
                                    />
                                </div>
                            </div>

                            <!-- Payment Method & Payment Option -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="payment_method" class="form-label fw-semibold">
                                        Payment Method <span class="text-danger">*</span>
                                    </label>

                                    <select name="payment_method" id="payment_method" class="form-select" required>
                                        <option value="GCash" {{ old('payment_method', 'GCash') === 'GCash' ? 'selected' : '' }}>
                                            GCash (Manual Verification)
                                        </option>

                                        <option value="Cash" {{ old('payment_method') === 'Cash' ? 'selected' : '' }}>
                                            Cash
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="payment_type" class="form-label fw-semibold">
                                        Payment Option <span class="text-danger">*</span>
                                    </label>

                                    <select name="payment_type" id="payment_type" class="form-select" required>
                                        <option value="full" {{ old('payment_type', 'full') === 'full' ? 'selected' : '' }}>
                                            Full Payment
                                        </option>

                                        <option value="downpayment" {{ old('payment_type') === 'downpayment' ? 'selected' : '' }}>
                                            Down Payment (₱200.00)
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <!-- Live Price & Balance Summary -->
                            <div class="summary-panel p-3 mb-3">
                                <div class="row text-center small g-2">
                                    <div class="col-4">
                                        <div class="text-muted">Unit Price</div>
                                        <div class="fw-bold text-primary fs-6" id="unit_price_display">
                                            ₱{{ number_format($initialPrice, 2) }}
                                        </div>
                                    </div>

                                    <div class="col-4">
                                        <div class="text-muted">Total Amount</div>
                                        <div class="fw-bold text-success fs-6" id="total_display">
                                            ₱{{ number_format($initialPrice, 2) }}
                                        </div>
                                    </div>

                                    <div class="col-4">
                                        <div class="text-muted">Est. Balance</div>
                                        <div class="fw-bold text-dark fs-6" id="balance_display">
                                            ₱0.00
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- GCash Info & Reference -->
                            <div id="gcash_section">
                                <div class="payment-box p-3 mb-3" id="gcash_info_box">
                                    <div class="d-block fw-bold text-dark small mb-1">
                                        <i class="bx bx-wallet me-1 text-warning"></i>
                                        GCash Payment Info (Manual Review)
                                    </div>

                                    <div class="text-dark small">
                                        Send payment to:
                                        <strong>0912-345-6789 (Org Treasurer)</strong>
                                    </div>
                                </div>

                                <div class="mb-3" id="reference_container">
                                    <label for="reference_no" class="form-label fw-semibold">
                                        GCash Reference No. (Optional)
                                    </label>

                                    <input
                                        type="text"
                                        name="reference_no"
                                        id="reference_no"
                                        class="form-control"
                                        value="{{ old('reference_no') }}"
                                        placeholder="e.g. 1234 567 890123"
                                    />
                                </div>

                                <div class="mb-4" id="receipt_container">
                                    <label for="proof_image" class="form-label fw-semibold">
                                        Upload Payment Receipt Screenshot <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="file"
                                        name="proof_image"
                                        id="proof_image"
                                        class="form-control"
                                        accept="image/jpeg,image/png,image/jpg"
                                    />

                                    <small class="text-muted">
                                        Allowed formats: JPG, PNG, JPEG (Max: 2MB)
                                    </small>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button
                                    type="submit"
                                    id="submit_order_btn"
                                    class="btn btn-primary btn-lg btn-submit-order py-3"
                                    {{ $allExpired ? 'disabled' : '' }}
                                >
                                    <i class="bx bx-paper-plane me-1"></i>
                                    {{ $allExpired ? 'Campaign Closed' : 'Submit Order' }}
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            @endif

        </div>
    </div>
</div>

<script src="{{ asset('admin-assets/assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('admin-assets/assets/vendor/js/bootstrap.js') }}"></script>

@if(!$noAvailableCampaigns)
<script>
    let unitPrice = {{ json_encode($initialPrice) }};

    const oldSize = {{ json_encode(old('size', '')) }};

    function syncSelectedDesign() {
        const checked = document.querySelector('input[name="shirt_design"]:checked');
        const campaignInput = document.getElementById('shirt_campaign_id');
        const sizeSelect = document.getElementById('size');
        const submitBtn = document.getElementById('submit_order_btn');

        if (!checked) {
            return;
        }

        unitPrice = parseFloat(checked.dataset.price || 350) || 350;

        campaignInput.value = checked.dataset.campaignId || '';

        const sizes = (checked.dataset.sizes || 'XS,S,M,L,XL,2XL,3XL')
            .split(',')
            .filter(Boolean);

        const currentVal = sizeSelect.value || oldSize;

        sizeSelect.innerHTML = '<option value="" disabled>Select Size</option>';

        sizes.forEach((sz) => {
            const opt = document.createElement('option');

            opt.value = sz;
            opt.textContent = sz;

            if (currentVal && currentVal.toUpperCase() === sz.toUpperCase()) {
                opt.selected = true;
            }

            sizeSelect.appendChild(opt);
        });

        if (!sizeSelect.value) {
            sizeSelect.selectedIndex = 0;
        }

        const expired = checked.dataset.expired === '1';

        submitBtn.disabled = expired;

        submitBtn.innerHTML = expired
            ? '<i class="bx bx-time-five me-1"></i> Campaign Closed'
            : '<i class="bx bx-paper-plane me-1"></i> Submit Order';

        updateSummary();
    }

    function togglePaymentFields() {
        const method = document.getElementById('payment_method').value;

        const receiptContainer = document.getElementById('receipt_container');
        const gcashInfoBox = document.getElementById('gcash_info_box');
        const referenceContainer = document.getElementById('reference_container');
        const proofImage = document.getElementById('proof_image');

        if (method === 'Cash') {
            receiptContainer.style.display = 'none';
            gcashInfoBox.style.display = 'none';
            referenceContainer.style.display = 'none';

            proofImage.removeAttribute('required');
            proofImage.value = '';
        } else {
            receiptContainer.style.display = 'block';
            gcashInfoBox.style.display = 'block';
            referenceContainer.style.display = 'block';

            proofImage.setAttribute('required', 'required');
        }
    }

    function updateSummary() {
        const qty = Math.max(
            1,
            parseInt(document.getElementById('quantity').value || 1, 10)
        );

        const paymentType = document.getElementById('payment_type').value;

        const total = qty * unitPrice;

        const paid = paymentType === 'full'
            ? total
            : Math.min(200, total);

        const balance = Math.max(0, total - paid);

        document.getElementById('unit_price_display').textContent =
            '₱' + unitPrice.toFixed(2);

        document.getElementById('total_display').textContent =
            '₱' + total.toFixed(2);

        document.getElementById('balance_display').textContent =
            '₱' + balance.toFixed(2);
    }

    document.querySelectorAll('input[name="shirt_design"]').forEach((el) => {
        el.addEventListener('change', syncSelectedDesign);
    });

    document.getElementById('payment_method').addEventListener(
        'change',
        togglePaymentFields
    );

    document.getElementById('quantity').addEventListener(
        'input',
        updateSummary
    );

    document.getElementById('payment_type').addEventListener(
        'change',
        updateSummary
    );

    togglePaymentFields();
    syncSelectedDesign();
</script>
@endif

</body>
</html>