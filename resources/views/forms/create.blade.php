<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Create Form | FORMLY</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #F8F7FC;
            color: #19172B;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            flex-shrink: 0;
            background: #FFFFFF;
            border-right: 1px solid #EFEDF5;
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 10px;
            margin-bottom: 48px;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: #6C4CF1;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            font-weight: 800;
        }

        .brand-name {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .nav-label {
            color: #A09BAF;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 0 12px;
            margin-bottom: 13px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #777387;
            margin-bottom: 5px;
        }

        .nav-link.active {
            background: #F0ECFF;
            color: #6C4CF1;
        }

        .nav-icon {
            width: 19px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
            border-top: 1px solid #EFEDF5;
        }

        .help-card {
            background: #F6F3FF;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 20px;
        }

        .help-card h4 {
            font-size: 12px;
            margin-bottom: 6px;
        }

        .help-card p {
            font-size: 11px;
            line-height: 1.6;
            color: #777387;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: transparent;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            color: #777387;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 10px;
            font-family: inherit;
        }

        .logout-button:hover {
            background: #FFF0F0;
            color: #D84B4B;
        }

        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 78px;
            background: #FFFFFF;
            border-bottom: 1px solid #EFEDF5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 42px;
        }

        .breadcrumb {
            font-size: 13px;
            color: #A09BAF;
        }

        .breadcrumb span {
            color: #19172B;
            font-weight: 700;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            background: #EEE9FF;
            color: #6C4CF1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 800;
        }

        .profile-info h4 {
            font-size: 12px;
        }

        .profile-info p {
            font-size: 10px;
            color: #A09BAF;
            margin-top: 3px;
        }

        .content {
            max-width: 1000px;
            padding: 40px 42px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .back-link {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            color: #777387;
            margin-bottom: 20px;
        }

        .back-link:hover {
            color: #6C4CF1;
        }

        .page-heading h1 {
            font-size: 25px;
            letter-spacing: -.8px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #898598;
            font-size: 13px;
            line-height: 1.7;
        }

        .form-card {
            background: #FFFFFF;
            border: 1px solid #EFEDF5;
            border-radius: 15px;
            padding: 30px;
        }

        .form-card h2 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .form-card .subtitle {
            color: #A09BAF;
            font-size: 11px;
            margin-bottom: 27px;
        }

        .field {
            margin-bottom: 23px;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .required {
            color: #E15B67;
        }

        .field input,
        .field textarea {
            width: 100%;
            border: 1px solid #E9E6F0;
            border-radius: 9px;
            padding: 13px 14px;
            font-family: inherit;
            font-size: 12px;
            color: #19172B;
            outline: none;
            transition: .2s;
            background: #FFFFFF;
        }

        .field input:focus,
        .field textarea:focus {
            border-color: #8B78F8;
            box-shadow: 0 0 0 3px rgba(108, 76, 241, .08);
        }

        .field input::placeholder,
        .field textarea::placeholder {
            color: #B4B0BF;
        }

        .field textarea {
            min-height: 125px;
            resize: vertical;
            line-height: 1.7;
        }

        .field small {
            display: block;
            margin-top: 8px;
            font-size: 10px;
            color: #A09BAF;
        }

        .error {
            display: block;
            color: #D84B4B;
            font-size: 11px;
            margin-top: 7px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            border-top: 1px solid #F0EEF5;
            padding-top: 23px;
            margin-top: 10px;
        }

        .btn {
            border: none;
            border-radius: 9px;
            padding: 12px 19px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-cancel {
            background: #F5F4F8;
            color: #777387;
        }

        .btn-cancel:hover {
            background: #ECEAF1;
        }

        .btn-primary {
            background: #6C4CF1;
            color: #FFFFFF;
        }

        .btn-primary:hover {
            background: #5739D6;
        }

        .alert {
            background: #FFF0F0;
            color: #C34B4B;
            padding: 12px 15px;
            border-radius: 9px;
            font-size: 11px;
            margin-bottom: 20px;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 70px;
                padding: 22px 10px;
                position: sticky;
                top: 0;
                height: 100vh;
                align-self: flex-start;
            }

            .brand {
                justify-content: center;
                padding: 0;
                margin-bottom: 40px;
            }

            .brand-name,
            .nav-label,
            .nav-text,
            .help-card {
                display: none;
            }

            .sidebar-bottom {
                padding-top: 14px;
            }

            .nav-link {
                justify-content: center;
                padding: 13px 5px;
            }

            .logout-button {
                justify-content: center;
                padding: 12px 5px;
            }

            .topbar {
                height: 68px;
                padding: 0 18px;
            }

            .content {
                padding: 28px 18px;
            }

            .form-card {
                padding: 21px;
            }

            .page-heading h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">F</div>
            <div class="brand-name">FORMLY</div>
        </div>

        <div class="nav-label">WORKSPACE</div>

        <a href="{{ route('dashboard') }}" class="nav-link">
            <span class="nav-icon">▦</span>
            <span class="nav-text">Dashboard</span>
        </a>

        <div class="nav-link active">
            <span class="nav-icon">▤</span>
            <span class="nav-text">Create Form</span>
        </div>

        <div class="sidebar-bottom">

            <div class="help-card">
                <h4>Need some help?</h4>
                <p>Manage your event registration forms easily with FORMLY.</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button" aria-label="Sign Out" title="Sign Out">
                    <span class="nav-icon">↪</span>
                    <span class="nav-text">Sign Out</span>
                </button>
            </form>

        </div>

    </aside>

    <main class="main">

        <header class="topbar">

            <div class="breadcrumb">
                Workspace / <span>Create Form</span>
            </div>

            <div class="profile">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="profile-info">
                    <h4>{{ auth()->user()->name }}</h4>
                    <p>{{ auth()->user()->email }}</p>
                </div>
            </div>

        </header>

        <div class="content">

            <div class="page-heading">

                <a href="{{ route('dashboard') }}" class="back-link">
                    ← Back to Dashboard
                </a>

                <h1>Create New Form</h1>

                <p>
                    Start by giving your form a title and description.
                    You can add questions in the next step.
                </p>

            </div>

            @if ($errors->any())
                <div class="alert">
                    Ada beberapa data yang perlu diperiksa. Silakan perbaiki bagian yang ditandai.
                </div>
            @endif

            <div class="form-card">

                <h2>Form Information</h2>

                <p class="subtitle">
                    Provide the basic information about your form.
                </p>

                <form action="{{ route('forms.store') }}" method="POST">
                    @csrf

                    <div class="field">

                        <label for="title">
                            Form Title <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Example: Mobile Legends Tournament Registration"
                            maxlength="255"
                            required
                            autofocus
                        >

                        @error('title')
                            <span class="error">{{ $message }}</span>
                        @enderror

                        <small>
                            Use a clear title so participants understand what the form is about.
                        </small>

                    </div>

                    <div class="field">

                        <label for="description">
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            maxlength="2000"
                            placeholder="Describe the purpose of this form, event information, or registration instructions..."
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <span class="error">{{ $message }}</span>
                        @enderror

                        <small>
                            Optional. Maximum 2000 characters.
                        </small>

                    </div>

                    <div class="actions">

                        <a href="{{ route('dashboard') }}" class="btn btn-cancel">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Create Form →
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </main>

</div>

</body>
</html>
