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
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary-black: #000000;
            --accent-yellow: #FFEB3B;
            --accent-red: #E53935;
            --green: #25D366;
            --text-white: #ffffff;
            --text-gray: #b0b0b0;
            --border-gray: #333333;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--primary-black); color: var(--text-white);
            line-height: 1.6; -webkit-font-smoothing: antialiased;
        }
        .wrap { max-width: 1040px; margin: 0 auto; padding: 44px 20px 80px; }
        .head { text-align: center; margin-bottom: 40px; }
        .head .brand { font-size: 20px; font-weight: 900; color: var(--accent-red); letter-spacing: -0.4px; }
        .head h1 { font-size: 34px; font-weight: 900; margin-top: 14px; letter-spacing: -1px; }
        .head h1 span { color: var(--accent-yellow); }

        .grid { display: grid; grid-template-columns: 1.35fr 1fr; gap: 24px; align-items: start; }

        .card {
            background: #131313; border: 1px solid var(--border-gray);
            border-radius: 16px; padding: 30px; margin-bottom: 22px;
        }
        .card-title { font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.6px; color: var(--accent-yellow); margin-bottom: 20px; }

        label { display: block; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--text-gray); margin-bottom: 6px; }
        label .req { color: var(--accent-red); }
        input[type=text], input[type=email], input[type=tel], select {
            width: 100%; padding: 12px 14px; background: #000; border: 1px solid var(--border-gray);
            border-radius: 8px; color: var(--text-white); font-family: inherit; font-size: 15px;
            outline: none; transition: border-color .15s ease;
        }
        input:focus, select:focus { border-color: var(--accent-yellow); }
        .field { margin-bottom: 16px; }
        .row { display: grid; gap: 16px; }
        .row-2 { grid-template-columns: 1fr 1fr; }
        .row-3 { grid-template-columns: 2fr 1fr 1fr; }
        .help { font-size: 12px; color: #777; margin-top: 5px; }

        /* Summary */
        .summary { position: sticky; top: 24px; }
        .plan-name { font-size: 21px; font-weight: 900; }
        .plan-tag { font-size: 13.5px; color: var(--text-gray); margin-top: 5px; }
        .price-line { display: flex; justify-content: space-between; align-items: baseline; padding: 13px 0; border-bottom: 1px solid rgba(255,255,255,.07); font-size: 14px; }
        .price-line:last-of-type { border-bottom: 0; }
        .price-total { font-size: 27px; font-weight: 900; color: var(--accent-yellow); }
        .features { list-style: none; margin-top: 18px; }
        .features li { font-size: 13.5px; color: var(--text-gray); padding: 6px 0 6px 22px; position: relative; }
        .features li::before { content: '✓'; position: absolute; left: 0; color: var(--green); font-weight: 900; }
        .recurring-note {
            background: rgba(255,235,59,.07); border: 1px solid rgba(255,235,59,.3);
            border-radius: 8px; padding: 12px 14px; margin-top: 16px;
            font-size: 12.5px; color: #f0e7a8; line-height: 1.6;
        }

        .check { display: flex; gap: 11px; align-items: flex-start; margin: 18px 0; }
        .check input { width: 18px; height: 18px; accent-color: var(--accent-yellow); margin-top: 2px; flex-shrink: 0; }
        .check label { margin: 0; text-transform: none; letter-spacing: 0; font-size: 13.5px; font-weight: 500; color: var(--text-white); line-height: 1.55; }

        button[type=submit] {
            width: 100%; padding: 17px; background: var(--accent-yellow); color: #000; border: 0;
            border-radius: 10px; font-family: inherit; font-size: 15px; font-weight: 900;
            text-transform: uppercase; letter-spacing: 1.2px; cursor: pointer; transition: background .15s ease;
        }
        button[type=submit]:hover { background: #ffe000; }
        button[type=submit]:disabled { opacity: .55; cursor: not-allowed; }

        .alert { padding: 13px 16px; border-radius: 9px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px; border: 1px solid; display: none; }
        .alert.show { display: block; }
        .alert-error { background: rgba(229,57,53,.1); border-color: rgba(229,57,53,.4); color: #ff8a85; }

        .secure-strip {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            font-size: 12px; color: var(--text-gray); margin-top: 16px; text-align: center;
        }
        .foot { text-align: center; margin-top: 34px; font-size: 13px; color: #666; }
        .foot a { color: var(--text-gray); text-decoration: none; }

        @media (max-width: 880px) {
            .grid { grid-template-columns: 1fr; }
            .summary { position: static; }
            .row-2, .row-3 { grid-template-columns: 1fr; }
            .head h1 { font-size: 26px; }
            .card { padding: 22px 18px; }
        }
    </style>
</head>
<body>
<div class="wrap">

    <div class="head">
        <div class="brand">GENIUS CREDIT BOUTIQUE</div>
        <h1>Secure <span>Checkout</span></h1>
    </div>

    <div class="alert alert-error" id="errorBox"></div>

    @if(empty($clientKey) || empty($apiLoginId))
        <div class="alert alert-error show">
            Card payments are not switched on yet. Please call
            <a href="tel:+17189267806" style="color:inherit; text-decoration:underline">(718) 926-7806</a> to complete your order.
        </div>
    @endif

    <form id="paymentForm" novalidate>
        <div class="grid">

            {{-- ── Left: details ── --}}
            <div>
                <div class="card">
                    <div class="card-title">Your Information</div>

                    <div class="row row-2">
                        <div class="field">
                            <label for="first_name">First Name <span class="req">*</span></label>
                            <input type="text" id="first_name" name="first_name" required>
                        </div>
                        <div class="field">
                            <label for="last_name">Last Name <span class="req">*</span></label>
                            <input type="text" id="last_name" name="last_name" required>
                        </div>
                    </div>

                    <div class="row row-2">
                        <div class="field">
                            <label for="email">Email Address <span class="req">*</span></label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="field">
                            <label for="phone">Phone Number <span class="req">*</span></label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                    </div>

                    <div class="field">
                        <label for="address">Billing Address <span class="req">*</span></label>
                        <input type="text" id="address" name="address" required>
                    </div>

                    <div class="row row-3">
                        <div class="field">
                            <label for="city">City <span class="req">*</span></label>
                            <input type="text" id="city" name="city" required>
                        </div>
                        <div class="field">
                            <label for="state">State <span class="req">*</span></label>
                            <input type="text" id="state" name="state" maxlength="10" required>
                        </div>
                        <div class="field">
                            <label for="zip">ZIP <span class="req">*</span></label>
                            <input type="text" id="zip" name="zip" required>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-title">Card Details</div>

                    {{--
                        These inputs deliberately carry NO name attribute. They are
                        read by Accept.js and exchanged with Authorize.Net in the
                        browser for a one-time token. The card number itself is
                        never posted to geniuscreditboutique.com.
                    --}}
                    <div class="field">
                        <label for="cardNumber">Card Number <span class="req">*</span></label>
                        <input type="text" id="cardNumber" inputmode="numeric" autocomplete="cc-number"
                               placeholder="•••• •••• •••• ••••" maxlength="23" required>
                    </div>

                    <div class="row row-3">
                        <div class="field">
                            <label for="expMonth">Exp. Month <span class="req">*</span></label>
                            <select id="expMonth" required>
                                <option value="">MM</option>
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ sprintf('%02d', $m) }}">{{ sprintf('%02d', $m) }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="field">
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
                                   maxlength="4" placeholder="•••" required>
                        </div>
                    </div>

                    <div class="secure-strip">
                        🔒 Your card is sent directly to Authorize.Net. It never touches our servers.
                    </div>
                </div>
            </div>

            {{-- ── Right: summary ── --}}
            <div class="summary">
                <div class="card">
                    <div class="card-title">Order Summary</div>

                    <div class="plan-name">{{ $plan['label'] }}</div>
                    <div class="plan-tag">{{ $plan['tagline'] }}</div>

                    <div style="margin-top:22px">
                        <div class="price-line">
                            <span class="muted" style="color:var(--text-gray)">
                                {{ !empty($plan['recurring']) ? 'Setup fee today' : 'Total today' }}
                            </span>
                            <span class="price-total">${{ number_format((float) $plan['amount'], 2) }}</span>
                        </div>

                        @if(!empty($plan['recurring']))
                            <div class="price-line">
                                <span style="color:var(--text-gray)">Then monthly</span>
                                <span style="font-weight:800">${{ number_format((float) $plan['recurring'], 2) }}/mo</span>
                            </div>
                        @endif
                    </div>

                    @if(!empty($plan['features']))
                        <ul class="features">
                            @foreach($plan['features'] as $f)
                                <li>{{ $f }}</li>
                            @endforeach
                        </ul>
                    @endif

                    @if(!empty($plan['recurring']))
                        <div class="recurring-note">
                            You are charged <strong>${{ number_format((float) $plan['amount'], 2) }}</strong> today.
                            Monthly billing of <strong>${{ number_format((float) $plan['recurring'], 2) }}</strong>
                            begins in 30 days and
                            @if(!empty($plan['recurring_occurrences']))
                                runs for {{ $plan['recurring_occurrences'] }} payments.
                            @else
                                continues until you cancel. You can cancel any time.
                            @endif
                        </div>
                    @endif

                    <div class="check">
                        <input type="checkbox" id="agree_terms" name="agree_terms" value="1" required>
                        <label for="agree_terms">
                            I authorize Genius Credit Boutique to charge my card for the amount shown above
                            @if(!empty($plan['recurring'])) and to bill me monthly as described @endif
                            and I agree to the service terms.
                        </label>
                    </div>

                    <button type="submit" id="payBtn"
                        @disabled(empty($clientKey) || empty($apiLoginId))>
                        Pay ${{ number_format((float) $plan['amount'], 2) }}
                    </button>

                    <div class="secure-strip" style="margin-top:14px">Secured by Authorize.Net</div>
                </div>
            </div>
        </div>
    </form>

    <div class="foot"><a href="{{ url('/') }}">← Back to website</a></div>
</div>

{{-- Accept.js — production endpoint --}}
<script src="https://js.authorize.net/v1/Accept.js" charset="utf-8"></script>
<script>
(function () {
    var form     = document.getElementById('paymentForm');
    var btn      = document.getElementById('payBtn');
    var errorBox = document.getElementById('errorBox');

    var CLIENT_KEY   = @json($clientKey);
    var API_LOGIN_ID = @json($apiLoginId);
    var PLAN         = @json($planKey);
    var PROCESS_URL  = @json(route('checkout.process'));
    var CSRF         = @json(csrf_token());

    function showError(msg) {
        errorBox.textContent = msg;
        errorBox.classList.add('show');
        window.scrollTo({ top: 0, behavior: 'smooth' });
        btn.disabled = false;
        btn.textContent = @json('Pay $' . number_format((float) $plan['amount'], 2));
    }

    // Format the card number as it is typed.
    document.getElementById('cardNumber').addEventListener('input', function (e) {
        var v = e.target.value.replace(/\D/g, '').slice(0, 19);
        e.target.value = v.replace(/(.{4})/g, '$1 ').trim();
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        errorBox.classList.remove('show');

        if (!document.getElementById('agree_terms').checked) {
            return showError('Please tick the authorization box to continue.');
        }

        var required = ['first_name','last_name','email','phone','address','city','state','zip',
                        'cardNumber','expMonth','expYear','cardCode'];
        for (var i = 0; i < required.length; i++) {
            if (!document.getElementById(required[i]).value.trim()) {
                return showError('Please fill in every required field before paying.');
            }
        }

        btn.disabled = true;
        btn.textContent = 'Processing…';

        // Hand the raw card straight to Authorize.Net. We only ever see the
        // opaque token that comes back.
        Accept.dispatchData({
            authData: { clientKey: CLIENT_KEY, apiLoginID: API_LOGIN_ID },
            cardData: {
                cardNumber: document.getElementById('cardNumber').value.replace(/\s/g, ''),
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
                    btn.textContent = 'Approved — redirecting…';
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
