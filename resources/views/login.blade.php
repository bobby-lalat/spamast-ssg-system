<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPAMAST SSG</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #050507, #1a0b33);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #e4e4ef;
        }
        .card {
            background: #14141c;
            border: 1px solid #2a2a3a;
            width: 100%;
            max-width: 420px;
            padding: 40px 36px;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(139, 92, 246, 0.25);
        }
        .brand { text-align: center; margin-bottom: 28px; }
        .brand h2 { color: #a78bfa; font-size: 26px; }
        .brand span {
            display: block;
            font-size: 11px;
            letter-spacing: 3px;
            color: #a1a1b5;
            margin-top: 4px;
        }
        h1 { font-size: 22px; color: #ede9fe; margin-bottom: 6px; }
        .sub { color: #a1a1b5; font-size: 14px; margin-bottom: 24px; }
        label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px; }
        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #3a3a4d;
            background: #0e0e14;
            color: #ede9fe;
            border-radius: 10px;
            font-size: 15px;
            margin-bottom: 18px;
            outline: none;
        }
        input:focus { border-color: #8b5cf6; box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.3); }
        button {
            width: 100%;
            padding: 13px;
            background: #8b5cf6;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover { background: #6d28d9; }
        .error {
            background: #3b1219;
            color: #fca5a5;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 18px;
        }
        .switch { text-align: center; margin-top: 20px; font-size: 14px; color: #a1a1b5; }
        .switch a { color: #a78bfa; font-weight: 600; text-decoration: none; }
        .success { background: #12301f; color: #86efac; padding: 10px 14px; border-radius: 10px; font-size: 14px; margin-bottom: 18px; }
        .remember { display: flex; align-items: center; gap: 8px; font-weight: 500; margin-bottom: 18px; }
        .remember input { width: auto; margin: 0; }
        .back { display: block; text-align: center; margin-top: 14px; font-size: 13px; color: #a1a1b5; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <h2>SPAMAST SSG</h2>
            <span>EVENT MANAGEMENT SYSTEM</span>
        </div>

        <h1>Welcome back</h1>
        <p class="sub">Log in to your account to continue.</p>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>

            <label class="remember"><input type="checkbox" name="remember" value="1"> Remember me</label>

            <button type="submit">Login</button>
        </form>

        <p class="switch">No account yet? <a href="{{ route('register') }}">Register here</a></p>
        <a class="back" href="{{ route('home') }}">&larr; Back to home</a>
    </div>
</body>
</html>
