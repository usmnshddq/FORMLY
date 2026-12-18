<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Response Details | FORMLY</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #F8F7FC;
            color: #19172B;
        }

        a { text-decoration: none; color: inherit; }

        .layout { display: flex; min-height: 100vh; }

        .sidebar {
            width: 250px;
            background: white;
            border-right: 1px solid #EFEDF5;
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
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

        .help-card h4 { font-size: 12px; margin-bottom: 6px; }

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
        }

        .logout-button:hover {
            background: #FFF0F0;
            color: #D84B4B;
        }

        .main { flex: 1; min-width: 0; }

        .topbar {
            height: 78px;
            background: white;
            border-bottom: 1px solid #EFEDF5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 42px;
        }

        .breadcrumb { font-size: 13px; color: #A09BAF; }
        .breadcrumb span { color: #19172B; font-weight: 700; }

        .profile { display: flex; align-items: center; gap: 11px; }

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

        .profile-info h4 { font-size: 12px; font-weight: 700; }
        .profile-info p { font-size: 10px; color: #A09BAF; margin-top: 3px; }

        .content {
            max-width: 1000px;
            padding: 40px 42px;
            margin: auto;
        }

        .back-link {
            display: inline-block;
            color: #777387;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .back-link:hover { color: #6C4CF1; }

        .welcome { margin-bottom: 28px; }

        .welcome h1 {
            font-size: 25px;
            letter-spacing: -.8px;
            margin-bottom: 8px;
        }

        .welcome p { font-size: 12px; color: #898598; }

        .participant-card {
            background: white;
            border: 1px solid #EFEDF5;
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 20px;
        }

        .participant-card h2 {
            font-size: 14px;
            margin-bottom: 17px;
        }

        .participant-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .info-label {
            font-size: 10px;
            color: #A09BAF;
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 12px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .section {
            background: white;
            border: 1px solid #EFEDF5;
            border-radius: 14px;
            overflow: hidden;
        }

        .section-header {
            padding: 22px 24px;
            border-bottom: 1px solid #F0EEF5;
        }

        .section-header h2 { font-size: 15px; font-weight: 800; }

        .section-header p {
            font-size: 11px;
            color: #A09BAF;
            margin-top: 5px;
        }

        .answer-item {
            padding: 23px 24px;
            border-bottom: 1px solid #F4F2F7;
        }

        .answer-item:last-child { border-bottom: none; }

        .question-number {
            font-size: 10px;
            color: #6C4CF1;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .question-title {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.7;
            margin-bottom: 13px;
        }

        .answer-value {
            background: #F8F7FC;
            border: 1px solid #EFEDF5;
            border-radius: 9px;
            padding: 14px;
            font-size: 12px;
            color: #666176;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .empty-answer { color: #A09BAF; font-style: italic; }

        .footer {
            text-align: center;
            padding: 25px 10px;
            color: #AAA6B6;
            font-size: 10px;
        }

        @media (max-width: 700px) {
            .sidebar { width: 70px; padding: 22px 10px; }
            .brand { justify-content: center; padding: 0; margin-bottom: 40px; }
            .brand-name, .nav-label, .nav-text, .sidebar-bottom { display: none; }
            .nav-link { justify-content: center; padding: 13px 5px; }
            .nav-icon { font-size: 19px; }
            .topbar { padding: 0 18px; height: 68px; }
            .content { padding: 28px 18px; }
            .welcome h1 { font-size: 21px; }
        }

        @media (max-width: 450px) {
            .participant-info { grid-template-columns: 1fr; gap: 15px; }
            .profile-info { display: none; }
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

        <a href="{{ route('dashboard') }}" class="nav-link">
            <span class="nav-icon">▤</span>
            <span class="nav-text">My Forms</span>
        </a>

        <a href="{{ route('responses.index', $form->id) }}" class="nav-link active">
            <span class="nav-icon">◷</span>
            <span class="nav-text">Responses</span>
        </a>

        <div class="sidebar-bottom">
            <div class="help-card">
                <h4>Need some help?</h4>
                <p>Manage your event registration forms easily with FORMLY.</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    <span class="nav-icon">↪</span>
                    <span class="nav-text">Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main">

        <header class="topbar">
            <div class="breadcrumb">
                Workspace / Responses / <span>Details</span>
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

            <a href="{{ route('responses.index', $form->id) }}" class="back-link">
                ← Back to Responses
            </a>

            <section class="welcome">
                <h1>Response Details</h1>
                <p>Review the participant's submitted answers.</p>
            </section>

            <section class="participant-card">
                <h2>Participant Information</h2>

                <div class="participant-info">
                    <div>
                        <div class="info-label">PARTICIPANT NAME</div>
                        <div class="info-value">
                            {{ $response->user->name }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">EMAIL ADDRESS</div>
                        <div class="info-value">
                            {{ $response->user->email }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">FORM TITLE</div>
                        <div class="info-value">
                            {{ $form->title }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">SUBMITTED AT</div>
                        <div class="info-value">
                            {{ $response->submitted_at?->format('d M Y, H:i') ?? '-' }}
                        </div>
                    </div>
                </div>
            </section>

            <section class="section">

                <div class="section-header">
                    <h2>Submitted Answers</h2>
                    <p>All answers submitted by this participant.</p>
                </div>

                @foreach ($form->questions as $index => $question)

                    @php
                        $answer = $response->answers
                            ->firstWhere('question_id', $question->id);
                    @endphp

                    <div class="answer-item">
                        <div class="question-number">
                            QUESTION {{ $index + 1 }}
                        </div>

                        <div class="question-title">
                            {{ $question->question }}
                        </div>

                        <div class="answer-value">
                            @if ($answer && $answer->answer_value !== null && $answer->answer_value !== '')
                                {{ $answer->answer_value }}
                            @else
                                <span class="empty-answer">
                                    No answer provided.
                                </span>
                            @endif
                        </div>
                    </div>

                @endforeach

            </section>

            <div class="footer">
                © {{ date('Y') }} FORMLY. All rights reserved.
            </div>

        </div>
    </main>
</div>
</body>
</html>
