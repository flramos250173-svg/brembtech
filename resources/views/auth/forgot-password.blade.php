<style>
    .forgot-wrapper {
        min-height: calc(100vh - 100px);
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 30px 16px;
        box-sizing: border-box;
    }

    .forgot-card {
        width: 100%;
        max-width: 440px;
        padding: 35px;
        background: #fff;
        border: 1px solid #e1e1e1;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
        box-sizing: border-box;
    }

    .forgot-card h1 {
        margin: 0 0 12px;
        text-align: center;
        font-size: 28px;
        color: #111;
    }

    .forgot-description {
        margin: 0 0 25px;
        text-align: center;
        color: #666;
        font-size: 14px;
        line-height: 1.6;
    }

    .forgot-card .form-group {
        margin-bottom: 20px;
    }

    .forgot-card label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        color: #333;
    }

    .forgot-card input[type="email"] {
        display: block;
        width: 100%;
        min-height: 46px;
        padding: 12px 13px;
        border: 1px solid #ccc;
        border-radius: 8px;
        background: #fff;
        font-size: 14px;
        box-sizing: border-box;
        outline: none;
    }

    .forgot-card input[type="email"]:focus {
        border-color: #5145e5;
        box-shadow: 0 0 0 3px rgba(81, 69, 229, 0.12);
    }

    .forgot-card .error-message {
        margin-top: 6px;
        color: #dc2626;
        font-size: 13px;
    }

    .forgot-card .success-message {
        margin-bottom: 18px;
        padding: 12px;
        border-radius: 8px;
        background: #ecfdf5;
        color: #166534;
        font-size: 14px;
    }

    .forgot-card .submit-button {
        display: block;
        width: 100%;
        min-height: 46px;
        padding: 12px;
        border: none;
        border-radius: 8px;
        background: #5145e5;
        color: #fff;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
    }

    .forgot-card .submit-button:hover {
        background: #4035c7;
    }

    .forgot-card .back-link {
        display: block;
        margin-top: 22px;
        text-align: center;
        color: #5145e5;
        text-decoration: none;
        font-size: 14px;
    }

    .forgot-card .back-link:hover {
        text-decoration: underline;
    }

    @media (max-width: 480px) {
        .forgot-card {
            padding: 25px 20px;
        }
    }
</style>

<div class="forgot-wrapper">
    <div class="forgot-card">

        <h1>Reset Password</h1>

        <p class="forgot-description">
            Nakalimutan mo ang password mo?
            Ilagay ang email address mo para humiling
            ng password reset link.
        </p>

        @if (session('status'))
            <div class="success-message">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST"
              action="{{ route('password.email') }}" data-firebase-reset>
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your registered email"
                    autocomplete="email"
                    required
                    autofocus
                >

                @error('email')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="submit-button">
                Send Reset Link
            </button>
        </form>
        <div id="firebase-auth-status" class="success-message" role="status" aria-live="polite" hidden></div>

        <a href="{{ route('login') }}" class="back-link">
            ← Back to Login
        </a>

    </div>
</div>
<script>window.firebaseConfig = @js(config('firebase.web'));</script>
<script type="module" src="{{ asset('js/firebase-auth.js?v=2') }}"></script>

