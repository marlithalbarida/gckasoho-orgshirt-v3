<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\ShirtCampaign;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    private function currentRole(): string
    {
        return strtolower(trim((string) (Auth::user()->role ?? '')));
    }

    private function isAdmin(): bool
    {
        return in_array($this->currentRole(), ['admin', 'administrator'], true);
    }

    private function isStaff(): bool
    {
        return in_array($this->currentRole(), ['admin', 'administrator', 'treasurer'], true);
    }

    private function ensureStaff(): void
    {
        if (!Auth::check() || !$this->isStaff()) {
            abort(403, 'Unauthorized access.');
        }
    }

    private function ensureAdmin(): void
    {
        if (!Auth::check() || !$this->isAdmin()) {
            abort(403, 'Administrator privileges required.');
        }
    }

    public function index(Request $request)
    {
        $this->ensureStaff();

        $ordersQuery = Order::with(['payments' => function ($q) {
            $q->orderByDesc('id');
        }]);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $ordersQuery->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                    ->orWhere('shirt_design', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && Schema::hasColumn('orders', 'order_status')) {
            $ordersQuery->where('order_status', $request->input('status'));
        }

        if ($request->filled('payment_status') && Schema::hasColumn('orders', 'payment_status')) {
            $ordersQuery->where('payment_status', $request->input('payment_status'));
        }

        if ($request->filled('campaign_id')) {
            $campaign = ShirtCampaign::find($request->input('campaign_id'));
            if ($campaign) {
                if (Schema::hasColumn('orders', 'shirt_campaign_id')) {
                    $ordersQuery->where('shirt_campaign_id', $campaign->getKey());
                } else {
                    $ordersQuery->where('shirt_design', $campaign->title);
                }
            }
        }

        $orders = Schema::hasColumn('orders', 'created_at')
            ? $ordersQuery->latest()->get()
            : $ordersQuery->orderByDesc('id')->get();

        $allOrders = Order::with('payments')->get();

        // FR-27 & FR-28: Totals from verified payments / balances
        $totalOrders = $allOrders->count();
        $totalCollected = (float) $allOrders->sum(fn ($o) => (float) ($o->paid_amount ?? 0));
        $totalUnpaidBalance = (float) $allOrders->sum(function ($o) {
            if (Schema::hasColumn('orders', 'balance') && $o->balance !== null) {
                return max(0, (float) $o->balance);
            }
            return max(0, (float) ($o->total_amount ?? 0) - (float) ($o->paid_amount ?? 0));
        });

        $pendingPaymentsCount = Payment::where('status', 'pending_review')->count();

        // FR-29: Strict size summary tally for the selected campaign only
        $tallyQuery = Order::query();
        if ($request->filled('campaign_id')) {
            $campaign = ShirtCampaign::find($request->input('campaign_id'));
            if ($campaign) {
                if (Schema::hasColumn('orders', 'shirt_campaign_id')) {
                    $tallyQuery->where('shirt_campaign_id', $campaign->getKey());
                } else {
                    $tallyQuery->where('shirt_design', $campaign->title);
                }
            }
        }

        $sizeTallies = $tallyQuery
            ->select('size', DB::raw('COALESCE(SUM(quantity), 0) as total_qty'))
            ->groupBy('size')
            ->orderBy('size')
            ->get();

        $campaigns = Schema::hasColumn('shirt_campaigns', 'created_at')
            ? ShirtCampaign::latest()->get()
            : ShirtCampaign::orderByDesc('id')->get();

        $registeredStudents = User::orderByDesc('id')->get()->map(function ($u) use ($allOrders) {
            $orderMatch = $allOrders->first(function ($o) use ($u) {
                if (Schema::hasColumn('orders', 'user_id') && !empty($o->user_id)) {
                    return (int) $o->user_id === (int) $u->id;
                }
                return strcasecmp((string) $o->student_name, (string) $u->name) === 0;
            });

            $u->display_preferred_design = $orderMatch->shirt_design
                ?? ($u->preferred_design ?? 'Not selected yet');

            return $u;
        });

        return view('admin.dashboard', compact(
            'orders',
            'totalOrders',
            'totalCollected',
            'totalUnpaidBalance',
            'pendingPaymentsCount',
            'sizeTallies',
            'campaigns',
            'registeredStudents'
        ));
    }

    private function recalculateOrderBalances(Order $order): void
    {
        $hasAmountPaid = Schema::hasColumn('payments', 'amount_paid');
        $hasAmount     = Schema::hasColumn('payments', 'amount');

        if ($hasAmountPaid && $hasAmount) {
            $expr = 'COALESCE(amount_paid, amount, 0)';
        } elseif ($hasAmountPaid) {
            $expr = 'COALESCE(amount_paid, 0)';
        } elseif ($hasAmount) {
            $expr = 'COALESCE(amount, 0)';
        } else {
            $expr = '0';
        }

        $verifiedTotal = (float) Payment::where('order_id', $order->getKey())
            ->where('status', 'approved')
            ->sum(DB::raw($expr));

        $orderTotal = (float) ($order->total_amount ?? 0);
        $balance = max(0, $orderTotal - $verifiedTotal);

        if ($orderTotal > 0 && $balance <= 0.009) {
            $paymentStatus = 'fully_paid';
            $balance = 0.00;
        } elseif ($verifiedTotal > 0) {
            $paymentStatus = 'partially_paid';
        } else {
            $paymentStatus = 'unpaid';
        }

        $updates = [];
        if (Schema::hasColumn('orders', 'paid_amount')) {
            $updates['paid_amount'] = $verifiedTotal;
        }
        if (Schema::hasColumn('orders', 'balance')) {
            $updates['balance'] = $balance;
        }
        if (Schema::hasColumn('orders', 'payment_status')) {
            $updates['payment_status'] = $paymentStatus;
        }

        if (!empty($updates)) {
            $order->forceFill($updates)->save();
        }
    }

    public function approvePayment($id)
    {
        $this->ensureStaff();

        $payment = Payment::find($id);
        if ($payment) {
            $order = Order::findOrFail($payment->order_id);
        } else {
            $order = Order::findOrFail($id);
            $payment = Payment::where('order_id', $order->getKey())
                ->orderByDesc('id')
                ->first();
        }

        if ($payment) {
            $updates = ['status' => 'approved'];
            if (Schema::hasColumn('payments', 'rejection_remark')) {
                $updates['rejection_remark'] = null;
            }
            $payment->forceFill($updates)->save();
        }

        $this->recalculateOrderBalances($order);

        return back()->with('success', 'Payment proof verified and order balance updated.');
    }

    public function rejectPayment(Request $request, $id)
    {
        $this->ensureStaff();

        $request->validate([
            'rejection_remark' => 'required|string|max:500',
        ]);

        $payment = Payment::find($id);
        if ($payment) {
            $order = Order::findOrFail($payment->order_id);
        } else {
            $order = Order::findOrFail($id);
            $payment = Payment::where('order_id', $order->getKey())
                ->orderByDesc('id')
                ->first();
        }

        if ($payment) {
            $updates = ['status' => 'rejected'];
            if (Schema::hasColumn('payments', 'rejection_remark')) {
                $updates['rejection_remark'] = trim($request->input('rejection_remark'));
            }
            $payment->forceFill($updates)->save();
        }

        $this->recalculateOrderBalances($order);

        return back()->with('success', 'Payment proof rejected with remark.');
    }

    public function recordPayment(Request $request, $id)
    {
        $this->ensureStaff();

        $validated = $request->validate([
            'amount_paid'    => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|in:Cash,GCash',
            'reference_no'   => 'nullable|string|max:100',
        ]);

        $order = Order::findOrFail($id);

        $candidate = [
            'order_id'       => $order->getKey(),
            'amount'         => (float) $validated['amount_paid'],
            'amount_paid'    => (float) $validated['amount_paid'],
            'method'         => $validated['payment_method'],
            'payment_method' => $validated['payment_method'],
            'reference_no'   => $validated['reference_no'] ?? null,
            'receipt_path'   => $validated['payment_method'] === 'Cash' ? 'cash_payment.png' : 'none',
            'proof_image'    => $validated['payment_method'] === 'Cash' ? 'cash_payment.png' : 'none',
            'status'         => 'approved',
        ];

        $data = [];
        foreach ($candidate as $col => $val) {
            if (Schema::hasColumn('payments', $col)) {
                $data[$col] = $val;
            }
        }

        Payment::create($data);
        $this->recalculateOrderBalances($order);

        return back()->with('success', 'Payment recorded and verified.');
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $this->ensureStaff();

        $request->validate([
            'order_status' => 'required|string|in:submitted,confirmed,ready_for_pickup,released',
        ]);

        $order = Order::findOrFail($id);
        if (Schema::hasColumn('orders', 'order_status')) {
            $order->forceFill(['order_status' => $request->input('order_status')])->save();
        }

        return back()->with('success', 'Order status updated.');
    }

    public function destroyOrder($id)
    {
        $this->ensureAdmin();

        $order = Order::with('payments')->findOrFail($id);

        $hasVerifiedPayment = $order->payments->where('status', 'approved')->isNotEmpty()
            || ((float) ($order->paid_amount ?? 0)) > 0;

        if ($hasVerifiedPayment) {
            return back()->withErrors([
                'order' => 'BR-07: Orders with verified payments cannot be deleted.',
            ]);
        }

        Payment::where('order_id', $order->getKey())->delete();
        $order->delete();

        return back()->with('success', 'Order record deleted.');
    }

    public function storeCampaign(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'departments'     => 'nullable|string|max:255',
            'price'           => 'required|numeric|min:1',
            'available_sizes' => 'nullable|string|max:255',
            'deadline'        => 'nullable|date',
            'design_image'    => 'nullable|image|max:4096',
            'image_path'      => 'nullable|string|max:255',
        ]);

        $departmentsRaw = trim((string) ($validated['departments'] ?? ''));
        $departmentsClean = $departmentsRaw !== ''
            ? implode(',', array_filter(array_map('trim', explode(',', $departmentsRaw))))
            : null;

        $imagePath = $validated['image_path'] ?? 'images/design1.jpg';
        if ($request->hasFile('design_image')) {
            $storedPath = $request->file('design_image')->store('campaigns', 'public');
            $imagePath = 'storage/' . ltrim($storedPath, '/');
        }

        $sizesRaw = trim((string) ($validated['available_sizes'] ?? ''));

        $candidate = [
            'title'           => $validated['title'],
            'departments'     => $departmentsClean,
            'department'      => $departmentsClean ? explode(',', $departmentsClean)[0] : null,
            'price'           => (float) $validated['price'],
            'available_sizes' => $sizesRaw !== '' ? $sizesRaw : 'XS,S,M,L,XL,2XL',
            'deadline'        => $validated['deadline'] ?? null,
            'image_path'      => $imagePath,
            'is_active'       => 1,
        ];

        $data = [];
        foreach ($candidate as $col => $val) {
            if (Schema::hasColumn('shirt_campaigns', $col)) {
                $data[$col] = $val;
            }
        }

        ShirtCampaign::create($data);

        return back()->with('success', 'Campaign created.');
    }

    public function toggleCampaign($id)
    {
        $this->ensureAdmin();

        $campaign = ShirtCampaign::findOrFail($id);
        if (Schema::hasColumn('shirt_campaigns', 'is_active')) {
            $campaign->forceFill(['is_active' => !((bool) $campaign->is_active)])->save();
        }

        return back()->with('success', 'Campaign status updated.');
    }

    public function destroyCampaign($id)
    {
        $this->ensureAdmin();

        ShirtCampaign::findOrFail($id)->delete();

        return back()->with('success', 'Campaign removed.');
    }

    public function storeUser(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'username'   => 'required|string|max:100|alpha_dash|unique:users,username',
            'email'      => 'nullable|email|max:255|unique:users,email',
            'role'       => 'required|string|in:Administrator,Treasurer,Student',
            'department' => 'nullable|string|max:100',
            'password'   => 'required|string|min:6',
        ]);

        $emailValue = $validated['email'] ?? ($validated['username'] . '@orgshirt.local');

        $candidate = [
            'name'                  => $validated['name'],
            'username'              => $validated['username'],
            'email'                 => $emailValue,
            'role'                  => $validated['role'],
            'department'            => $validated['department'] ?? null,
            'password'              => Hash::make($validated['password']),
            'is_active'             => 1,
            'failed_login_attempts' => 0,
            'locked_until'          => null,
        ];

        $data = [];
        foreach ($candidate as $col => $val) {
            if (Schema::hasColumn('users', $col)) {
                $data[$col] = $val;
            }
        }

        User::create($data);

        return back()->with('success', "Account created for {$validated['username']} ({$validated['role']}).");
    }

    public function toggleUserActive($id)
    {
        $this->ensureAdmin();

        $user = User::findOrFail($id);
        if (Schema::hasColumn('users', 'is_active')) {
            $next = ((int) ($user->is_active ?? 1)) === 1 ? 0 : 1;
            $user->forceFill(['is_active' => $next])->save();
        }

        return back()->with('success', 'User account status updated.');
    }

    public function resetUserPassword(Request $request, $id)
    {
        $this->ensureAdmin();

        $request->validate([
            'temporary_password' => 'required|string|min:6|max:100',
        ]);

        $user = User::findOrFail($id);
        $temp = (string) $request->input('temporary_password');

        $updates = ['password' => Hash::make($temp)];
        if (Schema::hasColumn('users', 'failed_login_attempts')) {
            $updates['failed_login_attempts'] = 0;
        }
        if (Schema::hasColumn('users', 'locked_until')) {
            $updates['locked_until'] = null;
        }

        $user->forceFill($updates)->save();

        return back()->with('temp_password_info', "Temporary password for {$user->name}: {$temp}");
    }

    public function exportCsv()
    {
        $this->ensureStaff();

        $orders = Order::orderByDesc('id')->get();
        $filename = 'orgshirt_orders_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Student Name', 'Department', 'Design', 'Size', 'Qty', 'Total', 'Paid', 'Balance', 'Payment Status', 'Order Status']);
            foreach ($orders as $o) {
                fputcsv($handle, [
                    $o->id,
                    $o->student_name,
                    $o->department,
                    $o->shirt_design,
                    $o->size,
                    $o->quantity,
                    $o->total_amount,
                    $o->paid_amount,
                    $o->balance,
                    $o->payment_status,
                    $o->order_status,
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}