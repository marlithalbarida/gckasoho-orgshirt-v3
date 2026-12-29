@extends('layouts.sneat')

@section('title', 'Admin Dashboard - Campus Organization Apparel System')

@php
    $authUser = auth()->user();
    $roleLower = strtolower((string) ($authUser->role ?? 'administrator'));
    $isAdmin = in_array($roleLower, ['admin', 'administrator', ''], true);

    $ordersCollection = collect($orders ?? []);
    $talliesCollection = collect($sizeTallies ?? []);
    $campaignsCollection = collect($campaigns ?? []);
    $studentsCollection = collect($registeredStudents ?? []);

    $pendingReviewCount = isset($pendingPaymentsCount)
        ? (int) $pendingPaymentsCount
        : $ordersCollection->sum(fn ($o) => $o->payments->where('status', 'pending_review')->count());

    $fullyPaidCount = $ordersCollection->where('payment_status', 'fully_paid')->count();
    $partiallyPaidCount = $ordersCollection->where('payment_status', 'partially_paid')->count();
    $unpaidCount = $ordersCollection->filter(function ($o) {
        return !in_array($o->payment_status ?? 'unpaid', ['fully_paid', 'partially_paid']);
    })->count();

    $totalCollectedVal = (float) ($totalCollected ?? 0);
    $totalUnpaidVal = (float) ($totalUnpaidBalance ?? 0);
@endphp

@section('sidebar')
    <li class="menu-item active">
        <a href="{{ route('admin.dashboard') }}" class="menu-link">
            <i class="bx bx-home-circle"></i>
            <div>Dashboard</div>
        </a>
    </li>

    <li class="menu-header">Management &amp; Portal</li>

    <li class="menu-item">
        <a href="{{ route('order.create') }}" class="menu-link" target="_blank">
            <i class="bx bx-store"></i>
            <div>View Order Form</div>
        </a>
    </li>
    <li class="menu-item">
        <a href="{{ route('orders.mine') }}" class="menu-link">
            <i class="bx bx-package"></i>
            <div>Track Your Org Shirt</div>
        </a>
    </li>
    <li class="menu-item">
        <a href="#orders-section" class="menu-link">
            <i class="bx bx-list-ul"></i>
            <div>Student Orders</div>
        </a>
    </li>
    <li class="menu-item">
        <a href="#campaigns-section" class="menu-link">
            <i class="bx bx-t-shirt"></i>
            <div>Campaigns</div>
        </a>
    </li>
    @if($isAdmin)
        <li class="menu-item">
            <a href="#users-section" class="menu-link">
                <i class="bx bx-group"></i>
                <div>User Management</div>
            </a>
        </li>
    @endif

    <li class="menu-header">Reports &amp; Data</li>

    <li class="menu-item">
        <a href="{{ route('admin.exportCsv') }}" class="menu-link">
            <i class="bx bx-download"></i>
            <div>Export CSV Report</div>
        </a>
    </li>
    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link" onclick="window.print()">
            <i class="bx bx-printer"></i>
            <div>Print Dashboard</div>
        </a>
    </li>

    <li class="menu-header">Account</li>

    <li class="menu-item mt-2">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                <i class="bx bx-log-out me-1"></i> Log Out
            </button>
        </form>
    </li>
@endsection

