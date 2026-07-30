<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Client Onboarding — Genius Credit Boutique</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary-black: #000000;
            --secondary-black: #1a1a1a;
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
        .wrap { max-width: 860px; margin: 0 auto; padding: 50px 20px 80px; }

        .head { text-align: center; margin-bottom: 44px; }
        .head .brand { font-size: 22px; font-weight: 900; color: var(--accent-red); letter-spacing: -0.4px; }
        .head h1 { font-size: 38px; font-weight: 900; margin-top: 18px; letter-spacing: -1px; line-height: 1.15; }
        .head h1 span { color: var(--accent-yellow); }
        .head p { color: var(--text-gray); font-size: 16px; margin-top: 14px; max-width: 560px; margin-left: auto; margin-right: auto; }

        .card {
            background: #131313; border: 1px solid var(--border-gray);
            border-radius: 16px; padding: 34px; margin-bottom: 24px;
        }
        .card-title {
            font-size: 13px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.6px;
            color: var(--accent-yellow); margin-bottom: 6px;
        }
        .card-hint { font-size: 13.5px; color: var(--text-gray); margin-bottom: 24px; }

        label { display: block; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--text-gray); margin-bottom: 6px; }
        label .req { color: var(--accent-red); }
        input[type=text], input[type=email], input[type=tel], input[type=date],
        input[type=password], input[type=file], select, textarea {
            width: 100%; padding: 12px 14px; background: #000;
            border: 1px solid var(--border-gray); border-radius: 8px;
            color: var(--text-white); font-family: inherit; font-size: 15px; outline: none;
            transition: border-color .15s ease;
        }
        input:focus, select:focus, textarea:focus { border-color: var(--accent-yellow); }
        input[type=file] { padding: 10px 12px; font-size: 13px; color: var(--text-gray); cursor: pointer; }
        input[type=file]::file-selector-button {
            background: var(--border-gray); color: var(--text-white); border: 0;
            padding: 7px 13px; border-radius: 6px; font-family: inherit;
            font-size: 12px; font-weight: 700; margin-right: 12px; cursor: pointer;
        }
        .field { margin-bottom: 18px; }
        .row { display: grid; gap: 18px; }
        .row-2 { grid-template-columns: 1fr 1fr; }
        .row-3 { grid-template-columns: 2fr 1fr 1fr; }
        .row-4 { grid-template-columns: 2fr 1fr 2fr 0.8fr; }
        .help { font-size: 12px; color: #777; margin-top: 5px; }

        .err { color: #ff8a85; font-size: 12.5px; margin-top: 5px; font-weight: 600; }
        .alert {
            padding: 14px 16px; border-radius: 10px; font-size: 14px; font-weight: 600;
            margin-bottom: 24px; border: 1px solid;
            background: rgba(229,57,53,.1); border-color: rgba(229,57,53,.4); color: #ff8a85;
        }

        .secure-note {
            display: flex; gap: 12px; align-items: flex-start;
            background: rgba(37,211,102,.07); border: 1px solid rgba(37,211,102,.3);
            border-radius: 10px; padding: 14px 16px; margin-bottom: 22px;
            font-size: 13.5px; color: #cfe9d8;
        }
        .secure-note strong { color: var(--green); }

        .agreement {
            background: #000; border: 1px solid var(--border-gray); border-radius: 10px;
            padding: 20px; max-height: 240px; overflow-y: auto;
            font-size: 13.5px; color: var(--text-gray); line-height: 1.75; margin-bottom: 20px;
        }
        .agreement h4 { color: var(--text-white); font-size: 14px; margin: 16px 0 6px; }
        .agreement h4:first-child { margin-top: 0; }

        .check { display: flex; gap: 11px; align-items: flex-start; margin-bottom: 18px; }
        .check input { width: 18px; height: 18px; accent-color: var(--accent-yellow); margin-top: 2px; flex-shrink: 0; }
        .check label { margin: 0; text-transform: none; letter-spacing: 0; font-size: 14px; font-weight: 500; color: var(--text-white); line-height: 1.55; }
        .check label a { color: var(--accent-yellow); }

        .sign-input {
            font-family: Georgia, 'Times New Roman', serif !important;
            font-style: italic; font-size: 22px !important; letter-spacing: 0.5px;
        }

        button[type=submit] {
            width: 100%; padding: 17px; background: var(--accent-yellow); color: #000;
            border: 0; border-radius: 10px; font-family: inherit; font-size: 15px;
            font-weight: 900; text-transform: uppercase; letter-spacing: 1.2px;
            cursor: pointer; transition: background .15s ease;
        }
        button[type=submit]:hover { background: #ffe000; }
        button[type=submit]:disabled { opacity: .6; cursor: not-allowed; }

        .foot { text-align: center; margin-top: 30px; font-size: 13px; color: #666; }

        @media (max-width: 720px) {
            .row-2, .row-3, .row-4 { grid-template-columns: 1fr; }
            .head h1 { font-size: 28px; }
            .card { padding: 24px 20px; }
        }
    </style>
</head>
<body>
<div class="wrap">

    <div class="head">
        <div class="brand">GENIUS CREDIT BOUTIQUE</div>
        <h1>Client <span>Onboarding</span></h1>
        <p>Complete this once and your file is ready to go. It takes about five minutes — have your ID and a recent utility bill handy.</p>
    </div>

    @if($errors->any())
        <div class="alert">
            Please correct the {{ $errors->count() }} highlighted field{{ $errors->count() === 1 ? '' : 's' }} below.
        </div>
    @endif

    <form method="POST" action="{{ route('onboarding.submit') }}" enctype="multipart/form-data" id="onboardingForm">
        @csrf

        {{-- ── Personal ── --}}
        <div class="card">
            <div class="card-title">Step 1 — Your Details</div>
            <div class="card-hint">Enter your name exactly as it appears on your government-issued ID.</div>

            <div class="row row-4">
                <div class="field">
                    <label for="first_name">First Name <span class="req">*</span></label>
                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                    @error('first_name')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="middle_name">Middle</label>
                    <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name') }}">
                </div>
                <div class="field">
                    <label for="last_name">Last Name <span class="req">*</span></label>
                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                    @error('last_name')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="suffix">Suffix</label>
                    <select id="suffix" name="suffix">
                        @foreach($suffixes as $s)
                            <option value="{{ $s }}" @selected(old('suffix') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row row-2">
                <div class="field">
                    <label for="email">Email Address <span class="req">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="phone">Phone Number <span class="req">*</span></label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>
                    @error('phone')<div class="err">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="row row-2">
                <div class="field">
                    <label for="date_of_birth">Date of Birth <span class="req">*</span></label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" required>
                    @error('date_of_birth')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="ssn">Social Security Number <span class="req">*</span></label>
                    <input type="text" id="ssn" name="ssn" value="{{ old('ssn') }}" inputmode="numeric" placeholder="000-00-0000" required>
                    <div class="help">Encrypted before it is stored. Required by the bureaus to verify your identity.</div>
                    @error('ssn')<div class="err">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- ── Address ── --}}
        <div class="card">
            <div class="card-title">Step 2 — Current Address</div>
            <div class="card-hint">This must match the address on your proof of address document.</div>

            <div class="field">
                <label for="current_address">Street Address <span class="req">*</span></label>
                <input type="text" id="current_address" name="current_address" value="{{ old('current_address') }}" required>
                @error('current_address')<div class="err">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="address_line2">Apartment / Unit</label>
                <input type="text" id="address_line2" name="address_line2" value="{{ old('address_line2') }}">
            </div>

            <div class="row row-3">
                <div class="field">
                    <label for="city">City <span class="req">*</span></label>
                    <input type="text" id="city" name="city" value="{{ old('city') }}" required>
                    @error('city')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="state">State <span class="req">*</span></label>
                    <input type="text" id="state" name="state" value="{{ old('state') }}" required>
                    @error('state')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="zipcode">ZIP Code <span class="req">*</span></label>
                    <input type="text" id="zipcode" name="zipcode" value="{{ old('zipcode') }}" required>
                    @error('zipcode')<div class="err">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- ── Credit monitoring ── --}}
        <div class="card">
            <div class="card-title">Step 3 — Credit Monitoring Login</div>
            <div class="card-hint">We use this once to pull your live 3-bureau report and build your dispute plan.</div>

            <div class="secure-note">
                <span>🔒</span>
                <div>
                    <strong>Encrypted before storage.</strong> Your login is encrypted the moment it reaches our
                    server and is hidden in our system by default. Genius Credit Boutique staff will never call,
                    text or WhatsApp you asking for this password again.
                </div>
            </div>

            <div class="field">
                <label for="credit_monitoring_name">Monitoring Service <span class="req">*</span></label>
                <select id="credit_monitoring_name" name="credit_monitoring_name" required>
                    <option value="">Select your monitoring service…</option>
                    @foreach($monitoring as $m)
                        <option value="{{ $m }}" @selected(old('credit_monitoring_name') === $m)>{{ $m }}</option>
                    @endforeach
                </select>
                @error('credit_monitoring_name')<div class="err">{{ $message }}</div>@enderror
            </div>

            <div class="row row-2">
                <div class="field">
                    <label for="credit_monitoring_username">Username / Email <span class="req">*</span></label>
                    <input type="text" id="credit_monitoring_username" name="credit_monitoring_username"
                           value="{{ old('credit_monitoring_username') }}" autocomplete="off" required>
                    @error('credit_monitoring_username')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="credit_monitoring_password">Password <span class="req">*</span></label>
                    <input type="password" id="credit_monitoring_password" name="credit_monitoring_password"
                           autocomplete="off" required>
                    @error('credit_monitoring_password')<div class="err">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="field">
                <label for="credit_monitoring_security_answer">Security Question Answer</label>
                <input type="text" id="credit_monitoring_security_answer" name="credit_monitoring_security_answer"
                       value="{{ old('credit_monitoring_security_answer') }}" autocomplete="off"
                       placeholder="Only if your account asks one">
            </div>
        </div>

        {{-- ── Documents ── --}}
        <div class="card">
            <div class="card-title">Step 4 — Your Documents</div>
            <div class="card-hint">PDF, JPG, PNG or WEBP. Up to 10 MB each. A clear phone photo is fine.</div>

            <div class="field">
                <label for="drivers_license">Driver's License or State ID <span class="req">*</span></label>
                <input type="file" id="drivers_license" name="drivers_license" accept=".pdf,.jpg,.jpeg,.png,.webp" required>
                @error('drivers_license')<div class="err">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="proof_of_address">Proof of Address <span class="req">*</span></label>
                <input type="file" id="proof_of_address" name="proof_of_address" accept=".pdf,.jpg,.jpeg,.png,.webp" required>
                <div class="help">A utility bill, bank statement or lease dated within the last 60 days.</div>
                @error('proof_of_address')<div class="err">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="ssn_card">Social Security Card</label>
                <input type="file" id="ssn_card" name="ssn_card" accept=".pdf,.jpg,.jpeg,.png,.webp">
                <div class="help">Optional, but it speeds up bureau verification.</div>
                @error('ssn_card')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- ── Agreement ── --}}
        <div class="card">
            <div class="card-title">Step 5 — Service Agreement</div>
            <div class="card-hint">Please read this in full before signing.</div>

            <div class="agreement">
                <h4>1. Services</h4>
                Genius Credit Boutique ("GCB") will review your credit reports from Experian, Equifax and
                TransUnion and, where items appear inaccurate, incomplete or unverifiable, prepare and submit
                disputes on your behalf under the Fair Credit Reporting Act.

                <h4>2. No Guarantee of Results</h4>
                Credit reporting outcomes are determined by the bureaus and your creditors, not by GCB. No
                specific score increase, deletion or timeframe is promised or implied. Any example results shown
                are illustrative and are not a prediction of your outcome.

                <h4>3. Your Right to Do This Yourself</h4>
                You have the right to dispute inaccurate information yourself, directly with the credit bureaus,
                at no cost. You are also entitled to a free copy of your credit report from each bureau every
                twelve months. You are engaging GCB for convenience and expertise, not because our involvement
                is required.

                <h4>4. Your Right to Cancel</h4>
                You may cancel this agreement without penalty or obligation within three (3) business days of
                signing it. To cancel, notify us in writing at the address or email shown on our website.

                <h4>5. Fees</h4>
                Fees are charged only for work performed, in accordance with the plan you selected. Recurring
                plans continue monthly until you cancel. Setup fees are charged once, at the start of service.

                <h4>6. Your Information</h4>
                You confirm that the information you provide is accurate and belongs to you. Your Social
                Security number and credit monitoring login are encrypted and used solely to obtain your credit
                reports and pursue disputes on your behalf. We do not sell your information.

                <h4>7. Accurate Information</h4>
                GCB will not dispute information that you have confirmed to be accurate and complete, and will
                not advise you to make any statement to a credit bureau that is untrue or misleading.
            </div>

            <div class="check">
                <input type="checkbox" id="agree_terms" name="agree_terms" value="1" required @checked(old('agree_terms'))>
                <label for="agree_terms">
                    I have read and agree to the service agreement above. I confirm the information I have
                    provided is my own and is accurate.
                </label>
            </div>
            @error('agree_terms')<div class="err" style="margin-bottom:14px">{{ $message }}</div>@enderror

            <div class="field">
                <label for="agreement_signature">Type Your Full Legal Name To Sign <span class="req">*</span></label>
                <input type="text" id="agreement_signature" name="agreement_signature" class="sign-input"
                       value="{{ old('agreement_signature') }}" placeholder="Your full name" required>
                <div class="help">Signed {{ now()->format('F j, Y') }} · this counts as your electronic signature.</div>
                @error('agreement_signature')<div class="err">{{ $message }}</div>@enderror
            </div>

            <button type="submit" id="submitBtn">Submit My Onboarding</button>
        </div>
    </form>

    <div class="foot">
        Questions? Call <a href="tel:+17189267806" style="color:var(--accent-yellow)">(718) 926-7806</a>
        &nbsp;·&nbsp; Genius Credit Boutique
    </div>
</div>

<script>
    // Guard against a double submit — the upload can take a while on mobile.
    document.getElementById('onboardingForm').addEventListener('submit', function () {
        var btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.textContent = 'Uploading your file…';
    });

    // Light SSN formatting as they type.
    document.getElementById('ssn').addEventListener('input', function (e) {
        var v = e.target.value.replace(/\D/g, '').slice(0, 9);
        if (v.length > 5)      e.target.value = v.slice(0,3) + '-' + v.slice(3,5) + '-' + v.slice(5);
        else if (v.length > 3) e.target.value = v.slice(0,3) + '-' + v.slice(3);
        else                   e.target.value = v;
    });
</script>
</body>
</html>
