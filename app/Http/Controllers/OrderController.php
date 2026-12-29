<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\ShirtCampaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;
class OrderController extends Controller
{
    private function hasCampaignCol(string $column): bool
    {
        return Schema::hasColumn('shirt_campaigns', $column);
    }

    private function hasOrderCol(string $column): bool
    {
        return Schema::hasColumn('orders', $column);
    }

    private function hasPaymentCol(string $column): bool
    {
        return Schema::hasColumn('payments', $column);
    }

    /**
     * FR-09: Check whether a campaign is available
     * for the student's department.
     */
    private function campaignAllowsDepartment(
        ShirtCampaign $campaign,
        string $studentDept
    ): bool {
        $studentDept = strtoupper(trim($studentDept));

        if ($studentDept === '') {
            return false;
        }

        $departments = [];

        // The departments column takes priority when populated.
        if (
            $this->hasCampaignCol('departments') &&
            !empty($campaign->departments)
        ) {
            $departments = explode(',', (string) $campaign->departments);
        } elseif (
            $this->hasCampaignCol('department') &&
            !empty($campaign->department)
        ) {
            $departments = explode(',', (string) $campaign->department);
        } else {
            // No restriction means the campaign is open to all.
            return true;
        }

        $allowed = array_map(
            fn ($department) => strtoupper(trim($department)),
            $departments
        );

        $allowed = array_filter($allowed);

        if (in_array('ALL', $allowed, true)) {
            return true;
        }

        return in_array($studentDept, $allowed, true);
    }

    /**
     * FR-09: Display only campaigns available
     * to the logged-in student's department.
     */
    public function create()
    {
        $user = Auth::user();

        $query = ShirtCampaign::query();

        if ($this->hasCampaignCol('is_active')) {
            $query->where('is_active', true);
        }

        if ($this->hasCampaignCol('created_at')) {
            $query->latest();
        } else {
            $query->orderByDesc('id');
        }

        $campaigns = $query->get();

        if ($user && strtolower((string) $user->role) === 'student') {

            $studentDept = strtoupper(
                trim((string) ($user->department ?? ''))
            );

            $campaigns = $campaigns
                ->filter(function ($campaign) use ($studentDept) {
                    return $this->campaignAllowsDepartment(
                        $campaign,
                        $studentDept
                    );
                })
                ->values();
        }

        return view('welcome', compact('campaigns'));
    }

    /**
     * Submit a new shirt order.
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Please sign in before submitting an order.'
                ])
                ->withInput();
        }

        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'shirt_campaign_id' => 'nullable|integer|exists:shirt_campaigns,id',
            'student_name'      => 'nullable|string|max:255',
            'department'        => 'required|string|max:100',
            'year_level'        => 'required|string|max:50',
            'section'           => 'nullable|string|max:50',
            'apparel_type'      => 'nullable|string|max:50',
            'shirt_design'      => 'nullable|string|max:255',
            'size'              => 'required|string|max:20',
            'quantity'          => 'required|integer|min:1|max:100',
            'payment_method'    => 'required|string|in:GCash,Cash',
            'payment_type'      => 'required|string|in:full,downpayment',
            'reference_no'      => 'nullable|string|max:100',
            'proof_image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if (
            $request->payment_method === 'GCash' &&
            !$request->hasFile('proof_image')
        ) {
            return back()
                ->withErrors([
                    'proof_image' => 'Please upload your GCash payment receipt.'
                ])
                ->withInput();
        }

        $roleLower = strtolower((string) ($user->role ?? ''));

        /*
         * IMPORTANT:
         * Students must use the department saved in their account.
         * They cannot change their department through the order form.
         */
        if ($roleLower === 'student') {

            $effectiveDept = strtoupper(
                trim((string) ($user->department ?? ''))
            );

            if ($effectiveDept === '') {
                return back()
                    ->withErrors([
                        'department' => 'Your account has no assigned department. Please contact the administrator.'
                    ])
                    ->withInput();
            }

            $normalizedDept = $effectiveDept;

        } else {

            $normalizedDept = strtoupper(
                trim((string) $request->department)
            );

            $effectiveDept = $normalizedDept;
        }

        /*
         * Find the selected campaign.
         * Do not automatically assign a restricted campaign.
         */
        $campaign = null;

        if ($request->filled('shirt_campaign_id')) {

            $campaign = ShirtCampaign::find(
                $request->shirt_campaign_id
            );

        } elseif (
            $request->filled('shirt_design') &&
            $this->hasCampaignCol('title')
        ) {

            $campaignQuery = ShirtCampaign::where(
                'title',
                $request->shirt_design
            );

            if ($this->hasCampaignCol('is_active')) {
                $campaignQuery->where('is_active', true);
            }

            $designCandidates = $campaignQuery->get();

            if ($roleLower === 'student') {

                $campaign = $designCandidates->first(
                    fn ($candidate) =>
                        $this->campaignAllowsDepartment(
                            $candidate,
                            $effectiveDept
                        )
                );

            } else {

                $campaign = $designCandidates->first();
            }
        }

