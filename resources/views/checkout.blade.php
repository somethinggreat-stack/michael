<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Secure Checkout — {{ $plan['label'] }} — Genius Credit Boutique</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --black:    #000000;
            --panel:    #0e0e0e;
            --panel-2:  #141414;
            --field:    #060606;
            --yellow:   #FFEB3B;
            --red:      #E53935;
            --green:    #25D366;
            --white:    #ffffff;
            --gray:     #9a9a9a;
            --gray-dim: #6b6b6b;
            --border:   #262626;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--black);
            color: var(--white);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* ── Ambient background, same language as the marketing pages ── */
        .bg { position: fixed; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
        .bg::before {
            content: ''; position: absolute; inset: -50%;
            background:
                radial-gradient(circle at 22% 18%, rgba(255,235,59,.07) 0%, transparent 42%),
                radial-gradient(circle at 78% 82%, rgba(229,57,53,.06) 0%, transparent 42%);
            animation: drift 26s ease-in-out infinite alternate;
        }
        .bg::after {
            content: ''; position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,235,59,.022) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,235,59,.022) 1px, transparent 1px);
            background-size: 64px 64px;
            mask-image: radial-gradient(ellipse at 50% 0%, #000 0%, transparent 72%);
            -webkit-mask-image: radial-gradient(ellipse at 50% 0%, #000 0%, transparent 72%);
        }
        @keyframes drift {
            0%   { transform: translate(0,0) scale(1); }
            100% { transform: translate(-3%, 3%) scale(1.08); }
        }

        .shell { position: relative; z-index: 1; max-width: 1120px; margin: 0 auto; padding: 34px 20px 70px; }

        /* ── Top bar ── */
        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            gap: 20px; padding-bottom: 26px; margin-bottom: 34px;
            border-bottom: 1px solid var(--border);
        }
        .brand { font-size: 17px; font-weight: 900; color: var(--red); letter-spacing: -0.3px; }
        .brand span { color: var(--white); }
        .secure-pill {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 7px 14px; border-radius: 100px;
            background: rgba(37,211,102,.08); border: 1px solid rgba(37,211,102,.28);
            color: var(--green); font-size: 11.5px; font-weight: 700;
            letter-spacing: .4px; white-space: nowrap;
        }
        .secure-pill svg { width: 13px; height: 13px; }

        /* ── Heading ── */
        .head { margin-bottom: 34px; }
        .eyebrow {
            font-size: 11px; font-weight: 800; letter-spacing: 2.4px;
            text-transform: uppercase; color: var(--yellow); margin-bottom: 12px;
        }
        .head h1 { font-size: 40px; font-weight: 900; letter-spacing: -1.4px; line-height: 1.06; }
        .head p { color: var(--gray); font-size: 15px; margin-top: 12px; max-width: 520px; }

        /* ── Layout ── */
        .grid { display: grid; grid-template-columns: 1fr 400px; gap: 26px; align-items: start; }

        /* ── Cards ── */
        .card {
            background: linear-gradient(160deg, var(--panel-2) 0%, var(--panel) 100%);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 30px;
            margin-bottom: 22px;
            position: relative;
        }

        .card-head { display: flex; align-items: center; gap: 14px; margin-bottom: 26px; }
        .step-badge {
            flex-shrink: 0; width: 32px; height: 32px; border-radius: 10px;
            background: rgba(255,235,59,.1); border: 1px solid rgba(255,235,59,.34);
            color: var(--yellow); font-size: 13.5px; font-weight: 900;
            display: flex; align-items: center; justify-content: center;
        }
        .card-title { font-size: 16.5px; font-weight: 800; letter-spacing: -.2px; }
        .card-sub { font-size: 12.5px; color: var(--gray-dim); margin-top: 1px; }

        /* ── Fields ── */
        .row { display: grid; gap: 16px; }
        .row-2 { grid-template-columns: 1fr 1fr; }
        .row-3 { grid-template-columns: 2fr 1fr 1fr; }
        .field { margin-bottom: 16px; position: relative; }
        .field:last-child { margin-bottom: 0; }

        label {
            display: block; font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1.1px;
            color: var(--gray); margin-bottom: 7px;
        }
        label .req { color: var(--red); }

        input[type=text], input[type=email], input[type=tel], select {
            width: 100%; padding: 14px 15px;
            background: var(--field); border: 1px solid var(--border);
            border-radius: 11px; color: var(--white);
            font-family: inherit; font-size: 15px; font-weight: 500;
            outline: none; transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
        }
        input::placeholder { color: #4a4a4a; }
        input:focus, select:focus {
            border-color: var(--yellow);
            background: #0a0a0a;
            box-shadow: 0 0 0 4px rgba(255,235,59,.09);
        }
        select { cursor: pointer; appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M2 4l4 4 4-4' stroke='%239a9a9a' stroke-width='1.6' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 15px center; padding-right: 38px;
        }

        /* Green tick when a field is filled and valid */
        .field.ok input { border-color: rgba(37,211,102,.4); }
        .field.ok::after {
            content: ''; position: absolute; right: 14px; top: 38px;
            width: 15px; height: 15px; border-radius: 50%;
            background: var(--green) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 12 12'%3E%3Cpath d='M2.5 6.2l2.3 2.3 4.7-5' stroke='%23000' stroke-width='2' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") center/9px no-repeat;
            pointer-events: none;
        }
        .field.ok.has-select::after { right: 36px; }

        /* ── Card row with brand marks ── */
        .card-brands { display: flex; gap: 6px; margin-left: auto; }
        .brand-mark {
            padding: 4px 8px; border-radius: 5px; font-size: 9.5px; font-weight: 900;
            letter-spacing: .5px; background: rgba(255,255,255,.05);
            color: #555; border: 1px solid rgba(255,255,255,.07);
            transition: all .2s ease; text-transform: uppercase;
        }
        .brand-mark.on { background: var(--white); color: #000; border-color: var(--white); }

        .cvv-hint {
            font-size: 11.5px; color: var(--gray-dim); margin-top: 7px;
        }

        /* ── Summary ── */
        .summary { position: sticky; top: 26px; }
        .summary-card {
            background: linear-gradient(160deg, #171717 0%, #0d0d0d 100%);
            border: 1px solid #2e2e2e; border-radius: 18px;
            overflow: hidden; position: relative;
        }
        .summary-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, var(--yellow), #ffb300, var(--red));
        }
        .summary-body { padding: 28px; }
        .summary-label {
            font-size: 10.5px; font-weight: 800; text-transform: uppercase;
            letter-spacing: 1.8px; color: var(--gray-dim); margin-bottom: 16px;
        }
        .plan-name { font-size: 25px; font-weight: 900; letter-spacing: -.7px; line-height: 1.15; }
        .plan-tag { font-size: 13.5px; color: var(--gray); margin-top: 8px; }

        .price-block {
            margin: 24px 0 20px; padding: 20px 0;
            border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);
        }
        .price-row { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; }
        .price-row + .price-row { margin-top: 14px; }
        .price-key { font-size: 13.5px; color: var(--gray); }
        .price-big {
            font-size: 38px; font-weight: 900; color: var(--yellow);
            letter-spacing: -1.6px; line-height: 1;
        }
        .price-mo { font-size: 17px; font-weight: 800; }

        .features { list-style: none; margin-bottom: 22px; }
        .features li {
            display: flex; gap: 10px; align-items: flex-start;
            font-size: 13.5px; color: var(--gray); padding: 6px 0;
        }
        .features svg { flex-shrink: 0; width: 15px; height: 15px; margin-top: 3px; }

        .recurring-note {
            background: rgba(255,235,59,.05); border: 1px solid rgba(255,235,59,.22);
            border-radius: 11px; padding: 14px 16px; margin-bottom: 20px;
            font-size: 12.5px; color: #ded4a0; line-height: 1.65;
        }
        .recurring-note strong { color: var(--yellow); }

        .consent { display: flex; gap: 12px; align-items: flex-start; margin-bottom: 20px; cursor: pointer; }
        .consent input {
            width: 19px; height: 19px; margin-top: 1px; flex-shrink: 0;
            accent-color: var(--yellow); cursor: pointer;
        }
        .consent span { font-size: 12.5px; color: var(--gray); line-height: 1.6; }

        .pay-btn {
            width: 100%; padding: 19px; border: 0; border-radius: 13px;
            background: linear-gradient(135deg, var(--yellow) 0%, #ffc400 100%);
            color: #000; font-family: inherit; font-size: 15.5px; font-weight: 900;
            letter-spacing: .6px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            box-shadow: 0 10px 30px rgba(255,235,59,.16);
            transition: transform .16s ease, box-shadow .16s ease, opacity .16s ease;
        }
        .pay-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 16px 40px rgba(255,235,59,.26);
        }
        .pay-btn:active:not(:disabled) { transform: translateY(0); }
        .pay-btn:disabled { opacity: .5; cursor: not-allowed; box-shadow: none; }
        .pay-btn svg { width: 16px; height: 16px; }

        .spinner {
            width: 16px; height: 16px; border-radius: 50%;
            border: 2px solid rgba(0,0,0,.25); border-top-color: #000;
            animation: spin .7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .trust {
            display: flex; align-items: center; justify-content: center;
            gap: 16px; flex-wrap: wrap; margin-top: 18px;
            padding-top: 18px; border-top: 1px solid var(--border);
        }
        .trust-item {
            display: flex; align-items: center; gap: 6px;
            font-size: 11px; color: var(--gray-dim); font-weight: 600;
        }
        .trust-item svg { width: 12px; height: 12px; }

        /* ── Alert ── */
        .alert {
            padding: 15px 18px; border-radius: 12px; font-size: 13.5px; font-weight: 600;
            margin-bottom: 22px; border: 1px solid; display: none;
            background: rgba(229,57,53,.09); border-color: rgba(229,57,53,.4); color: #ff9b96;
        }
        .alert.show { display: block; animation: shake .4s ease; }
        @keyframes shake {
            0%,100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .backlink {
            display: inline-flex; align-items: center; gap: 7px; margin-top: 30px;
            font-size: 13px; color: var(--gray-dim); text-decoration: none; font-weight: 600;
        }
        .backlink:hover { color: var(--yellow); }

        @media (max-width: 940px) {
            .grid { grid-template-columns: 1fr; }
            .summary { position: static; order: -1; }
            .head h1 { font-size: 30px; }
        }
        @media (max-width: 560px) {
            .row-2, .row-3 { grid-template-columns: 1fr; }
            .card, .summary-body { padding: 22px 18px; }
            .shell { padding: 24px 14px 50px; }
            .head h1 { font-size: 26px; }
            .price-big { font-size: 32px; }
            .topbar { flex-direction: column; align-items: flex-start; gap: 12px; }
        }
    </style>
</head>
<body>
<div class="bg"></div>

<div class="shell">

    <div class="topbar">
        <div class="brand">GENIUS <span>CREDIT BOUTIQUE</span></div>
        <div class="secure-pill">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                <rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 018 0v3"/>
            </svg>
            SECURE CHECKOUT
        </div>
    </div>

    <div class="head">
        <div class="eyebrow">Step 2 of 3 &middot; Payment</div>
        <h1>Complete your order</h1>
        <p>You're moments away from starting. Your details are encrypted in transit and your payment is processed by Authorize.Net.</p>
    </div>

    <div class="alert" id="errorBox"></div>

    @if(empty($clientKey) || empty($apiLoginId))
        <div class="alert show">
            Card payments are not switched on yet. Please call
            <a href="tel:+17189267806" style="color:inherit; text-decoration:underline">(718) 926-7806</a>
            to complete your order.
        </div>
    @endif

    <form id="paymentForm" novalidate>
        <div class="grid">

            {{-- ══ Left ══ --}}
            <div>
                <div class="card">
                    <div class="card-head">
                        <div class="step-badge">1</div>
                        <div>
                            <div class="card-title">Your Information</div>
                            <div class="card-sub">Must match your card's billing details</div>
                        </div>
                    </div>

                    <div class="row row-2">
                        <div class="field">
                            <label for="first_name">First Name <span class="req">*</span></label>
                            <input type="text" id="first_name" name="first_name" autocomplete="given-name" required>
                        </div>
                        <div class="field">
                            <label for="last_name">Last Name <span class="req">*</span></label>
                            <input type="text" id="last_name" name="last_name" autocomplete="family-name" required>
                        </div>
                    </div>

                    <div class="row row-2">
                        <div class="field">
                            <label for="email">Email Address <span class="req">*</span></label>
                            <input type="email" id="email" name="email" autocomplete="email" placeholder="you@email.com" required>
                        </div>
                        <div class="field">
                            <label for="phone">Phone Number <span class="req">*</span></label>
                            <input type="tel" id="phone" name="phone" autocomplete="tel" placeholder="(555) 555-5555" required>
                        </div>
                    </div>

                    <div class="field">
                        <label for="address">Billing Address <span class="req">*</span></label>
                        <input type="text" id="address" name="address" autocomplete="street-address" required>
                    </div>

                    <div class="row row-3">
                        <div class="field">
                            <label for="city">City <span class="req">*</span></label>
                            <input type="text" id="city" name="city" autocomplete="address-level2" required>
                        </div>
                        <div class="field">
                            <label for="state">State <span class="req">*</span></label>
                            <input type="text" id="state" name="state" maxlength="10" autocomplete="address-level1" placeholder="NY" required>
                        </div>
                        <div class="field">
                            <label for="zip">ZIP <span class="req">*</span></label>
                            <input type="text" id="zip" name="zip" inputmode="numeric" autocomplete="postal-code" required>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-head">
                        <div class="step-badge">2</div>
                        <div>
                            <div class="card-title">Payment Details</div>
                            <div class="card-sub">Processed by Authorize.Net</div>
                        </div>
                        <div class="card-brands">
                            <span class="brand-mark" data-brand="visa">Visa</span>
                            <span class="brand-mark" data-brand="mastercard">MC</span>
                            <span class="brand-mark" data-brand="amex">Amex</span>
                            <span class="brand-mark" data-brand="discover">Disc</span>
                        </div>
                    </div>

                    {{-- No name attributes: Accept.js reads these and swaps them
                         for a one-time token in the browser. --}}
                    <div class="field">
                        <label for="cardNumber">Card Number <span class="req">*</span></label>
                        <input type="text" id="cardNumber" inputmode="numeric" autocomplete="cc-number"
                               placeholder="1234 5678 9012 3456" maxlength="23" required>
                    </div>

                    <div class="row row-3">
                        <div class="field has-select">
                            <label for="expMonth">Exp. Month <span class="req">*</span></label>
                            <select id="expMonth" required>
                                <option value="">MM</option>
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ sprintf('%02d', $m) }}">{{ sprintf('%02d', $m) }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="field has-select">
                            <label for="expYear">Exp. Year <span class="req">*</span></label>
                            <select id="expYear" required>
                                <option value="">YYYY</option>
                                @for($y = (int) date('Y'); $y <= (int) date('Y') + 15; $y++)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="field">
                            <label for="cardCode">CVV <span class="req">*</span></label>
                            <input type="text" id="cardCode" inputmode="numeric" autocomplete="cc-csc"
                                   maxlength="4" placeholder="123" required>
                        </div>
                    </div>

                    <div class="cvv-hint">The 3 digits on the back of your card &mdash; 4 on the front for American Express.</div>
                </div>
            </div>

            {{-- ══ Right ══ --}}
            <div class="summary">
                <div class="summary-card">
                    <div class="summary-body">
                        <div class="summary-label">Order Summary</div>

                        <div class="plan-name">{{ $plan['label'] }}</div>
                        <div class="plan-tag">{{ $plan['tagline'] }}</div>

                        <div class="price-block">
                            <div class="price-row">
                                <span class="price-key">
                                    {{ !empty($plan['recurring']) ? 'Setup fee today' : 'Total today' }}
                                </span>
                                <span class="price-big">${{ number_format((float) $plan['amount'], 2) }}</span>
                            </div>

                            @if(!empty($plan['recurring']))
                                <div class="price-row">
                                    <span class="price-key">Then monthly</span>
                                    <span class="price-mo">${{ number_format((float) $plan['recurring'], 2) }}/mo</span>
                                </div>
                            @endif
                        </div>

                        @if(!empty($plan['features']))
                            <ul class="features">
                                @foreach($plan['features'] as $f)
                                    <li>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="#25D366" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"/>
                                        </svg>
                                        <span>{{ $f }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @if(!empty($plan['recurring']))
                            <div class="recurring-note">
                                You're charged <strong>${{ number_format((float) $plan['amount'], 2) }}</strong> today.
                                Monthly billing of <strong>${{ number_format((float) $plan['recurring'], 2) }}</strong>
                                starts in 30 days and
                                @if(!empty($plan['recurring_occurrences']))
                                    runs for {{ $plan['recurring_occurrences'] }} payments.
                                @else
                                    continues until you cancel. Cancel any time.
                                @endif
                            </div>
                        @endif

                        <label class="consent" for="agree_terms">
                            <input type="checkbox" id="agree_terms" name="agree_terms" value="1" required>
                            <span>
                                I authorize Genius Credit Boutique to charge my card
                                ${{ number_format((float) $plan['amount'], 2) }}
                                @if(!empty($plan['recurring'])) today and ${{ number_format((float) $plan['recurring'], 2) }} monthly thereafter, @endif
                                and I agree to the service terms.
                            </span>
                        </label>

                        <button type="submit" class="pay-btn" id="payBtn"
                            @disabled(empty($clientKey) || empty($apiLoginId))>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 018 0v3"/>
                            </svg>
                            <span id="payBtnText">Pay ${{ number_format((float) $plan['amount'], 2) }}</span>
                        </button>

                        <div class="trust">
                            <span class="trust-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="#25D366" stroke-width="2.5"><path d="M12 2l8 4v6c0 5-3.4 9.3-8 10-4.6-.7-8-5-8-10V6z"/></svg>
                                Authorize.Net
                            </span>
                            <span class="trust-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="#25D366" stroke-width="2.5"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 018 0v3"/></svg>
                                256-bit SSL
                            </span>
                            <span class="trust-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="#25D366" stroke-width="2.5"><circle cx="12" cy="12" r="9"/><polyline points="8 12 11 15 16 9"/></svg>
                                No hidden fees
                            </span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('services') }}" class="backlink">← Back to programs</a>
            </div>
        </div>
    </form>
