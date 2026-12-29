<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OrgShirt — Track Your Org Shirt</title>
    <style>
        :root {
            --bg: #f3f6fb;
            --card: #ffffff;
            --ink: #0f172a;
            --muted: #64748b;
            --primary: #4f46e5;
            --primary-2: #7c3aed;
            --border: #e2e8f0;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", system-ui, -apple-system, Arial, sans-serif;
            background: var(--bg);
            color: var(--ink);
            padding: 28px 18px;
        }
        .wrap { max-width: 1080px; margin: 0 auto; }
        .top {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, var(--primary), var(--primary-2));
            color: #fff;
            padding: 24px 28px;
            border-radius: 20px;
            margin-bottom: 20px;
            box-shadow: 0 16px 36px rgba(79, 70, 229, 0.2);
        }
        .top h1 { margin: 0 0 4px; font-size: 24px; }
        .top p { margin: 0; font-size: 13px; opacity: 0.9; }
        .actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .btn {
            display: inline-flex;
            align-items: center;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            border: 0;
            cursor: pointer;
        }
        .btn-light { background: #fff; color: var(--primary); }
        .btn-ghost { background: rgba(255,255,255,0.18); color: #fff; }
        .btn-primary { background: var(--primary); color: #fff; padding: 7px 11px; font-size: 12px; }
        .alert-ok {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: 600;
        }
        .alert-err {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 13px;
            font-weight: 600;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 14px 16px; text-align: left; border-bottom: 1px solid var(--border); vertical-align: top; }
        th { background: #f8fafc; font-size: 12px; text-transform: uppercase; letter-spacing: 0.4px; color: var(--muted); }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .b-unpaid { background: #fef3c7; color: #92400e; }
        .b-partial { background: #dbeafe; color: #1e40af; }
        .b-paid { background: #dcfce7; color: #166534; }
        .remark {
            margin-top: 6px;
            padding: 8px 10px;
            border-radius: 10px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 12px;
        }
        .reupload-box {
            margin-top: 10px;
            padding: 10px;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .reupload-box input[type="file"],
        .reupload-box input[type="text"],
        .reupload-box input[type="number"] {
            font-size: 12px;
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
        }
        .empty { padding: 36px; text-align: center; color: var(--muted); }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="top">
            <div>
                <h1>Track Your Org Shirt</h1>
                <p>Signed in as {{ auth()->user()->name }} ({{ auth()->user()->department ?? 'Student' }})</p>
            </div>
            <div class="actions">
                <a class="btn btn-light" href="{{ route('order.create') }}">Order Portal</a>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button class="btn btn-ghost" type="submit">Log Out</button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="alert-ok">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-err">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card">
            @if ($orders->isEmpty())
                <div class="empty">No orders found for your account yet.</div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Design &amp; Size</th>
                            <th>Totals &amp; Balance</th>
                            <th>Payment Status</th>
                            <th>Order Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            @php
                                $total = (float) ($order->total_amount ?? 0);
                                $paid = (float) ($order->paid_amount ?? 0);
                                $balance = (float) ($order->balance ?? max(0, $total - $paid));
                                $payStatus = strtolower((string) ($order->payment_status ?? ($balance <= 0 ? 'fully_paid' : ($paid > 0 ? 'partially_paid' : 'unpaid'))));
                                $latestPayment = $order->payments->first();
                                $canReupload = ($latestPayment && ($latestPayment->status ?? '') === 'rejected') || $balance > 0.009;
                            @endphp
                            <tr>
                                <td>
                                    <strong>#{{ $order->id }}</strong><br>
                                    <span style="color:var(--muted);font-size:12px;">{{ optional($order->created_at)->format('M d, Y') }}</span>
                                </td>
                                <td>
                                    <strong>{{ $order->shirt_design ?? 'Official Apparel' }}</strong><br>
                                    <span style="color:var(--muted);font-size:13px;">Size: {{ $order->size }} &middot; Qty: {{ $order->quantity }}</span>
                                </td>
                                <td>
                                    Total: <strong>&#8369;{{ number_format($total, 2) }}</strong><br>
                                    Paid: &#8369;{{ number_format($paid, 2) }}<br>
                                    Balance: <strong>&#8369;{{ number_format($balance, 2) }}</strong>
                                </td>
                                <td>
                                    @if ($payStatus === 'fully_paid')
                                        <span class="badge b-paid">Fully Paid</span>
                                    @elseif ($payStatus === 'partially_paid')
                                        <span class="badge b-partial">Partially Paid</span>
                                    @else
                                        <span class="badge b-unpaid">Unpaid</span>
                                    @endif

                                    @if ($latestPayment)
                                        <div style="margin-top:6px;font-size:12px;color:var(--muted);">
                                            Proof: {{ str_replace('_', ' ', $latestPayment->status ?? 'pending_review') }}
                                        </div>
                                        @if (!empty($latestPayment->rejection_remark))
                                            <div class="remark">
                                                <strong>Rejection Remark:</strong> {{ $latestPayment->rejection_remark }}
                                            </div>
                                        @endif
                                    @endif

                                    @if ($canReupload)
                                        <form class="reupload-box" method="POST" action="{{ route('orders.receipt.upload', ['order' => $order->id]) }}" enctype="multipart/form-data">
                                            @csrf
                                            <strong style="font-size:12px;">Upload / Re-upload GCash Receipt</strong>
                                            <input type="file" name="proof_image" accept=".jpg,.jpeg,.png" required>
                                            <input type="number" step="0.01" min="0.01" name="amount_paid" placeholder="Amount (optional, defaults to balance)">
                                            <input type="text" name="reference_no" placeholder="GCash reference no. (optional)">
                                            <button class="btn btn-primary" type="submit">Submit Receipt</button>
                                        </form>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge b-partial">{{ str_replace('_', ' ', ucfirst($order->order_status ?? 'submitted')) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</body>
</html>