<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Received — Genius Credit Boutique</title>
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
        .ref { background: #000; border: 1px solid #333; border-radius: 10px; padding: 18px; margin: 26px 0; }
        .ref-label { font-size: 10.5px; text-transform: uppercase; letter-spacing: 1.4px; color: #b0b0b0; font-weight: 700; }
        .ref-value { font-family: ui-monospace, Menlo, monospace; font-size: 20px; font-weight: 800; color: #FFEB3B; margin-top: 6px; }
        .ref-plan { font-size: 13px; color: #b0b0b0; margin-top: 10px; }
        .steps { text-align: left; margin-top: 8px; }
        .step { display: flex; gap: 13px; padding: 11px 0; font-size: 14px; color: #b0b0b0; line-height: 1.6; }
        .step-n {
            flex-shrink: 0; width: 24px; height: 24px; border-radius: 50%;
            background: rgba(255,235,59,.12); border: 1px solid rgba(255,235,59,.4);
            color: #FFEB3B; font-size: 12px; font-weight: 800;
            display: flex; align-items: center; justify-content: center;
        }
        .foot { margin-top: 28px; font-size: 13px; color: #666; }
        .foot a { color: #b0b0b0; text-decoration: none; }
        .foot a:hover { color: #FFEB3B; }
    </style>
</head>
<body>
    <div class="card">
        <div class="tick">✓</div>
        <h1>Report <span>Received</span></h1>
        <p class="lead">Your credit report is in and queued for review by a GCB advisor.</p>

        @if($reference)
            <div class="ref">
                <div class="ref-label">Your Reference</div>
                <div class="ref-value">{{ $reference }}</div>
                @if($plan)<div class="ref-plan">{{ $plan }}</div>@endif
            </div>
        @endif

        <div class="steps">
            <div class="step"><span class="step-n">1</span><span>An advisor reads your report in full — not a scan, an actual review.</span></div>
            <div class="step"><span class="step-n">2</span><span>We identify what's realistically removable and what isn't.</span></div>
            <div class="step"><span class="step-n">3</span><span>You get a plan and a straight answer on price, with no obligation.</span></div>
        </div>

        <div class="foot">
            Questions? Call <a href="tel:+17189267806">(718) 926-7806</a><br>
            <a href="{{ url('/') }}">← Back to website</a>
        </div>
    </div>
</body>
</html>
