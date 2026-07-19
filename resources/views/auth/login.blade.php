<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login · Inventory Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<main class="login-page">
    <section class="login-art">
        <div class="login-brand">
            <img src="{{ asset('uploads/admins/logo.png') }}" alt="Logo" class="logo-symbol">
            {{-- <div><b>Name</b><small>Management System</small></div> --}}
        </div>
        <div class="boxes"><i></i><i></i><i></i></div>
        <div class="art-copy">
            <h1>Inventory Management System</h1>
            {{-- <p>Everything you need to keep your inventory moving.</p> --}}
        </div>
    </section>
    <section class="login-panel">
        <form method="POST" action="{{ route('login.submit') }}">@csrf
            <span class="eyebrow">INVENTORY MANAGEMENT</span>
            <h2>Welcome back</h2>
            <p>Enter your details to access your workspace.</p>
            @if($errors->any())<div class="alert error">{{ $errors->first() }}</div>@endif
            <label>Email address
                <input type="email" name="email" value="{{ old('email','admin@stockly.test') }}" required autofocus>
            </label>
            <label>Password
                <div class="password">
                    <input id="password" type="password" name="password" value="password" required>
                    <button type="button" onclick="togglePassword()">Show</button>
                </div>
            </label>
            <div class="form-row">
                <label class="check"><input type="checkbox" name="remember"> Remember me</label>
                <a href="#">Forgot password?</a>
            </div>
            <button class="primary login-button">Sign in</button>
            <small class="demo">Demo: admin@stockly.test / password</small>
        </form>
    </section>
</main>
<script src="{{ asset('js/app.js') }}"></script>
</body></html>