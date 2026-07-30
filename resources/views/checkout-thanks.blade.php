<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Payment Received — Genius Credit Boutique</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #000; color: #fff; min-height: 100vh;
            display: flex; align-items: center; justify-content: center; padding: 24px;
        }
        .card {
            max-width: 560px; width: 100%; background: #131313; border: 1px solid #333;
            border-radius: 16px; padding: 44px 36px; text-align: center;
        }
        .tick {
            width: 68px; height: 68px; border-radius: 50%; margin: 0 auto 24px;
            background: rgba(37,211,102,.12); border: 2px solid #25D366;
            display: flex; align-items: center; justify-content: center; font-size: 32px; color: #25D366;
        }
        h1 { font-size: 27px; font-weight: 900; letter-spacing: -0.6px; }
        h1 span { color: #FFEB3B; }
        p.lead { color: #b0b0b0; font-size: 15px; margin-top: 14px; }
        .receipt { text-align: left; background: #000; border: 1px solid #333; border-radius: 10px; padding: 20px; margin: 26px 0; }
        .line { display: flex; justify-content: space-between; padding: 8px 0; font-size: 14px; border-bottom: 1px solid rgba(255,255,255,.06); }
        .line:last-child { border-bottom: 0; }
        .line .k { color: #b0b0b0; }
        .line .v { font-weight: 700; }
        .mono { font-family: ui-monospace, Menlo, monospace; font-size: 13px; }
        .next {
            background: rgba(255,235,59,.07); border: 1px solid rgba(255,235,59,.3);
            border-radius: 10px; padding: 16px; font-size: 13.5px; color: #f0e7a8;
            text-align: left; line-height: 1.65;
        }
        .btn {
            display: inline-block; margin-top: 24px; padding: 14px 28px; background: #FFEB3B;
            color: #000; border-radius: 9px; font-size: 14px; font-weight: 900;
            text-transform: uppercase; letter-spacing: 1px; text-decoration: none;
        }
        .foot { margin-top: 24px; font-size: 13px; color: #666; }
        .foot a { color: #b0b0b0; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <div class="tick">✓</div>
        <h1>Payment <span>Received</span></h1>
        <p class="lead">Thank you. Your payment went through and your file is being opened.</p>

        @if($payment)
            <div class="receipt">
                <div class="line"><span class="k">Plan</span><span class="v">{{ $payment->plan_label }}</span></div>
                <div class="line"><span class="k">Amount</span><span class="v">${{ number_format($payment->amount, 2) }}</span></div>
                <div class="line"><span class="k">Invoice</span><span class="v mono">{{ $payment->invoice_number }}</span></div>
                @if($payment->card_last_four)
                    <div class="line"><span class="k">Card</span><span class="v mono">•••• {{ $payment->card_last_four }}</span></div>
                @endif
                <div class="line"><span class="k">Date</span><span class="v">{{ $payment->created_at->format('M j, Y g:ia') }}</span></div>
            </div>
        @endif

        <div class="next">
            <strong>What happens next:</strong> complete your onboarding form so we can pull your reports and
            start disputes. It takes about five minutes — you'll need your ID and a recent utility bill.
        </div>

        <a href="{{ route('onboarding.show') }}" class="btn">Complete My Onboarding →</a>

        <div class="foot">
            Questions? Call <a href="tel:+17189267806">(718) 926-7806</a><br>
            <a href="{{ url('/') }}">← Back to website</a>
        </div>
    </div>
</body>
</html>
