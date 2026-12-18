<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login | FORMLY</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #19172B;
            background: #fff;
            min-height: 100vh;
        }

        .login-wrapper {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* LEFT PANEL */
        .brand-panel {
            background: #EEE9FF;
            padding: 48px 7%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #19172B;
        }

        .logo-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #6C4CF1;
            display: grid;
            place-items: center;
            color: white;
            font-size: 20px;
        }

        .brand-content {
            max-width: 510px;
            position: relative;
            z-index: 1;
            margin: 65px auto;
        }

        .brand-label {
            color: #6C4CF1;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            margin-bottom: 22px;
        }

        .brand-content h1 {
            font-size: clamp(35px, 4vw, 55px);
            line-height: 1.18;
            letter-spacing: -2px;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .brand-content h1 span {
            color: #6C4CF1;
        }

        .brand-description {
            color: #77728C;
            font-size: 15px;
            line-height: 1.9;
            max-width: 410px;
        }

        /* FORM MOCKUP */
        .form-preview {
            background: white;
            border: 1px solid #e6e0fa;
            border-radius: 17px;
            padding: 23px;
            margin-top: 45px;
            max-width: 390px;
            box-shadow: 0 20px 50px rgba(71, 49, 150, 0.08);
            transform: rotate(-2deg);
        }

        .preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 23px;
        }

        .preview-title {
            font-size: 13px;
            font-weight: 700;
        }

        .preview-badge {
            background: #EEE9FF;
            color: #6C4CF1;
            font-size: 10px;
            padding: 6px 10px;
            border-radius: 20px;
            font-weight: 700;
        }

        .preview-line {
            height: 8px;
            background: #F0EEF5;
            border-radius: 10px;
            margin-bottom: 12px;
        }

        .preview-line.short {
            width: 55%;
        }

        .preview-input {
            height: 37px;
            border: 1px solid #E8E5F0;
            border-radius: 7px;
            margin: 10px 0 19px;
        }

        .preview-button {
            background: #6C4CF1;
            color: white;
            border-radius: 7px;
            text-align: center;
            padding: 11px;
            font-size: 11px;
            font-weight: 700;
        }

        .brand-footer {
            color: #938BAA;
            font-size: 11px;
        }

        /* RIGHT PANEL */
        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 30px;
        }

        .login-container {
            width: 100%;
            max-width: 390px;
        }

        .mobile-logo {
            display: none;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading h2 {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 10px;
        }

        .form-heading p {
            color: #888397;
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            height: 49px;
            border: 1px solid #E7E4EF;
            border-radius: 9px;
            padding: 0 15px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: #19172B;
            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: #6C4CF1;
            box-shadow: 0 0 0 3px rgba(108, 76, 241, 0.09);
        }

        .form-group input::placeholder {
            color: #B5B1C1;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            right: 3px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #6C4CF1;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            padding: 14px 10px;
            cursor: pointer;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 5px 0 25px;
            font-size: 11px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #77728C;
        }

        .remember input {
            accent-color: #6C4CF1;
        }

        .form-options a,
        .register-link a {
            color: #6C4CF1;
            text-decoration: none;
            font-weight: 700;
        }

        .login-button {
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 9px;
            background: #6C4CF1;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #5838DF;
            transform: translateY(-1px);
        }

        .login-button:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
        }

        .error-message {
            display: none;
            background: #FFF0F0;
            color: #D14343;
            padding: 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 18px;
            line-height: 1.6;
        }

        .register-link {
            text-align: center;
            color: #898496;
            font-size: 12px;
            margin-top: 26px;
        }

        .form-divider {
            border: none;
            border-top: 1px solid #F0EEF5;
            margin: 28px 0;
        }

        .secure-note {
            text-align: center;
            color: #AAA5B5;
            font-size: 10px;
        }

        @media (max-width: 850px) {
            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .brand-panel {
                display: none;
            }

            .form-panel {
                min-height: 100vh;
                padding: 35px 25px;
            }

            .login-container {
                max-width: 420px;
            }

            .mobile-logo {
                display: flex;
                margin-bottom: 55px;
            }

            .form-heading h2 {
                font-size: 27px;
            }
        }

        @media (max-width: 420px) {
            .form-panel {
                padding: 25px 22px;
            }

            .mobile-logo {
                margin-bottom: 45px;
            }
        }
    </style>
</head>

<body>
<div class="login-wrapper">

    <!-- LEFT PANEL -->
    <section class="brand-panel">

        <div class="brand-logo">
            <div class="logo-icon">F</div>
            FORMLY
        </div>

        <div class="brand-content">
            <div class="brand-label">FORMLY PLATFORM</div>

            <h1>
                Every event<br>
                starts with <span>a form.</span>
            </h1>

            <p class="brand-description">
                Buat formulir pendaftaran event dengan mudah,
                kelola peserta, dan pantau seluruh respons
                dalam satu platform.
            </p>

            <div class="form-preview">
                <div class="preview-header">
                    <div class="preview-title">Event Registration</div>
                    <div class="preview-badge">Published</div>
                </div>

                <div class="preview-line short"></div>
                <div class="preview-input"></div>

                <div class="preview-line short"></div>
                <div class="preview-input"></div>

                <div class="preview-line short"></div>
                <div class="preview-input"></div>

                <div class="preview-button">Submit Registration</div>
            </div>
        </div>

        <div class="brand-footer">
            © 2026 FORMLY. All rights reserved.
        </div>

    </section>

    <!-- RIGHT PANEL -->
    <section class="form-panel">

        <div class="login-container">

            <div class="brand-logo mobile-logo">
                <div class="logo-icon">F</div>
                FORMLY
            </div>

            <div class="form-heading">
                <h2>Welcome back!</h2>
                <p>Masuk ke akun FORMLY kamu untuk melanjutkan.</p>
            </div>

            <div class="error-message" id="errorMessage"></div>

            <form id="loginForm" novalidate>

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input
                        type="email"
                        id="email"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                        >
                            Show
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember">
                        <input type="checkbox" id="remember">
                        Ingat saya
                    </label>

                    <a href="#" id="forgotPassword">Lupa password?</a>
                </div>

                <button type="submit" class="login-button" id="loginButton">
                    Sign In
                </button>

            </form>

            <div class="register-link">
                Belum memiliki akun?
                <a href="{{ route('register') }}">Buat akun</a>
            </div>

            <hr class="form-divider">

            <div class="secure-note">
                Secure authentication powered by Firebase.
            </div>

        </div>

    </section>

</div>
</body>
</html>
