<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Responses | FORMLY</title>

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
        button { font-family: inherit; }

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
            transition: .2s;
        }

        .nav-link.active {
            background: #F0ECFF;
            color: #6C4CF1;
        }

        .nav-link:hover:not(.active) {
            background: #F8F7FC;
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

        .profile-info h4 { font-size: 12px; font-weight: 700; }
        .profile-info p { font-size: 10px; color: #A09BAF; margin-top: 3px; }

        .content {
            max-width: 1250px;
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

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-size: 25px;
            letter-spacing: -.8px;
            margin-bottom: 8px;
        }

        .welcome p {
            font-size: 12px;
            color: #898598;
        }

        .form-label {
            display: inline-block;
            background: #F0ECFF;
            color: #6C4CF1;
            padding: 9px 13px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            max-width: 250px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border: 1px solid #EFEDF5;
            border-radius: 14px;
            padding: 21px;
        }

        .stat-label {
            font-size: 12px;
            color: #898598;
            font-weight: 600;
        }

        .stat-value {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-top: 15px;
        }

        .stat-description {
            font-size: 10px;
            color: #A09BAF;
            margin-top: 5px;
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

        .section-header h2 {
            font-size: 15px;
            font-weight: 800;
        }

        .section-header p {
            font-size: 11px;
            color: #A09BAF;
            margin-top: 5px;
        }

        .table-wrapper { overflow-x: auto; }

        .response-list {
            width: 100%;
            border-collapse: collapse;
        }

        .response-list th {
            text-align: left;
            font-size: 10px;
            color: #A09BAF;
            font-weight: 700;
            padding: 15px 24px;
            background: #FCFBFE;
        }

        .response-list td {
            padding: 17px 24px;
            border-top: 1px solid #F4F2F7;
            font-size: 11px;
            color: #777387;
        }

        .participant-name {
            color: #19172B;
            font-size: 12px;
            font-weight: 700;
        }

        .participant-email {
            font-size: 10px;
            color: #A09BAF;
            margin-top: 4px;
        }

        .detail-link {
            display: inline-block;
            color: #6C4CF1;
            font-size: 11px;
            font-weight: 700;
        }

        .detail-link:hover { color: #4F35C9; }

        .empty-state {
            padding: 60px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 17px;
            border-radius: 17px;
            background: #F0ECFF;
            color: #6C4CF1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .empty-state h3 {
            font-size: 14px;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #A09BAF;
            font-size: 11px;
            line-height: 1.7;
        }

        .pagination {
            padding: 18px 24px;
            border-top: 1px solid #F0EEF5;
        }

        .pagination nav > div:first-child { font-size: 11px; color: #898598; }
        .pagination nav > div:last-child { margin-top: 12px; }
        .pagination a, .pagination span {
            font-size: 11px;
        }

        .footer {
            text-align: center;
            padding: 25px 10px;
            color: #AAA6B6;
            font-size: 10px;
        }

        @media (max-width: 1000px) {
            .content { padding: 30px 25px; }
        }

        @media (max-width: 700px) {
            .sidebar { width: 70px; padding: 22px 10px; }
            .brand { justify-content: center; padding: 0; margin-bottom: 40px; }
            .brand-name, .nav-label, .nav-text,
            .sidebar-bottom { display: none; }

            .nav-link { justify-content: center; padding: 13px 5px; }
            .nav-icon { font-size: 19px; }

            .topbar { padding: 0 18px; height: 68px; }
            .content { padding: 28px 18px; }
            .welcome { align-items: flex-start; flex-direction: column; }
            .welcome h1 { font-size: 21px; }
            .stats { gap: 10px; }
            .stat-card { padding: 15px; }
            .stat-value { font-size: 23px; }
            .response-list { min-width: 650px; }
        }

        @media (max-width: 400px) {
            .profile-info { display: none; }
            .stats { grid-template-columns: 1fr; }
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
                Workspace / Responses / <span>Overview</span>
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

            <a href="{{ route('forms.builder', $form->id) }}" class="back-link">
                ← Back to Form Builder
            </a>

            <section class="welcome">
                <div>
                    <h1>Form Responses</h1>
                    <p>Manage and review participant submissions.</p>
                </div>

                <div class="form-label" title="{{ $form->title }}">
                    {{ $form->title }}
                </div>
            </section>

            <section class="stats">
                <div class="stat-card">
                    <div class="stat-label">Total Responses</div>
                    <div class="stat-value">{{ $form->responses()->count() }}</div>
                    <div class="stat-description">All submissions received</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Displayed Responses</div>
                    <div class="stat-value">{{ $responses->total() }}</div>
                    <div class="stat-description">Total records in this form</div>
                </div>
            </section>

            <section class="section">

                <div class="section-header">
                    <h2>Participant Submissions</h2>
                    <p>View participants and their submitted answers.</p>
                </div>

                @if ($responses->isNotEmpty())

                    <div class="table-wrapper">
                        <table class="response-list">
                            <thead>
                                <tr>
                                    <th>PARTICIPANT</th>
                                    <th>SUBMITTED AT</th>
                                    <th>TOTAL ANSWERS</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($responses as $response)
                                    <tr>
                                        <td>
                                            <div class="participant-name">
                                                {{ $response->user->name }}
                                            </div>

                                            <div class="participant-email">
                                                {{ $response->user->email }}
                                            </div>
                                        </td>

                                        <td>
                                            {{ $response->submitted_at?->format('d M Y, H:i') ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $response->answers_count }} answers
                                        </td>

                                        <td>
                                            <a
                                                href="{{ route('responses.show', [$form->id, $response->id]) }}"
                                                class="detail-link"
                                            >
                                                View Details →
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination">
                        {{ $responses->links() }}
                    </div>

                @else

                    <div class="empty-state">
                        <div class="empty-icon">◷</div>
                        <h3>No responses yet</h3>
                        <p>
                            Participant submissions will appear here<br>
                            once someone submits this form.
                        </p>
                    </div>

                @endif

            </section>

            <div class="footer">
                © {{ date('Y') }} FORMLY. All rights reserved.
            </div>

        </div>
    </main>
</div>
</body>
</html>
