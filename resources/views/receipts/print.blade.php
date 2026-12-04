<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt {{ $receipt['receipt_no'] }}</title>
    <style>
        @page { 
            size: 80mm auto; 
            margin: 4mm; 
        }
        * { 
            box-sizing: border-box; 
        }
        body { 
            margin: 0; 
            color: #111; 
            font: 12px/1.4 Arial, sans-serif; 
        }
        .receipt { 
            width: 72mm; 
            margin: 0 auto; 
        }
        .center { 
            text-align: center; 
        }
        .muted { 
            color: #444; 
        }
        .store-name { 
            margin: 0; 
            font-size: 18px; 
            line-height: 1.2; 
        }
        .address { 
            margin: 5px 0 0;
            white-space: pre-line; 
        }
        .rule { 
            margin: 10px 0; 
            border: 0; 
            border-top: 1px dashed #555; 
        }
        .row { 
            display: flex; 
            justify-content: space-between; 
            gap: 8px; 
        }
        .items { 
            margin: 0; 
            padding: 0; 
            list-style: none; 
        }
        .item { 
            padding: 5px 0;
        }
        .item-name { 
            font-weight: 600; 
        }
        .item-meta { 
            display: flex; 
            justify-content: space-between; 
            gap: 8px; 
        }
        .totals { 
            display: grid; 
            gap: 4px; 
        }
        .grand-total { 
            margin-top: 5px; 
            font-size: 16px; 
            font-weight: 700; 
        }
        .footer { 
            margin-top: 14px; 
            text-align: center; 
        }
        .no-print { 
            margin: 18px auto; 
            display: flex; 
            justify-content: center; 
            gap: 8px; 
        }
        button { 
            padding: 9px 14px; 
        }
        @media print { 
            .no-print { 
                display: none; 
            } 
        }
    </style>
</head>
<body>
    <main class="receipt">
        <header class="center">
            <h1 class="store-name">{{ $receipt['store']['name'] }}</h1>
            @if ($receipt['store']['address'])
                <p class="address">{{ $receipt['store']['address'] }}</p>
            @endif
            @if ($receipt['store']['operation_started_at'])
                <p class="address muted">Operating since {{ \Illuminate\Support\Carbon::parse($receipt['store']['operation_started_at'])->format('F j, Y') }}</p>
            @endif
        </header>

        <hr class="rule">
        <section aria-label="Transaction information">
            <div class="row"><strong>Receipt</strong><span>{{ $receipt['receipt_no'] }}</span></div>
            <div class="row"><span>Date</span><span>{{ \Illuminate\Support\Carbon::parse($receipt['created_at'])->format('M d, Y h:i A') }}</span></div>
            <div class="row"><span>Cashier</span><span>{{ $receipt['cashier'] ?? '—' }}</span></div>
            @if ($receipt['status'] === \App\Models\Sale::STATUS_VOID)
                <div class="row"><strong>STATUS</strong><strong>VOID</strong></div>
            @endif
        </section>

        <hr class="rule">
        <ul class="items" aria-label="Purchased items">
            @foreach ($receipt['items'] as $item)
                <li class="item">
                    <div class="item-name">{{ $item['name'] }}</div>
                    <div class="item-meta"><span>{{ rtrim(rtrim(number_format($item['quantity'], 3), '0'), '.') }} × {{ \Illuminate\Support\Number::currency($item['unit_price_cents'] / 100, 'PHP', 'en_PH') }}</span><strong>{{ \Illuminate\Support\Number::currency($item['line_total_cents'] / 100, 'PHP', 'en_PH') }}</strong></div>
                </li>
            @endforeach
        </ul>

        <hr class="rule">
        <section class="totals" aria-label="Totals">
            <div class="row"><span>Subtotal</span><span>{{ \Illuminate\Support\Number::currency($receipt['subtotal_cents'] / 100, 'PHP', 'en_PH') }}</span></div>
            @if ($receipt['discount_total_cents'] > 0)
                <div class="row"><span>Discount</span><span>-{{ \Illuminate\Support\Number::currency($receipt['discount_total_cents'] / 100, 'PHP', 'en_PH') }}</span></div>
            @endif
            <div class="row"><span>Tax</span><span>{{ \Illuminate\Support\Number::currency($receipt['tax_total_cents'] / 100, 'PHP', 'en_PH') }}</span></div>
            <div class="row grand-total"><span>Total</span><span>{{ \Illuminate\Support\Number::currency($receipt['total_cents'] / 100, 'PHP', 'en_PH') }}</span></div>
        </section>

        <hr class="rule">
        <section aria-label="Payments">
            @foreach ($receipt['payments'] as $payment)
                <div class="row"><span>{{ $payment['method'] }}</span><span>{{ \Illuminate\Support\Number::currency($payment['amount_cents'] / 100, 'PHP', 'en_PH') }}</span></div>
            @endforeach
            <div class="row"><span>Cash received</span><span>{{ \Illuminate\Support\Number::currency($receipt['tendered_cents'] / 100, 'PHP', 'en_PH') }}</span></div>
            <div class="row"><span>Change</span><span>{{ \Illuminate\Support\Number::currency($receipt['change_due_cents'] / 100, 'PHP', 'en_PH') }}</span></div>
        </section>

        <footer class="footer">Thank you for your purchase!</footer>
    </main>
    <div class="no-print">
        <button type="button" onclick="window.print()">Print receipt</button>
        <button type="button" onclick="window.close()">Close</button>
    </div>
    <script>window.addEventListener('load', () => window.print());</script>
</body>
</html>
