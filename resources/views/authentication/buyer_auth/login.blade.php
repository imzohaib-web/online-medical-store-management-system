<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MediStore</title>
    @vite(['resources/css/app_theme.css'])
</head>

<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <a href="/" class="auth-logo">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    <span>MedStore</span>
                </a>
                <h1 class="auth-title">Welcome Back</h1>
                <p class="auth-subtitle">Sign in to access your account</p>
            </div>

            <form method="post" action="{{ route('admin.authLogin') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email"
                        required autocomplete="email">
                    @if($errors->has('email'))
                        <span
                            style="color: var(--danger); font-size: 0.75rem; margin-top: 0.25rem; display: block;">{{ $errors->first('email') }}</span>
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-input"
                        placeholder="Enter your password" required autocomplete="current-password">
                    @if($errors->has('password'))
                        <span
                            style="color: var(--danger); font-size: 0.75rem; margin-top: 0.25rem; display: block;">{{ $errors->first('password') }}</span>
                    @endif
                </div>

                @if ($errors->has('login_error'))
                    <div
                        style="background: #fef2f2; color: #b91c1c; padding: 0.75rem; border-radius: var(--radius-sm); font-size: 0.875rem; margin-bottom: 1.25rem;">
                        {{ $errors->first('login_error') }}
                    </div>
                @endif

                <button type="submit" class="btn btn-primary" style="width: 100%;">Sign In</button>
            </form>

            <div class="auth-footer">
                <p>Don't have an account? <a href="{{ route('buyer.registerationForm') }}">Create Account</a></p>
            </div>
        </div>
    </div>
</body>

</html>