</div>

<script src="https://js.authorize.net/v1/Accept.js" charset="utf-8"></script>
<script>
(function () {
    var form     = document.getElementById('paymentForm');
    var btn      = document.getElementById('payBtn');
    var btnText  = document.getElementById('payBtnText');
    var errorBox = document.getElementById('errorBox');

    var CLIENT_KEY   = @json($clientKey);
    var API_LOGIN_ID = @json($apiLoginId);
    var PLAN         = @json($planKey);
    var PROCESS_URL  = @json(route('checkout.process'));
    var CSRF         = @json(csrf_token());
    var PAY_LABEL    = @json('Pay $' . number_format((float) $plan['amount'], 2));

    var REQUIRED = ['first_name','last_name','email','phone','address','city','state','zip',
                    'cardNumber','expMonth','expYear','cardCode'];

    function resetBtn() {
        btn.disabled = false;
        btnText.textContent = PAY_LABEL;
        var sp = btn.querySelector('.spinner');
        if (sp) sp.remove();
        btn.querySelectorAll('svg').forEach(function (s) { s.style.display = ''; });
    }

    function busy(label) {
        btn.disabled = true;
        btnText.textContent = label;
        btn.querySelectorAll('svg').forEach(function (s) { s.style.display = 'none'; });
        if (!btn.querySelector('.spinner')) {
            var sp = document.createElement('span');
            sp.className = 'spinner';
            btn.insertBefore(sp, btnText);
        }
    }

    function showError(msg) {
        errorBox.textContent = msg;
        errorBox.classList.add('show');
        window.scrollTo({ top: 0, behavior: 'smooth' });
        resetBtn();
    }

    // ── Live valid-field ticks ──
    REQUIRED.forEach(function (id) {
        var el = document.getElementById(id);
        if (!el) return;
        var mark = function () {
            var wrap = el.closest('.field');
            if (!wrap) return;
            var v = el.value.trim();
            var ok = v.length > 0;
            if (id === 'email') ok = /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v);
            if (id === 'cardNumber') ok = v.replace(/\D/g, '').length >= 13;
            if (id === 'cardCode') ok = v.length >= 3;
            wrap.classList.toggle('ok', ok);
        };
        el.addEventListener('input', mark);
        el.addEventListener('change', mark);
        el.addEventListener('blur', mark);
    });

    // ── Card formatting + brand detection ──
    var cardInput = document.getElementById('cardNumber');
    var brands = document.querySelectorAll('.brand-mark');

    function detect(num) {
        if (/^4/.test(num)) return 'visa';
        if (/^(5[1-5]|2[2-7])/.test(num)) return 'mastercard';
        if (/^3[47]/.test(num)) return 'amex';
        if (/^6(?:011|5)/.test(num)) return 'discover';
        return null;
    }

    cardInput.addEventListener('input', function (e) {
        var digits = e.target.value.replace(/\D/g, '').slice(0, 19);
        var brand  = detect(digits);

        // Amex groups 4-6-5; everyone else in fours.
        if (brand === 'amex') {
            e.target.value = digits.replace(/^(\d{0,4})(\d{0,6})(\d{0,5}).*/, function (_, a, b, c) {
                return [a, b, c].filter(Boolean).join(' ');
            });
            document.getElementById('cardCode').maxLength = 4;
        } else {
            e.target.value = digits.replace(/(.{4})/g, '$1 ').trim();
            document.getElementById('cardCode').maxLength = 3;
        }

        brands.forEach(function (b) {
            b.classList.toggle('on', brand !== null && b.dataset.brand === brand);
        });
    });

    // ── Submit ──
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        errorBox.classList.remove('show');

        if (!document.getElementById('agree_terms').checked) {
            return showError('Please tick the authorization box before paying.');
        }

        for (var i = 0; i < REQUIRED.length; i++) {
            var el = document.getElementById(REQUIRED[i]);
            if (!el.value.trim()) {
                el.focus();
                return showError('Please fill in every required field before paying.');
            }
        }

        busy('Processing…');

        // The card goes straight to Authorize.Net; we receive only the token.
        Accept.dispatchData({
            authData: { clientKey: CLIENT_KEY, apiLoginID: API_LOGIN_ID },
            cardData: {
                cardNumber: cardInput.value.replace(/\s/g, ''),
                month:      document.getElementById('expMonth').value,
                year:       document.getElementById('expYear').value,
                cardCode:   document.getElementById('cardCode').value
            }
        }, function (response) {
            if (response.messages.resultCode === 'Error') {
                var m = response.messages.message[0];
                return showError(m.text || 'Your card details could not be verified. Please check and try again.');
            }

            var payload = new FormData();
            payload.append('_token', CSRF);
            payload.append('opaque_data_descriptor', response.opaqueData.dataDescriptor);
            payload.append('opaque_data_value',      response.opaqueData.dataValue);
            payload.append('selected_plan', PLAN);
            payload.append('agree_terms', '1');

            ['first_name','last_name','email','phone','address','city','state','zip'].forEach(function (f) {
                payload.append(f, document.getElementById(f).value.trim());
            });

            fetch(PROCESS_URL, {
                method: 'POST',
                body: payload,
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
            .then(function (res) {
                if (res.ok && res.data.success) {
                    btnText.textContent = 'Approved — redirecting…';
                    window.location = res.data.redirect;
                } else {
                    showError(res.data.message || 'Your payment could not be completed.');
                }
            })
            .catch(function () {
                showError('We could not reach the payment processor. Please try again.');
            });
        });
    });
})();
</script>
</body>
</html>
