<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign In — Genius Credit Boutique</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #000; color: #fff; min-height: 100vh;
            display: flex; align-items: center; justify-content: center; padding: 24px;
            position: relative; overflow: hidden;
        }
        body::before {
            content: ''; position: absolute; inset: -50%;
            background:
                radial-gradient(circle at 25% 30%, rgba(255,235,59,.10) 0%, transparent 45%),
                radial-gradient(circle at 75% 70%, rgba(229,57,53,.10) 0%, transparent 45%);
            animation: drift 22s ease-in-out infinite alternate;
        }
        @keyframes drift {
            0%   { transform: translate(0,0) scale(1); }
            100% { transform: translate(-4%, 4%) scale(1.08); }
        }
        .card {
            position: relative; z-index: 1; width: 100%; max-width: 420px;
            background: #131313; border: 1px solid #333; border-radius: 16px;
            padding: 40px 34px; box-shadow: 0 24px 70px rgba(0,0,0,.6);
        }
        .brand { text-align: center; margin-bottom: 30px; }
        .brand h1 { font-size: 21px; font-weight: 900; color: #E53935; letter-spacing: -0.4px; line-height: 1.3; }
        .brand p { font-size: 11px; color: #b0b0b0; text-transform: uppercase; letter-spacing: 1.8px; margin-top: 6px; }
        label { display: block; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #b0b0b0; margin-bottom: 6px; }
        input[type=email], input[type=password] {
            width: 100%; padding: 12px 14px; background: #000; border: 1px solid #333;
            border-radius: 8px; color: #fff; font-family: inherit; font-size: 15px; outline: none;
            transition: border-color .15s ease;
        }
        input:focus { border-color: #FFEB3B; }
        .field { margin-bottom: 18px; }
        .remember { display: flex; align-items: center; gap: 8px; margin-bottom: 22px; }
        .remember input { width: 15px; height: 15px; accent-color: #FFEB3B; }
        .remember label { margin: 0; text-transform: none; letter-spacing: 0; font-size: 13px; font-weight: 500; color: #b0b0b0; }
        button {
            width: 100%; padding: 13px; background: #FFEB3B; color: #000; border: 0;
            border-radius: 8px; font-family: inherit; font-size: 14px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 1px; cursor: pointer; transition: background .15s ease;
        }
        button:hover { background: #ffe000; }
        .alert {
            padding: 11px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; margin-bottom: 20px;
            background: rgba(229,57,53,.1); border: 1px solid rgba(229,57,53,.4); color: #ff8a85;
        }
        .alert-ok { background: rgba(37,211,102,.1); border-color: rgba(37,211,102,.4); color: #25D366; }
        .foot { text-align: center; margin-top: 24px; font-size: 12px; color: #666; }
        .foot a { color: #b0b0b0; text-decoration: none; }
        .foot a:hover { color: #FFEB3B; }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <h1>GENIUS CREDIT BOUTIQUE</h1>
            <p>Operations Dashboard</p>
        </div>

        @if($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-ok">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>

            <div class="remember">
                <input type="checkbox" id="remember" name="remember" value="1">
                <label for="remember">Keep me signed in</label>
            </div>

            <button type="submit">Sign In</button>
        </form>

        <div class="foot"><a href="{{ url('/') }}">← Back to website</a></div>
    </div>
</body>
</html>