@section('topbar')
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary d-xl-none" onclick="document.getElementById('layout-menu').classList.toggle('show')">
            <i class="bx bx-menu"></i>
        </button>
        <i class="bx bx-shield-quarter fs-5 text-primary"></i>
        <span class="fw-semibold">OrgShirt Apparel &amp; Payment Management</span>
        <span class="badge bg-label-primary text-uppercase">{{ $authUser->role ?? 'Administrator' }}</span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">
            <i class="bx bx-printer me-1"></i> Print
        </button>
        <a href="{{ route('admin.exportCsv') }}" class="btn btn-primary btn-sm">
            <i class="bx bx-download me-1"></i> Export CSV
        </a>
    </div>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('temp_password_info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bx bx-key me-1"></i> {{ session('temp_password_info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong><i class="bx bx-error-circle me-1"></i> Action blocked:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card sneat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block">Total Orders</small>
                        <h4 class="mb-0 fw-bold">{{ $totalOrders ?? $ordersCollection->count() }}</h4>
                    </div>
                    <span class="stat-icon-box bg-label-primary"><i class="bx bx-receipt"></i></span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card sneat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block">Total Collected</small>
                        <h4 class="mb-0 fw-bold text-success">&#8369;{{ number_format($totalCollectedVal, 2) }}</h4>
                    </div>
                    <span class="stat-icon-box bg-label-success"><i class="bx bx-wallet"></i></span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card sneat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block">Remaining Balance</small>
                        <h4 class="mb-0 fw-bold text-warning">&#8369;{{ number_format($totalUnpaidVal, 2) }}</h4>
                    </div>
                    <span class="stat-icon-box bg-label-warning"><i class="bx bx-time-five"></i></span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card sneat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block">Pending Proofs</small>
                        <h4 class="mb-0 fw-bold text-info">{{ $pendingReviewCount }}</h4>
                    </div>
                    <span class="stat-icon-box bg-label-info"><i class="bx bx-image-alt"></i></span>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart & Size Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="card sneat-card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold">Payment Status Overview</h6>
                    <span class="badge bg-label-primary">Orders</span>
                </div>
                <div class="card-body">
                    <div id="paymentStatusChart"></div>
                    <div class="d-flex justify-content-around small text-center mt-2">
                        <span><strong class="text-success">{{ $fullyPaidCount }}</strong> Fully Paid</span>
                        <span><strong class="text-info">{{ $partiallyPaidCount }}</strong> Partial</span>
                        <span><strong class="text-warning">{{ $unpaidCount }}</strong> Unpaid</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card sneat-card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-semibold">Size Summary (Supplier Tally)</h6>
                    <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 no-print">
                        @foreach(request()->except('campaign_id') as $k => $v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endforeach
                        <select name="campaign_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Campaigns</option>
                            @foreach($campaignsCollection as $c)
                                <option value="{{ $c->id }}" {{ (string) request('campaign_id') === (string) $c->id ? 'selected' : '' }}>
                                    {{ $c->title }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-sm table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Size</th>
                                <th class="text-end">Total Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($talliesCollection as $tally)
                                <tr>
                                    <td class="fw-semibold">{{ $tally->size }}</td>
                                    <td class="text-end">{{ (int) $tally->total_qty }} pc/s</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">No size tallies yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Orders Table --}}
    <div class="card sneat-card mb-4" id="orders-section">
        <div class="card-header bg-white">
            <h6 class="mb-3 fw-semibold">Student Orders, Balances &amp; Payment Verification</h6>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-2 no-print">
                @if(request('campaign_id'))
                    <input type="hidden" name="campaign_id" value="{{ request('campaign_id') }}">
                @endif
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Search student, design, department...">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Order Statuses</option>
                        @foreach(['submitted', 'confirmed', 'ready_for_pickup', 'released'] as $st)
                            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $st)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="payment_status" class="form-select form-select-sm">
                        <option value="">All Payment Statuses</option>
                        <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="partially_paid" {{ request('payment_status') === 'partially_paid' ? 'selected' : '' }}>Partially Paid</option>
                        <option value="fully_paid" {{ request('payment_status') === 'fully_paid' ? 'selected' : '' }}>Fully Paid</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Student &amp; Dept</th>
                        <th>Design &amp; Size</th>
                        <th>Payment &amp; Balance</th>
                        <th>Receipt / Proof</th>
                        <th class="order-status-print">Order Status</th>
                        <th class="no-print">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ordersCollection as $order)
                        @php
                            $latestPayment = $order->payments->sortByDesc('id')->first();
                            $hasVerifiedPayment = $order->payments->where('status', 'approved')->isNotEmpty() || ((float) ($order->paid_amount ?? 0)) > 0;
                            $proofPath = $latestPayment->proof_image ?? $latestPayment->receipt_path ?? null;
                            $proofUrl = ($proofPath && !in_array($proofPath, ['none', 'cash_payment.png'], true))
                                ? asset('storage/' . ltrim($proofPath, '/'))
                                : null;
                            $payStatus = strtolower((string) ($order->payment_status ?? 'unpaid'));
                            $deptMeta = collect([
                                $order->department ?? null,
                                trim(($order->year_level ?? '') . ' ' . ($order->section ?? '')),
                            ])->filter(fn ($v) => filled($v) && strtoupper((string) $v) !== 'N/A')->implode(' · ');
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $order->student_name ?? 'Student' }}</div>
                                @if($deptMeta !== '')
                                    <small class="text-muted">{{ $deptMeta }}</small>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $order->shirt_design ?? 'Official Apparel' }}</div>
                                <small class="text-muted">{{ $order->size ?? '-' }} ({{ (int) ($order->quantity ?? 1) }} pc/s)</small>
                            </td>
                            <td class="small">
                                <div>Total: <strong>&#8369;{{ number_format((float) ($order->total_amount ?? 0), 2) }}</strong></div>
                                <div>Paid: <span class="text-success fw-semibold">&#8369;{{ number_format((float) ($order->paid_amount ?? 0), 2) }}</span></div>
                                <div>Balance: <span class="text-danger fw-semibold">&#8369;{{ number_format((float) ($order->balance ?? 0), 2) }}</span></div>
                                @if($payStatus === 'fully_paid')
                                    <span class="badge bg-label-success mt-1">Fully Paid</span>
                                @elseif($payStatus === 'partially_paid')
                                    <span class="badge bg-label-info mt-1">Partially Paid</span>
                                @else
                                    <span class="badge bg-label-warning mt-1">Unpaid</span>
                                @endif
                            </td>
                            <td class="small">
                                @if($latestPayment)
                                    <div>Method: <strong>{{ $latestPayment->payment_method ?? $latestPayment->method ?? 'N/A' }}</strong></div>
                                    <div>Status: <span class="badge bg-label-secondary">{{ str_replace('_', ' ', $latestPayment->status ?? 'pending_review') }}</span></div>
                                    @if($proofUrl)
                                        <img src="{{ $proofUrl }}" alt="Receipt" class="receipt-thumb mt-1" onclick="openReceiptModal('{{ $proofUrl }}')">
                                    @endif
                                    @if(!empty($latestPayment->rejection_remark))
                                        <div class="text-danger mt-1">Remark: {{ $latestPayment->rejection_remark }}</div>
                                    @endif
                                @else
                                    <span class="text-muted">No payment log</span>
                                @endif
                            </td>
                            <td class="order-status-print" style="min-width: 155px;">
                                <span class="d-none d-print-inline">{{ ucwords(str_replace('_', ' ', $order->order_status ?? 'submitted')) }}</span>
                                <form method="POST" action="{{ route('admin.updateOrderStatus', ['id' => $order->id]) }}" class="d-print-none">
                                    @csrf
                                    <select name="order_status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        @foreach(['submitted', 'confirmed', 'ready_for_pickup', 'released'] as $st)
                                            <option value="{{ $st }}" {{ ($order->order_status ?? 'submitted') === $st ? 'selected' : '' }}>
                                                {{ ucwords(str_replace('_', ' ', $st)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="no-print">
                                <div class="d-flex flex-column gap-1">
                                    @if($latestPayment && ($latestPayment->status ?? '') === 'pending_review')
                                        <form method="POST" action="{{ route('admin.approvePayment', ['id' => $latestPayment->id]) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm w-100">Verify</button>
                                        </form>
                                        <button type="button" class="btn btn-warning btn-sm w-100" onclick="openRejectModal({{ $latestPayment->id }}, '{{ addslashes($order->student_name ?? 'Student') }}')">
                                            Reject
                                        </button>
                                    @endif

                                    <button type="button" class="btn btn-outline-primary btn-sm w-100" onclick="openRecordPaymentModal({{ $order->id }}, '{{ addslashes($order->student_name ?? 'Student') }}', {{ (float) ($order->balance ?? 0) }})">
                                        Record Payment
                                    </button>

                                    @if($isAdmin)
                                        @if($hasVerifiedPayment)
                                            <button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled title="BR-07: Verified orders cannot be deleted">
                                                Locked (Paid)
                                            </button>
                                        @else
                                            <form method="POST" action="{{ route('admin.destroyOrder', ['id' => $order->id]) }}" onsubmit="return confirm('Delete this order?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm w-100">Delete</button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Campaigns Section --}}
    <div class="card sneat-card mb-4" id="campaigns-section">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-semibold">Order Campaigns</h6>
            <button type="button" class="btn btn-primary btn-sm no-print" data-bs-toggle="modal" data-bs-target="#newCampaignModal" onclick="orgshirtOpenModal('newCampaignModal')">
                New Campaign
            </button>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Departments</th>
                        <th>Sizes</th>
                        <th>Price</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th class="no-print">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($campaignsCollection as $campaign)
                        <tr>
                            <td class="fw-semibold">{{ $campaign->title }}</td>
                            <td class="small">{{ $campaign->departments ?? 'All' }}</td>
                            <td class="small">{{ $campaign->available_sizes ?? $campaign->sizes ?? 'S,M,L,XL' }}</td>
                            <td>&#8369;{{ number_format((float) ($campaign->price ?? 0), 2) }}</td>
                            <td class="small">{{ $campaign->deadline ?? 'None' }}</td>
                            <td>
                                <span class="badge {{ ($campaign->is_active ?? true) ? 'bg-label-success' : 'bg-label-secondary' }}">
                                    {{ ($campaign->is_active ?? true) ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="no-print">
                                <div class="d-flex gap-1">
                                    <form method="POST" action="{{ route('admin.toggleCampaign', ['id' => $campaign->id]) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-primary btn-sm">Toggle</button>
                                    </form>
                                    @if($isAdmin)
                                        <form method="POST" action="{{ route('admin.destroyCampaign', ['id' => $campaign->id]) }}" onsubmit="return confirm('Remove campaign?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No campaigns configured.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- User Management Section --}}
    @if($isAdmin)
        <div class="card sneat-card" id="users-section">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">Registered Users &amp; Account Management</h6>
                <button type="button" class="btn btn-primary btn-sm no-print" data-bs-toggle="modal" data-bs-target="#createUserModal" onclick="orgshirtOpenModal('createUserModal')">
                    Create User Account
                </button>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Username / Email</th>
                            <th>Role</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th class="no-print">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($studentsCollection as $user)
                            <tr>
                                <td class="fw-semibold">{{ $user->name }}</td>
                                <td class="small">{{ $user->username ?? $user->email }}</td>
                                <td><span class="badge bg-label-primary text-uppercase">{{ $user->role ?? 'student' }}</span></td>
                                <td class="small">{{ $user->department ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ ($user->is_active ?? true) ? 'bg-label-success' : 'bg-label-secondary' }}">
                                        {{ ($user->is_active ?? true) ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="no-print">
                                    <div class="d-flex gap-1">
                                        <form method="POST" action="{{ route('admin.users.toggle', ['id' => $user->id]) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-warning btn-sm">Toggle</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.resetPassword', ['id' => $user->id]) }}" onsubmit="return orgshirtPromptTempPassword(this, '{{ addslashes($user->name ?? $user->username ?? 'user') }}');">
                                            @csrf
                                            <input type="hidden" name="temporary_password" value="">
                                            <button type="submit" class="btn btn-outline-secondary btn-sm">Reset Password</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Receipt Preview Modal --}}
    <div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Payment Receipt Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="orgshirtCloseModal('receiptModal')"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="receiptModalImg" src="" alt="Receipt Proof" class="img-fluid rounded border">
                </div>
            </div>
        </div>
    </div>

    {{-- Reject Payment Modal --}}
    <div class="modal fade" id="rejectPaymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="rejectPaymentForm" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Reject Payment Proof</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="orgshirtCloseModal('rejectPaymentModal')"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-2">Student: <strong id="rejectStudentName"></strong></p>
                    <label class="form-label">Rejection Remark (Required)</label>
                    <textarea name="rejection_remark" class="form-control" rows="3" required placeholder="e.g. Blurry receipt or mismatched reference number"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" onclick="orgshirtCloseModal('rejectPaymentModal')">Cancel</button>
                    <button type="submit" class="btn btn-warning">Reject Payment</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Record Payment Modal --}}
    <div class="modal fade" id="recordPaymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="recordPaymentForm" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Record Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="orgshirtCloseModal('recordPaymentModal')"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">Student: <strong id="recordStudentName"></strong></p>
                    <div class="mb-3">
                        <label class="form-label">Amount (&#8369;)</label>
                        <input type="number" step="0.01" min="0.01" name="amount_paid" id="recordAmountInput" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Cash">Cash</option>
                            <option value="GCash">GCash</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reference / Notes</label>
                        <input type="text" name="reference_no" class="form-control" placeholder="Optional OR / GCash reference">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" onclick="orgshirtCloseModal('recordPaymentModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Payment</button>
                </div>
            </form>
        </div>
    </div>

    {{-- New Campaign Modal --}}
    <div class="modal fade" id="newCampaignModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('admin.storeCampaign') }}" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Create Order Campaign</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="orgshirtCloseModal('newCampaignModal')"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Campaign Title</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. Blue Jaguars 2026">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Departments (comma-separated)</label>
                        <input type="text" name="departments" class="form-control" value="BSIT,BSCS,BSED,BSBA" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Available Sizes</label>
                            <input type="text" name="available_sizes" class="form-control" value="S,M,L,XL" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Price (&#8369;)</label>
                            <input type="number" step="0.01" min="0" name="price" class="form-control" value="350" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Order Deadline (Optional)</label>
                        <input type="date" name="deadline" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Design Image (Optional)</label>
                        <input type="file" name="design_image" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" onclick="orgshirtCloseModal('newCampaignModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Campaign</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Create User Modal --}}
    @if($isAdmin)
        <div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="{{ route('admin.users.store') }}" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Create User Account</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="orgshirtCloseModal('createUserModal')"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username / Email</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Temporary Password</label>
                            <input type="password" name="password" class="form-control" minlength="8" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-select" required>
                                    <option value="Student">Student</option>
                                    <option value="Treasurer">Treasurer</option>
                                    <option value="Administrator">Administrator</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Department</label>
                                <input type="text" name="department" class="form-control" placeholder="e.g. BSIT">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" onclick="orgshirtCloseModal('createUserModal')">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    function orgshirtOpenModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).show();
            return;
        }
        el.classList.add('show');
        el.style.display = 'block';
        el.removeAttribute('aria-hidden');
        document.body.classList.add('modal-open');
    }

    function orgshirtCloseModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (window.bootstrap && bootstrap.Modal) {
            const inst = bootstrap.Modal.getInstance(el);
            if (inst) {
                inst.hide();
                return;
            }
        }
        el.classList.remove('show');
        el.style.display = 'none';
        el.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
    }

    function orgshirtPromptTempPassword(form, userLabel) {
        const input = form.querySelector('input[name="temporary_password"]');
        const tempPassword = window.prompt('Enter temporary password for ' + userLabel + ' (at least 8 characters):');

        if (tempPassword === null) {
            return false;
        }

        const trimmed = tempPassword.trim();
        if (trimmed.length < 8) {
            window.alert('Please enter at least 8 characters for the temporary password.');
            return false;
        }

        if (input) {
            input.value = trimmed;
        }

        return true;
    }

    function openReceiptModal(url) {
        const img = document.getElementById('receiptModalImg');
        if (img) img.src = url;
        orgshirtOpenModal('receiptModal');
    }

    function openRejectModal(paymentId, studentName) {
        const form = document.getElementById('rejectPaymentForm');
        const label = document.getElementById('rejectStudentName');
        if (form) form.action = '/admin/payment/' + paymentId + '/reject';
        if (label) label.textContent = studentName;
        orgshirtOpenModal('rejectPaymentModal');
    }

    function openRecordPaymentModal(orderId, studentName, balance) {
        const form = document.getElementById('recordPaymentForm');
        const label = document.getElementById('recordStudentName');
        const amountInput = document.getElementById('recordAmountInput');
        if (form) form.action = '/admin/order/' + orderId + '/payment';
        if (label) label.textContent = studentName;
        if (amountInput) amountInput.value = Number(balance) > 0 ? Number(balance).toFixed(2) : '';
        orgshirtOpenModal('recordPaymentModal');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const chartEl = document.querySelector('#paymentStatusChart');
        if (!chartEl) return;

        const values = [{{ $fullyPaidCount }}, {{ $partiallyPaidCount }}, {{ $unpaidCount }}];
        const colors = ['#71dd37', '#03c3ec', '#ffab00'];
        const labels = ['Fully Paid', 'Partially Paid', 'Unpaid'];

        if (typeof ApexCharts !== 'undefined') {
            const chart = new ApexCharts(chartEl, {
                chart: { type: 'donut', height: 220 },
                labels: labels,
                series: values,
                colors: colors,
                legend: { position: 'bottom' },
                dataLabels: { enabled: true }
            });
            chart.render();
            return;
        }

        const total = values.reduce((a, b) => a + Number(b || 0), 0);
        if (total <= 0) {
            chartEl.innerHTML = '<div class="text-center text-muted small py-5">No order payment data yet.</div>';
            return;
        }

        const size = 180;
        const cx = size / 2;
        const cy = size / 2;
        const r = 58;
        const circumference = 2 * Math.PI * r;
        let offset = 0;

        const circles = values.map((val, i) => {
            const frac = Number(val || 0) / total;
            const dash = frac * circumference;
            const circle = `<circle cx="${cx}" cy="${cy}" r="${r}" fill="none" stroke="${colors[i]}" stroke-width="26" stroke-dasharray="${dash} ${circumference}" stroke-dashoffset="${-offset}" transform="rotate(-90 ${cx} ${cy})"></circle>`;
            offset += dash;
            return circle;
        }).join('');

        chartEl.innerHTML = `
            <div class="d-flex justify-content-center align-items-center py-2">
                <svg width="${size}" height="${size}" viewBox="0 0 ${size} ${size}" aria-label="Payment Status Overview">
                    <circle cx="${cx}" cy="${cy}" r="${r}" fill="none" stroke="#eceef1" stroke-width="26"></circle>
                    ${circles}
                    <text x="${cx}" y="${cy - 4}" text-anchor="middle" font-size="20" font-weight="700" fill="#566a7f">${total}</text>
                    <text x="${cx}" y="${cy + 16}" text-anchor="middle" font-size="11" fill="#8592a3">Orders</text>
                </svg>
            </div>
        `;
    });
</script>
@endpush