        if (!$campaign) {
            return back()
                ->withErrors([
                    'shirt_campaign_id' => 'No valid campaign is available for your department. Please select an available campaign.'
                ])
                ->withInput();
        }

        // Reject inactive campaigns.
        if (
            $this->hasCampaignCol('is_active') &&
            !$campaign->is_active
        ) {
            return back()
                ->withErrors([
                    'shirt_campaign_id' => 'This campaign is currently inactive or closed.'
                ])
                ->withInput();
        }

        /*
         * FR-09: Server-side department protection.
         * This check also applies when a student manually
         * changes the campaign ID in the submitted request.
         */
        if (
            $roleLower === 'student' &&
            !$this->campaignAllowsDepartment(
                $campaign,
                $effectiveDept
            )
        ) {
            return back()
                ->withErrors([
                    'shirt_campaign_id' => 'Access denied. This campaign is not available for your department.'
                ])
                ->withInput();
        }

        /*
         * FR-10: Check campaign deadline using
         * the configured application timezone.
         */
        $timezone = config('app.timezone') ?: 'Asia/Manila';

        if (
            $this->hasCampaignCol('deadline') &&
            !empty($campaign->deadline)
        ) {
            $today = Carbon::today($timezone);

            $deadline = Carbon::parse(
                $campaign->deadline,
                $timezone
            )->startOfDay();

            if ($today->gt($deadline)) {
                return back()
                    ->withErrors([
                        'shirt_campaign_id' => 'The order deadline for this campaign has already passed.'
                    ])
                    ->withInput();
            }
        }

        // Validate selected shirt size.
        if (
            $this->hasCampaignCol('available_sizes') &&
            !empty($campaign->available_sizes)
        ) {
            $allowedSizes = array_map(
                fn ($size) => strtoupper(trim($size)),
                explode(',', (string) $campaign->available_sizes)
            );

            if (
                !in_array(
                    strtoupper(trim($request->size)),
                    $allowedSizes,
                    true
                )
            ) {
                return back()
                    ->withErrors([
                        'size' => 'Selected size is not available for this campaign.'
                    ])
                    ->withInput();
            }
        }

        $shirtPrice = $this->hasCampaignCol('price')
            ? (float) $campaign->price
            : 350.00;

        $designName = $this->hasCampaignCol('title')
            ? $campaign->title
            : ($request->shirt_design ?? 'Official Apparel');

        $apparelType = $request->filled('apparel_type')
            ? $request->apparel_type
            : (
                $this->hasCampaignCol('apparel_type')
                    ? $campaign->apparel_type
                    : 'T-Shirt'
            );

        $studentName = $user->name ?? 'Student';

        /*
         * FR-15: Prevent duplicate active orders
         * for the same student and campaign.
         */
        $activeOrderQuery = Order::query();

        $hasActiveFilter = false;

        if ($this->hasOrderCol('user_id')) {
            $activeOrderQuery->where(
                'user_id',
                $user->getKey()
            );

            $hasActiveFilter = true;

        } elseif ($this->hasOrderCol('student_name')) {

            $activeOrderQuery->where(
                'student_name',
                $studentName
            );

            $hasActiveFilter = true;
        }

        if ($this->hasOrderCol('shirt_campaign_id')) {

            $activeOrderQuery->where(
                'shirt_campaign_id',
                $campaign->getKey()
            );

            $hasActiveFilter = true;

        } elseif ($this->hasOrderCol('shirt_design')) {

            $activeOrderQuery->where(
                'shirt_design',
                $designName
            );

            $hasActiveFilter = true;
        }

        if ($this->hasOrderCol('order_status')) {
            $activeOrderQuery->whereNotIn(
                'order_status',
                ['cancelled', 'rejected']
            );
        }

        if (
            $hasActiveFilter &&
            $activeOrderQuery->exists()
        ) {
            return back()
                ->withErrors([
                    'shirt_campaign_id' => 'You already have an active order for this campaign. Please track it under My Orders.'
                ])
                ->withInput();
        }

        $quantity = (int) $request->quantity;

        $totalAmount = $shirtPrice * $quantity;

        $intendedPayment = $request->payment_type === 'full'
            ? $totalAmount
            : min(200.00, $totalAmount);

        /*
         * For students, save their actual account department.
         */
        $candidateOrderData = [
            'user_id'           => $user->getKey(),
            'shirt_campaign_id' => $campaign->getKey(),
            'student_name'      => $studentName,
            'department'        => $effectiveDept,
            'year_level'        => trim((string) $request->year_level),
            'section'           => $request->filled('section')
                ? trim((string) $request->section)
                : null,
            'apparel_type'      => $apparelType,
            'shirt_design'      => $designName,
            'size'              => strtoupper(trim((string) $request->size)),
            'quantity'          => $quantity,
            'unit_price'        => $shirtPrice,
            'total_amount'      => $totalAmount,
            'paid_amount'       => 0.00,
            'balance'           => $totalAmount,
            'payment_status'    => 'unpaid',
            'order_status'      => 'submitted',
        ];

        $orderData = [];

