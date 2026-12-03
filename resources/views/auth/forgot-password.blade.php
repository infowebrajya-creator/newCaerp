<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — {{ config('brand.app_name', 'WebRajya ERP') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset(config('brand.favicon_path', '/images/favicon.ico')) }}">
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="min-vh-100 d-flex align-items-center justify-content-center p-3" style="background-color: var(--ca-bg);">
<div class="container" style="max-width: 440px;">
    <div class="ca-card p-4 p-md-5 bg-white">
        <div class="mb-4">
            <x-ca-logo :size="36" />
        </div>
        <h1 class="h4 fw-medium mb-1" style="color: var(--ca-ink); letter-spacing: -0.015em;">Forgot password</h1>
        <p class="text-muted small mb-4">Enter your account email and we will send a password reset link</p>

        @if(session('success'))
            <div class="alert alert-success small">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger small">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label fw-medium">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg" required autofocus placeholder="name@firm.in">
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100 fw-medium">Send Reset Link</button>
        </form>

        <div class="mt-3 text-center">
            <a href="{{ route('login') }}" class="small text-decoration-none text-muted">Back to Sign In</a>
        </div>
    </div>
</div>
</body>
</html>
