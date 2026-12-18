<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Create Account | FORMLY</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
            background: #FFFFFF;
            color: #19172B;
            min-height: 100vh;
        }

        .auth-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
        }

        /* LEFT PANEL */
        .brand-panel {
            background: #EEE9FF;
            padding: 48px 56px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #19172B;
        }

        .logo-icon {
            width: 36px;
            height: 36px;
            background: #6C4CF1;
            color: white;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
        }

        .brand-content {
            max-width: 480px;
            margin: auto 0;
            padding: 60px 0;
        }

        .brand-content h1 {
            font-size: clamp(36px, 4vw, 52px);
            line-height: 1.15;
            letter-spacing: -2px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .brand-content h1 span {
            color: #6C4CF1;
        }

        .brand-content p {
            font-size: 15px;
            line-height: 1.8;
            color: #77718F;
            max-width: 390px;
        }

        .preview-card {
            background: #FFFFFF;
            border-radius: 18px;
            padding: 25px;
            max-width: 390px;
            box-shadow: 0 15px 45px rgba(74, 52, 150, 0.08);
            transform: rotate(-2deg);
        }

        .preview-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .preview-title {
            font-size: 14px;
            font-weight: 700;
        }

        .preview-badge {
            background: #EEE9FF;
            color: #6C4CF1;
            font-size: 10px;
            font-weight: 700;
            padding: 6px 10px;
            border-radius: 20px;
        }

        .preview-line {
            height: 9px;
            background: #F0EEF5;
            border-radius: 20px;
            margin-bottom: 12px;
        }

        .preview-line.short {
            width: 65%;
        }

        .preview-field {
            border: 1px solid #EEEAF7;
            border-radius: 9px;
            padding: 13px;
            margin-top: 18px;
            color: #A7A2B5;
            font-size: 11px;
        }

        .preview-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }

        .preview-dots {
            display: flex;
            gap: 5px;
        }

        .preview-dots span {
            width: 6px;
            height: 6px;
            background: #D9D2F5;
            border-radius: 50%;
        }

        .preview-dots span:first-child {
            background: #6C4CF1;
        }

        .preview-button {
            background: #6C4CF1;
            color: white;
            border-radius: 7px;
            padding: 9px 17px;
            font-size: 10px;
            font-weight: 700;
        }

        .brand-footer {
            font-size: 12px;
            color: #918BA7;
        }

        /* RIGHT PANEL */
        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 30px;
        }

        .form-container {
            width: 100%;
            max-width: 410px;
        }

        .mobile-logo {
            display: none;
        }

        .form-heading {
            margin-bottom: 30px;
        }

        .form-heading h2 {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1.2px;
            margin-bottom: 9px;
        }

        .form-heading p {
            color: #89859A;
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            height: 49px;
            border: 1px solid #E8E6EF;
            border-radius: 10px;
            padding: 0 15px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: #19172B;
            transition: 0.2s;
            background: #FFFFFF;
        }

        .form-control::placeholder {
            color: #B7B3C4;
        }

        .form-control:focus {
            border-color: #8B78F8;
            box-shadow: 0 0 0 3px rgba(108, 76, 241, 0.09);
        }

        .password-input {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #6C4CF1;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            padding: 14px 10px;
            cursor: pointer;
        }

        .terms {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin: 20px 0;
            font-size: 11px;
            color: #89859A;
            line-height: 1.7;
        }

        .terms input {
            accent-color: #6C4CF1;
            margin-top: 3px;
            cursor: pointer;
        }

        .terms a {
            color: #6C4CF1;
            text-decoration: none;
            font-weight: 700;
        }

        .error-message {
            display: none;
            background: #FFF0F0;
            border: 1px solid #FFDADA;
            color: #D14343;
            border-radius: 9px;
            padding: 11px 13px;
            font-size: 11px;
            margin-bottom: 17px;
            line-height: 1.5;
        }

        .success-message {
            display: none;
            background: #EFFBF3;
            border: 1px solid #D1F0DA;
            color: #218348;
            border-radius: 9px;
            padding: 11px 13px;
            font-size: 11px;
            margin-bottom: 17px;
        }

        .submit-button {
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 10px;
            background: #6C4CF1;
            color: #FFFFFF;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .submit-button:hover {
            background: #5940D2;
            transform: translateY(-1px);
        }

        .submit-button:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
        }

        .form-bottom {
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
            color: #89859A;
        }

        .form-bottom a {
            color: #6C4CF1;
            text-decoration: none;
            font-weight: 700;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 25px 0;
            color: #B0ACBC;
            font-size: 10px;
        }

        .divider::before,
        .divider::after {
            content: "";
            height: 1px;
            background: #EEEAF3;
            flex: 1;
        }

        @media (max-width: 850px) {
            .auth-wrapper {
                grid-template-columns: 1fr;
            }

            .brand-panel {
                display: none;
            }

            .form-panel {
                min-height: 100vh;
                padding: 35px 24px;
            }

            .form-container {
                max-width: 430px;
            }

            .mobile-logo {
                display: flex;
                align-items: center;
                gap: 9px;
                margin-bottom: 55px;
            }

            .mobile-logo .brand-logo {
                font-size: 21px;
            }
        }

        @media (max-width: 480px) {
            .form-heading h2 {
                font-size: 27px;
            }

            .form-panel {
                padding: 25px 22px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">

        <!-- LEFT BRAND PANEL -->
        <section class="brand-panel">

            <div class="brand-logo">
                <div class="logo-icon">f.</div>
                FORMLY
            </div>

            <div class="brand-content">
                <h1>
                    Bring your<br>
                    event ideas <span>to life.</span>
                </h1>

                <p>
                    Mulai buat formulir pendaftaran event dengan lebih mudah.
                    Kelola pertanyaan, kumpulkan respons, dan pantau pendaftaran
                    dalam satu tempat.
                </p>

                <div class="preview-card" style="margin-top: 45px;">
                    <div class="preview-top">
                        <div class="preview-title">Event Registration</div>
                        <div class="preview-badge">LIVE PREVIEW</div>
                    </div>

                    <div class="preview-line" style="width: 85%;"></div>
                    <div class="preview-line short"></div>

                    <div class="preview-field">
                        Full Name
                    </div>

                    <div class="preview-field">
                        Email Address
                    </div>

                    <div class="preview-footer">
                        <div class="preview-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>

                        <div class="preview-button">Continue →</div>
                    </div>
                </div>
            </div>

            <div class="brand-footer">
                © {{ date('Y') }} FORMLY. All rights reserved.
            </div>

        </section>

        <!-- RIGHT REGISTER PANEL -->
        <main class="form-panel">
            <div class="form-container">

                <div class="mobile-logo">
                    <div class="brand-logo">
                        <div class="logo-icon">f.</div>
                        FORMLY
                    </div>
                </div>

                <div class="form-heading">
                    <h2>Create your account</h2>
                    <p>
                        Daftar sekarang dan mulai kelola formulir event
                        kamu dengan lebih praktis.
                    </p>
                </div>

                <div class="error-message" id="errorMessage"></div>
                <div class="success-message" id="successMessage"></div>

                <form id="registerForm" novalidate>

                    @csrf

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control"
                            placeholder="Masukkan nama lengkap"
                            autocomplete="name"
                            required
                            maxlength="100"
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control password-input"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                minlength="8"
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

                    <div class="form-group">
                        <label for="passwordConfirmation">
                            Confirm Password
                        </label>

                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="passwordConfirmation"
                                name="passwordConfirmation"
                                class="form-control password-input"
                                placeholder="Masukkan ulang password"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                id="toggleConfirmPassword"
                            >
                                Show
                            </button>
                        </div>
                    </div>

                    <label class="terms">
                        <input
                            type="checkbox"
                            id="terms"
                            required
                        >

                        <span>
                            Saya menyetujui
                            <a href="#" id="termsLink">syarat dan ketentuan</a>
                            penggunaan FORMLY.
                        </span>
                    </label>

                    <button
                        type="submit"
                        class="submit-button"
                        id="registerButton"
                    >
                        Create Account
                    </button>

                </form>

                <div class="divider">OR</div>

                <div class="form-bottom">
                    Already have an account?
                    <a href="{{ route('login') }}">Sign In</a>
                </div>

            </div>
        </main>

    </div>
</body>
</html>