        foreach ($candidateOrderData as $column => $value) {
            if ($this->hasOrderCol($column)) {
                $orderData[$column] = $value;
            }
        }

        /** @var Order $order */
        $order = Order::create($orderData);

        // Update saved user preferences when applicable.
        $userUpdates = [];

        if (Schema::hasColumn('users', 'preferred_campaign_id')) {
            $userUpdates['preferred_campaign_id'] = $campaign->getKey();
        }

        if (Schema::hasColumn('users', 'preferred_design')) {
            $userUpdates['preferred_design'] = $designName;
        }

        if (
            Schema::hasColumn('users', 'year_level') &&
            empty($user->year_level)
        ) {
            $userUpdates['year_level'] = trim(
                (string) $request->year_level
            );
        }

        if (
            Schema::hasColumn('users', 'section') &&
            empty($user->section) &&
            $request->filled('section')
        ) {
            $userUpdates['section'] = trim(
                (string) $request->section
            );
        }

        if (!empty($userUpdates)) {
            $user->forceFill($userUpdates)->save();
        }

        // Store payment receipt.
        $imagePath = 'none';

        if ($request->hasFile('proof_image')) {
            $imagePath = $request->file('proof_image')
                ->store('receipts', 'public');
        }

        $candidatePaymentData = [
            'order_id'       => $order->getKey(),
            'amount'         => $intendedPayment,
            'amount_paid'    => $intendedPayment,
            'method'         => $request->payment_method,
            'payment_method' => $request->payment_method,
            'reference_no'   => $request->reference_no,
            'receipt_path'   => $imagePath,
            'proof_image'    => $imagePath,
            'status'         => 'pending_review',
        ];

        $paymentData = [];

        foreach ($candidatePaymentData as $column => $value) {
            if ($this->hasPaymentCol($column)) {
                $paymentData[$column] = $value;
            }
        }

        if (!empty($paymentData)) {
            Payment::create($paymentData);
        }

        return redirect()
            ->route('orders.mine')
            ->with(
                'success',
                'Your order has been submitted and is awaiting payment verification.'
            );
    }

    /**
     * Display student's orders.
     */
    public function myOrders()
    {
        $user = Auth::user();

        $roleLower = strtolower(
            (string) ($user->role ?? '')
        );

        if (
            in_array(
                $roleLower,
                ['admin', 'administrator', 'treasurer'],
                true
            )
        ) {
            return redirect()->route('admin.dashboard');
        }

        $query = Order::with([
            'payments' => function ($q) {
                $q->latest('id');
            }
        ]);

        if ($this->hasOrderCol('user_id') && $user) {

            $query->where('user_id', $user->getKey());

        } elseif ($this->hasOrderCol('student_name') && $user) {

            $query->where('student_name', $user->name);

        } else {

            $query->whereRaw('1 = 0');
        }

        if ($this->hasOrderCol('created_at')) {
            $query->latest();
        } else {
            $query->orderByDesc('id');
        }

        $orders = $query->get();

        return view(
            'orders.my-orders',
            compact('orders', 'user')
        );
    }

    /**
     * FR-16: Allow students to upload a new receipt
     * after rejection or for remaining balances.
     */
    public function uploadReceipt(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        $order = Order::findOrFail($id);

        if (
            $this->hasOrderCol('user_id') &&
            (int) $order->user_id !== (int) $user->getKey()
        ) {
            abort(403, 'Unauthorized order access.');
        }

        $request->validate([
            'proof_image'  => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'amount_paid'  => 'nullable|numeric|min:0.01',
            'reference_no' => 'nullable|string|max:100',
        ]);

        $remainingBalance = max(
            0,
            (float) (
                $order->balance ??
                (
                    (float) ($order->total_amount ?? 0) -
                    (float) ($order->paid_amount ?? 0)
                )
            )
        );

        if ($remainingBalance <= 0.009) {
            return back()
                ->withErrors([
                    'proof_image' => 'This order is already fully paid.'
                ]);
        }

        $amount = $request->filled('amount_paid')
            ? (float) $request->amount_paid
            : $remainingBalance;

        if ($amount > $remainingBalance + 0.009) {
            return back()
                ->withErrors([
                    'amount_paid' => 'The submitted amount cannot exceed the remaining balance.'
                ])
                ->withInput();
        }

        $imagePath = $request->file('proof_image')
            ->store('receipts', 'public');

        $candidatePaymentData = [
            'order_id'         => $order->getKey(),
            'amount'           => $amount,
            'amount_paid'      => $amount,
            'method'           => 'GCash',
            'payment_method'   => 'GCash',
            'reference_no'     => $request->reference_no,
            'receipt_path'     => $imagePath,
            'proof_image'      => $imagePath,
            'status'           => 'pending_review',
            'rejection_remark' => null,
        ];

        $paymentData = [];

        foreach ($candidatePaymentData as $column => $value) {
            if ($this->hasPaymentCol($column)) {
                $paymentData[$column] = $value;
            }
        }

        if (!empty($paymentData)) {
            Payment::create($paymentData);
        }

        return back()->with(
            'success',
            'New GCash receipt uploaded and submitted for verification.'
        );
    }
}
