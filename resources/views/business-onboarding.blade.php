<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Business Onboarding — Genius Credit Boutique</title>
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
        .wrap { max-width: 860px; margin: 0 auto; padding: 50px 20px 80px; }

        .head { text-align: center; margin-bottom: 40px; }
        .head .brand { font-size: 22px; font-weight: 900; color: var(--accent-red); letter-spacing: -0.4px; }
        .head h1 { font-size: 38px; font-weight: 900; margin-top: 18px; letter-spacing: -1px; line-height: 1.15; }
        .head h1 span { color: var(--accent-yellow); }
        .head p { color: var(--text-gray); font-size: 16px; margin-top: 14px; max-width: 560px; margin-left: auto; margin-right: auto; }

        .paid-banner {
            display: flex; gap: 14px; align-items: flex-start;
            background: rgba(37,211,102,.09); border: 1px solid rgba(37,211,102,.4);
            border-radius: 12px; padding: 18px 20px; margin-bottom: 26px;
            font-size: 14px; color: #cfe9d8; line-height: 1.6;
        }
        .paid-banner strong { color: var(--green); }
        .paid-tick {
            flex-shrink: 0; width: 28px; height: 28px; border-radius: 50%;
            background: rgba(37,211,102,.15); border: 1px solid var(--green);
            color: var(--green); font-weight: 900;
            display: flex; align-items: center; justify-content: center;
        }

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
        input[type=text], input[type=email], input[type=tel], input[type=number],
        input[type=url], input[type=file], select, textarea {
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
        textarea { min-height: 100px; resize: vertical; }
        .field { margin-bottom: 18px; }
        .row { display: grid; gap: 18px; }
        .row-2 { grid-template-columns: 1fr 1fr; }
        .row-3 { grid-template-columns: 2fr 1fr 1fr; }
        .help { font-size: 12px; color: #777; margin-top: 5px; }
        .err { color: #ff8a85; font-size: 12.5px; margin-top: 5px; font-weight: 600; }
        .alert {
            padding: 14px 16px; border-radius: 10px; font-size: 14px; font-weight: 600;
            margin-bottom: 24px; border: 1px solid;
            background: rgba(229,57,53,.1); border-color: rgba(229,57,53,.4); color: #ff8a85;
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
            .row-2, .row-3 { grid-template-columns: 1fr; }
            .head h1 { font-size: 28px; }
            .card { padding: 24px 20px; }
        }
    </style>
</head>
<body>
<div class="wrap">

    <div class="head">
        <div class="brand">GENIUS CREDIT BOUTIQUE</div>
        <h1>Business <span>Onboarding</span></h1>
        <p>Tell us about your entity so we can build your business credit file and compliance foundation.</p>
    </div>

    @if(!empty($payment))
        <div class="paid-banner">
            <span class="paid-tick">✓</span>
            <div>
                <strong>Payment received — ${{ number_format($payment->amount, 2) }} for {{ $payment->plan_label }}.</strong><br>
                Invoice {{ $payment->invoice_number }}. Last step: complete the form below.
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert">
            Please correct the {{ $errors->count() }} highlighted field{{ $errors->count() === 1 ? '' : 's' }} below.
        </div>
    @endif

    <form method="POST" action="{{ route('business-onboarding.submit') }}" enctype="multipart/form-data" id="bizForm">
        @csrf

        {{-- ── Entity ── --}}
        <div class="card">
            <div class="card-title">Step 1 — Your Business</div>
            <div class="card-hint">Enter the details exactly as they appear on your formation documents.</div>

            <div class="row row-2">
                <div class="field">
                    <label for="business_name">Legal Business Name <span class="req">*</span></label>
                    <input type="text" id="business_name" name="business_name" value="{{ old('business_name') }}" required>
                    @error('business_name')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="dba_name">DBA / Trade Name</label>
                    <input type="text" id="dba_name" name="dba_name" value="{{ old('dba_name') }}">
                </div>
            </div>

            <div class="row row-3">
                <div class="field">
                    <label for="entity_type">Entity Type <span class="req">*</span></label>
                    <select id="entity_type" name="entity_type" required>
                        <option value="">Select…</option>
                        @foreach($entityTypes as $t)
                            <option value="{{ $t }}" @selected(old('entity_type') === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                    @error('entity_type')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="formation_state">State Formed <span class="req">*</span></label>
                    <input type="text" id="formation_state" name="formation_state" value="{{ old('formation_state') }}" required>
                    @error('formation_state')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="year_formed">Year Formed</label>
                    <input type="number" id="year_formed" name="year_formed" value="{{ old('year_formed') }}"
                           min="1900" max="{{ date('Y') }}" placeholder="{{ date('Y') }}">
                    @error('year_formed')<div class="err">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="row row-2">
                <div class="field">
                    <label for="ein">EIN (Federal Tax ID)</label>
                    <input type="text" id="ein" name="ein" value="{{ old('ein') }}" placeholder="00-0000000">
                    <div class="help">Encrypted before storage. Leave blank if you don't have one yet.</div>
                    @error('ein')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="duns_number">D-U-N-S Number</label>
                    <input type="text" id="duns_number" name="duns_number" value="{{ old('duns_number') }}">
                    <div class="help">Optional — we can register one for you.</div>
                </div>
            </div>

            <div class="row row-2">
                <div class="field">
                    <label for="industry">Industry</label>
                    <input type="text" id="industry" name="industry" value="{{ old('industry') }}" placeholder="e.g. Construction, Retail, Trucking">
                </div>
                <div class="field">
                    <label for="website">Business Website</label>
                    <input type="text" id="website" name="website" value="{{ old('website') }}" placeholder="https://">
                </div>
            </div>
        </div>

        {{-- ── Address ── --}}
        <div class="card">
            <div class="card-title">Step 2 — Business Address</div>
            <div class="card-hint">Lenders and bureaus verify this, so it must match your filings.</div>

            <div class="field">
                <label for="business_address">Street Address <span class="req">*</span></label>
                <input type="text" id="business_address" name="business_address" value="{{ old('business_address') }}" required>
                @error('business_address')<div class="err">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="address_line2">Suite / Unit</label>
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
                    <label for="zipcode">ZIP <span class="req">*</span></label>
                    <input type="text" id="zipcode" name="zipcode" value="{{ old('zipcode') }}" required>
                    @error('zipcode')<div class="err">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="field">
                <label for="business_phone">Business Phone</label>
                <input type="tel" id="business_phone" name="business_phone" value="{{ old('business_phone') }}">
                <div class="help">A listed business line strengthens your file.</div>
            </div>
        </div>

        {{-- ── Owner ── --}}
        <div class="card">
            <div class="card-title">Step 3 — Owner Details</div>
            <div class="card-hint">The primary owner or officer we'll be working with.</div>

            <div class="row row-3">
                <div class="field">
                    <label for="owner_first_name">First Name <span class="req">*</span></label>
                    <input type="text" id="owner_first_name" name="owner_first_name" value="{{ old('owner_first_name') }}" required>
                    @error('owner_first_name')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="owner_last_name">Last Name <span class="req">*</span></label>
                    <input type="text" id="owner_last_name" name="owner_last_name" value="{{ old('owner_last_name') }}" required>
                    @error('owner_last_name')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="owner_title">Title</label>
                    <input type="text" id="owner_title" name="owner_title" value="{{ old('owner_title') }}" placeholder="Owner, CEO…">
                </div>
            </div>

            <div class="row row-3">
                <div class="field">
                    <label for="email">Email Address <span class="req">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="phone">Phone <span class="req">*</span></label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>
                    @error('phone')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="ownership_percentage">Ownership %</label>
                    <input type="number" id="ownership_percentage" name="ownership_percentage"
                           value="{{ old('ownership_percentage') }}" min="1" max="100" placeholder="100">
                    @error('ownership_percentage')<div class="err">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- ── Goals ── --}}
        <div class="card">
            <div class="card-title">Step 4 — Your Funding Goal</div>
            <div class="card-hint">This shapes which vendor tiers and lenders we target first.</div>

            <div class="field">
                <label for="funding_goal">How Much Funding Are You Working Toward?</label>
                <select id="funding_goal" name="funding_goal">
                    <option value="">Select…</option>
                    @foreach($fundingGoals as $g)
                        <option value="{{ $g }}" @selected(old('funding_goal') === $g)>{{ $g }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="notes">Anything Else We Should Know?</label>
                <textarea id="notes" name="notes" placeholder="Existing business debt, prior denials, timeline…">{{ old('notes') }}</textarea>
            </div>
        </div>

        {{-- ── Documents ── --}}
        <div class="card">
            <div class="card-title">Step 5 — Documents</div>
            <div class="card-hint">PDF, JPG, PNG or WEBP. Up to 10 MB each. Upload what you have.</div>

            <div class="field">
                <label for="owner_id">Owner Photo ID <span class="req">*</span></label>
                <input type="file" id="owner_id" name="owner_id" accept=".pdf,.jpg,.jpeg,.png,.webp" required>
                @error('owner_id')<div class="err">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="ein_letter">EIN Letter (CP-575 or 147C)</label>
                <input type="file" id="ein_letter" name="ein_letter" accept=".pdf,.jpg,.jpeg,.png,.webp">
                @error('ein_letter')<div class="err">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="formation_docs">Articles of Incorporation / Organization</label>
                <input type="file" id="formation_docs" name="formation_docs" accept=".pdf,.jpg,.jpeg,.png,.webp">
                @error('formation_docs')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>

        @include('partials.spam-fields')

        <div class="card">
            <button type="submit" id="submitBtn">Submit Business Onboarding</button>
        </div>
    </form>

    <div class="foot">
        Questions? Call <a href="tel:+17189267806" style="color:var(--accent-yellow)">(718) 926-7806</a>
        &nbsp;·&nbsp; Genius Credit Boutique
    </div>
</div>

<script>
    document.getElementById('bizForm').addEventListener('submit', function () {
        var btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.textContent = 'Uploading your file…';
    });
</script>
</body>
</html>
