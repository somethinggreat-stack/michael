<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $plan['label'] }} — Credit Report Review — Genius Credit Boutique</title>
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
        .wrap { max-width: 720px; margin: 0 auto; padding: 50px 20px 80px; }

        .head { text-align: center; margin-bottom: 38px; }
        .head .brand { font-size: 21px; font-weight: 900; color: var(--accent-red); letter-spacing: -0.4px; }
        .head .badge {
            display: inline-block; margin-top: 20px; padding: 6px 14px; border-radius: 20px;
            background: rgba(255,235,59,.12); border: 1px solid rgba(255,235,59,.4);
            color: var(--accent-yellow); font-size: 11px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 1.4px;
        }
        .head h1 { font-size: 34px; font-weight: 900; margin-top: 16px; letter-spacing: -1px; line-height: 1.15; }
        .head h1 span { color: var(--accent-yellow); }
        .head .tagline { color: var(--accent-yellow); font-size: 14px; font-weight: 700; margin-top: 12px; }
        .head p.blurb { color: var(--text-gray); font-size: 15.5px; margin-top: 14px; }

        .card {
            background: #131313; border: 1px solid var(--border-gray);
            border-radius: 16px; padding: 32px; margin-bottom: 22px;
        }

        label { display: block; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--text-gray); margin-bottom: 6px; }
        label .req { color: var(--accent-red); }
        input[type=text], input[type=email], input[type=tel], input[type=file], textarea {
            width: 100%; padding: 12px 14px; background: #000;
            border: 1px solid var(--border-gray); border-radius: 8px;
            color: var(--text-white); font-family: inherit; font-size: 15px; outline: none;
            transition: border-color .15s ease;
        }
        input:focus, textarea:focus { border-color: var(--accent-yellow); }
        input[type=file] { padding: 22px 14px; font-size: 13px; color: var(--text-gray); cursor: pointer; border-style: dashed; }
        input[type=file]::file-selector-button {
            background: var(--accent-yellow); color: #000; border: 0;
            padding: 8px 15px; border-radius: 6px; font-family: inherit;
            font-size: 12px; font-weight: 800; margin-right: 14px; cursor: pointer;
        }
        textarea { min-height: 100px; resize: vertical; }
        .field { margin-bottom: 18px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .help { font-size: 12px; color: #777; margin-top: 6px; }
        .err { color: #ff8a85; font-size: 12.5px; margin-top: 5px; font-weight: 600; }
        .alert {
            padding: 14px 16px; border-radius: 10px; font-size: 14px; font-weight: 600;
            margin-bottom: 24px; border: 1px solid;
            background: rgba(229,57,53,.1); border-color: rgba(229,57,53,.4); color: #ff8a85;
        }

        button[type=submit] {
            width: 100%; padding: 17px; background: var(--accent-yellow); color: #000;
            border: 0; border-radius: 10px; font-family: inherit; font-size: 15px;
            font-weight: 900; text-transform: uppercase; letter-spacing: 1.1px;
            cursor: pointer; transition: background .15s ease;
        }
        button[type=submit]:hover { background: #ffe000; }
        button[type=submit]:disabled { opacity: .6; cursor: not-allowed; }

        .note {
            display: flex; gap: 12px; align-items: flex-start;
            background: rgba(37,211,102,.07); border: 1px solid rgba(37,211,102,.3);
            border-radius: 10px; padding: 14px 16px; margin-bottom: 22px;
            font-size: 13.5px; color: #cfe9d8;
        }
        .note strong { color: var(--green); }

        .foot { text-align: center; margin-top: 28px; font-size: 13px; color: #666; }
        .foot a { color: var(--text-gray); text-decoration: none; }
        .foot a:hover { color: var(--accent-yellow); }

        @media (max-width: 620px) {
            .row { grid-template-columns: 1fr; }
            .head h1 { font-size: 26px; }
            .card { padding: 24px 20px; }
        }
    </style>
</head>
<body>
<div class="wrap">

    <div class="head">
        <div class="brand">GENIUS CREDIT BOUTIQUE</div>
        <div class="badge">No Obligation</div>
        <h1>{{ $plan['label'] }} <span>Review</span></h1>
        <div class="tagline">{{ $plan['tagline'] }}</div>
        <p class="blurb">{{ $plan['blurb'] }}</p>
    </div>

    @if($errors->any())
        <div class="alert">
            Please correct the {{ $errors->count() }} highlighted field{{ $errors->count() === 1 ? '' : 's' }} below.
        </div>
    @endif

    <form method="POST" action="{{ route('report-review.submit') }}" enctype="multipart/form-data" id="reviewForm">
        @csrf
        <input type="hidden" name="plan_key" value="{{ $planKey }}">

        <div class="card">
            <div class="row">
                <div class="field">
                    <label for="first_name">First Name <span class="req">*</span></label>
                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                    @error('first_name')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}">
                </div>
            </div>

            <div class="row">
                <div class="field">
                    <label for="email">Email Address <span class="req">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}">
                </div>
            </div>

            <div class="field">
                <label for="report">Your Credit Report <span class="req">*</span></label>
                <input type="file" id="report" name="report" accept=".pdf,.jpg,.jpeg,.png,.webp" required>
                <div class="help">PDF or image, up to 20 MB. A 3-bureau export from IdentityIQ, MyScoreIQ or Smart Credit works best.</div>
                @error('report')<div class="err">{{ $message }}</div>@enderror
            </div>

            <div class="note">
                <span>🔒</span>
                <div><strong>Private.</strong> Your report is stored securely and read only by a GCB advisor
                reviewing your file. It is never shared or sold.</div>
            </div>

            <div class="field">
                <label for="message">Anything We Should Know?</label>
                <textarea id="message" name="message" placeholder="Collections, charge-offs, a deadline you're working toward…">{{ old('message') }}</textarea>
            </div>

            @include('partials.spam-fields')

            <button type="submit" id="submitBtn">Send My Report For Review</button>
        </div>
    </form>

    <div class="foot">
        Questions? Call <a href="tel:+17189267806" style="color:var(--accent-yellow)">(718) 926-7806</a><br>
        <a href="{{ route('services') }}">← Back to programs</a>
    </div>
</div>

<script>
    document.getElementById('reviewForm').addEventListener('submit', function () {
        var btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.textContent = 'Uploading your report…';
    });
</script>
</body>
</html>
