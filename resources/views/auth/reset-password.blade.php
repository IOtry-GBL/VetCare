<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - VetCare Clinic</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 1rem; background: linear-gradient(135deg, #edf3f6, #f9f4ee); color: #17313d; font-family: "Aptos", "Segoe UI", sans-serif; }
        .auth-card { width: min(100%, 440px); padding: 2rem; border: 1px solid rgba(23, 49, 61, .12); border-radius: 1.5rem; background: rgba(255,255,255,.9); box-shadow: 0 24px 60px rgba(23,49,61,.12); }
        h1 { margin: 0; font-size: 1.65rem; }
        p { color: #5f6f7d; }
        label { display: block; margin: 1rem 0 .45rem; font-weight: 700; }
        input { width: 100%; min-height: 48px; box-sizing: border-box; padding: .75rem .9rem; border: 1px solid rgba(23,49,61,.2); border-radius: .8rem; }
        .password-field { position: relative; }
        .password-field input { padding-right: 4.75rem; }
        .password-toggle { position: absolute; right: .65rem; top: 50%; transform: translateY(-50%); width: 2.25rem; height: 2.25rem; display: grid; place-items: center; padding: 0; border: 0; background: transparent; color: #0d6475; cursor: pointer; }
        .password-toggle svg { width: 1.25rem; height: 1.25rem; }
        .password-toggle .eye-open, .password-toggle.is-visible .eye-closed { display: none !important; }
        .password-toggle .eye-closed, .password-toggle.is-visible .eye-open { display: block !important; }
        .password-toggle [hidden] { display: none !important; }
        button[type="submit"] { width: 100%; min-height: 48px; margin-top: 1.25rem; border: 0; border-radius: .8rem; background: linear-gradient(135deg, #0f8b8d, #0d6475); color: #fff; font-weight: 700; cursor: pointer; }
        .error { margin: 1rem 0; padding: .8rem; border-radius: .7rem; background: #fcebea; color: #8f322e; }
        a { display: block; margin-top: 1rem; color: #0d6475; font-weight: 700; text-align: center; text-decoration: none; }
    </style>
</head>
<body>
    <main class="auth-card">
        <h1>Choose a new password</h1>
        <p>Set a new password for your account.</p>

        @if ($errors->any())
            <div class="error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <label for="email">Email Address</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required>

            <label for="password">New Password</label>
            <div class="password-field">
                <input id="password" name="password" type="password" autocomplete="new-password" required>
                <button type="button" class="password-toggle" data-password-toggle="password" aria-controls="password" aria-label="Show password" title="Show password"><svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path><circle cx="12" cy="12" r="2.5"></circle></svg><svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"></path><path d="M10.6 6.2A9.8 9.8 0 0 1 12 6c6 0 9.5 6 9.5 6a16 16 0 0 1-2.1 2.8"></path><path d="M6.6 6.6C4 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.2 0 2.3-.2 3.3-.6"></path></svg></button>
            </div>

            <label for="password_confirmation">Confirm New Password</label>
            <div class="password-field">
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                <button type="button" class="password-toggle" data-password-toggle="password_confirmation" aria-controls="password_confirmation" aria-label="Show password" title="Show password"><svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path><circle cx="12" cy="12" r="2.5"></circle></svg><svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"></path><path d="M10.6 6.2A9.8 9.8 0 0 1 12 6c6 0 9.5 6 9.5 6a16 16 0 0 1-2.1 2.8"></path><path d="M6.6 6.6C4 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.2 0 2.3-.2 3.3-.6"></path></svg></button>
            </div>

            <button type="submit">Reset Password</button>
        </form>

        <a href="{{ route('login') }}">Back to Login</a>
    </main>
    <script>
        document.querySelectorAll('[data-password-toggle] svg').forEach((icon) => {
            icon.removeAttribute('hidden');
        });

        document.addEventListener('click', (event) => {
            const button = event.target.closest('[data-password-toggle]');
            if (!button) {
                return;
            }

            const input = document.getElementById(button.dataset.passwordToggle);
            const willBeVisible = input.type === 'password';
            input.type = willBeVisible ? 'text' : 'password';
            button.classList.toggle('is-visible', willBeVisible);
            button.setAttribute('aria-pressed', String(willBeVisible));
            button.setAttribute('aria-label', willBeVisible ? 'Hide password' : 'Show password');
            button.title = willBeVisible ? 'Hide password' : 'Show password';
        });
    </script>
</body>
</html>
