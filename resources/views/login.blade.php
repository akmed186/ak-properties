<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — AK Properties Student Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --slate-900: #0f172a;
            --slate-800: #1e293b;
            --slate-600: #475569;
            --slate-400: #94a3b8;
            --slate-200: #e2e8f0;
            --slate-50: #f8fafc;
            --blue-600: #2563eb;
            --blue-700: #1d4ed8;
            --blue-50: #eff6ff;
            --blue-border: #bfdbfe;
            --error-bg: #fef2f2;
            --error-border: #fecaca;
            --error-text: #991b1b;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100vh;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
            background-color: var(--white);
            color: var(--slate-900);
            -webkit-font-smoothing: antialiased;
        }

        /* Fixed Split-Screen Viewport Shell */
        .auth-shell {
            display: grid;
            grid-template-columns: 1.25fr 1fr;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
        }

        /* Left Side: Fixed High-Grade Context Imagery */
        .auth-viewport-media {
            position: relative;
            background-color: var(--slate-900);
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px 56px;
        }

        .auth-viewport-media img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            opacity: 0.4;
            transform: scale(1.02);
            transition: transform 10s ease-out;
        }

        .auth-viewport-media:hover img {
            transform: scale(1);
        }

        .media-brand-top {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .media-brand-logo {
            width: 36px;
            height: 36px;
            background: var(--white);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--slate-900);
            font-size: 0.95rem;
            letter-spacing: -0.5px;
        }

        .media-brand-name {
            color: var(--white);
            font-weight: 600;
            font-size: 1.05rem;
            letter-spacing: -0.01em;
        }

        .media-caption-box {
            position: relative;
            z-index: 2;
            max-width: 480px;
        }

        .media-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--white);
            margin-bottom: 16px;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .media-caption-box h2 {
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--white);
            line-height: 1.15;
            letter-spacing: -0.03em;
            margin-bottom: 12px;
        }

        .media-caption-box p {
            color: var(--slate-400);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* Right Side: Controlled Scrollable Form Area */
        .auth-viewport-form {
            height: 100vh;
            background-color: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 12%;
            overflow-y: auto;
        }

        .form-content-wrap {
            width: 100%;
            max-width: 380px;
            margin: 0 auto;
        }

        .form-header-title {
            margin-bottom: 28px;
        }

        .form-header-title h1 {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--slate-900);
            letter-spacing: -0.02em;
            margin-bottom: 6px;
        }

        .form-header-title p {
            color: var(--slate-600);
            font-size: 0.9rem;
        }

        /* Server State Indicators */
        .alert-error {
            background-color: var(--error-bg);
            border: 1px solid var(--error-border);
            color: var(--error-text);
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.4;
        }

        .alert-error svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* Credentials Notice Box */
        .demo-credentials {
            background-color: var(--blue-50);
            border: 1px solid var(--blue-border);
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 20px;
            font-size: 0.825rem;
            color: var(--slate-800);
        }

        .demo-credentials span {
            display: block;
            font-weight: 600;
            color: var(--blue-700);
            margin-bottom: 4px;
        }

        /* Form Architecture */
        .field-group {
            margin-bottom: 18px;
        }

        .field-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--slate-800);
            margin-bottom: 6px;
        }

        .field-input-wrap {
            position: relative;
        }

        .field-group input {
            width: 100%;
            padding: 11px 14px;
            background-color: var(--white);
            border: 1px solid var(--slate-200);
            border-radius: 8px;
            font-size: 0.9rem;
            color: var(--slate-900);
            font-family: inherit;
            transition: all 0.2s ease;
        }

        .field-group input:hover {
            border-color: var(--slate-400);
        }

        .field-group input:focus {
            outline: none;
            border-color: var(--blue-600);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .field-error-text {
            color: var(--error-text);
            font-size: 0.775rem;
            margin-top: 5px;
        }

        .form-controls-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.825rem;
            margin-bottom: 22px;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--slate-600);
            cursor: pointer;
            user-select: none;
        }

        .checkbox-container input {
            accent-color: var(--blue-600);
            width: 15px;
            height: 15px;
            border-radius: 4px;
        }

        .forgot-link {
            color: var(--blue-600);
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background-color: var(--slate-900);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 0.925rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .submit-btn:hover {
            background-color: var(--blue-600);
        }

        .form-divider {
            margin: 20px 0;
            border-bottom: 1px solid var(--slate-200);
        }

        .form-footer-action {
            text-align: center;
            font-size: 0.85rem;
            color: var(--slate-600);
        }

        .form-footer-action a {
            color: var(--blue-600);
            text-decoration: none;
            font-weight: 600;
        }

        .form-footer-action a:hover {
            text-decoration: underline;
        }

        .back-home-link {
            display: inline-block;
            margin-top: 18px;
            font-size: 0.8rem;
            color: var(--slate-600);
            text-decoration: none;
            transition: color 0.15s;
        }

        .back-home-link:hover {
            color: var(--slate-900);
        }

        /* Responsive Breakpoints for Mobile Viewports */
        @media (max-width: 960px) {
            html, body {
                height: auto;
                overflow: auto;
            }
            .auth-shell {
                display: block;
                height: auto;
            }
            .auth-viewport-media {
                display: none;
            }
            .auth-viewport-form {
                height: 100vh;
                padding: 40px 24px;
            }
        }
    </style>
</head>
<body>

    <div class="auth-shell">
        <!-- Left Section: Pinned High-Grade Media Environment -->
        <div class="auth-viewport-media">
            <img src="https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=1400&q=85" alt="Campus Property Accommodation">
            
            <div class="media-brand-top">
                <div class="media-brand-logo">AK</div>
                <div class="media-brand-name">AK Properties Group</div>
            </div>

            <div class="media-caption-box">
                <h2>Secure, Verified University Housing</h2>
                <p>Manage your room assignments, track quarterly leasing updates, and submit formal maintenance reports through a singular authorized portal.</p>
            </div>
        </div>

        <!-- Right Section: Clean Form Area -->
        <div class="auth-viewport-form">
            <div class="form-content-wrap">
                <div class="form-header-title">
                    <h1>Portal Sign In</h1>
                    <p>Enter your institutional credentials to continue.</p>
                </div>

                <!-- Laravel Blade Error Handling Display -->
                @if ($errors->any())
                    <div class="alert-error">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>{{ $errors->first() ?: 'Authentication failed. Please verify your login details.' }}</span>
                    </div>
                @endif

                <div class="demo-credentials">
                    <span>System Demo Test Access:</span>
                    Email: admin@gmail.com<br>
                    Password: admin
                </div>

                <form action="/login" method="POST">
                    @csrf 

                    <div class="field-group">
                        <label for="email">Email Address</label>
                        <div class="field-input-wrap">
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                value="{{ old('email') }}"
                                placeholder="name@university.edu"
                                required
                            >
                        </div>
                        @error('email')
                            <div class="field-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="password">Password</label>
                        <div class="field-input-wrap">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                placeholder="••••••••"
                                required
                            >
                        </div>
                        @error('password')
                            <div class="field-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-controls-row">
                        <label class="checkbox-container">
                            <input type="checkbox" name="remember"> Remember this device
                        </label>
                        <a href="/password/reset" class="forgot-link">Forgot password?</a>
                    </div>

                    <button type="submit" class="submit-btn">Authorize Session</button>
                </form>

                <div class="form-divider"></div>

                <div class="form-footer-action">
                    New student allocation? <a href="/register">Register account</a>
                </div>

                <div>
                    <a href="/" class="back-home-link">← Return to Public Homepage</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>