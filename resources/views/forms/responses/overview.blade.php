<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responses | FORMLY</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #F8F7FC; color: #19172B; }
        a { text-decoration: none; color: inherit; }
        button { font-family: inherit; }

        .layout { display: flex; min-height: 100vh; }

        .sidebar {
            width: 250px; background: #FFFFFF; border-right: 1px solid #EFEDF5;
            padding: 28px 20px; display: flex; flex-direction: column; flex-shrink: 0;
        }

        .brand { display: flex; align-items: center; gap: 10px; padding: 0 10px; margin-bottom: 48px; }

        .brand-icon {
            width: 36px; height: 36px; background: #6C4CF1; border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 20px; font-weight: 800;
        }

        .brand-name { font-size: 22px; font-weight: 800; letter-spacing: -1px; }

        .nav-label {
            color: #A09BAF; font-size: 10px; font-weight: 700;
            letter-spacing: 1.2px; padding: 0 12px; margin-bottom: 13px;
        }

        .nav-link {
            display: flex; align-items: center; gap: 12px; padding: 12px 14px;
            border-radius: 10px; font-size: 13px; font-weight: 600;
            color: #777387; margin-bottom: 5px; transition: .2s;
        }

        .nav-link.active { background: #F0ECFF; color: #6C4CF1; }
        .nav-link:hover:not(.active) { background: #F8F7FC; }
        .nav-icon { width: 19px; text-align: center; font-size: 17px; }

        .sidebar-bottom { margin-top: auto; padding-top: 25px; border-top: 1px solid #EFEDF5; }
        .help-card { background: #F6F3FF; border-radius: 12px; padding: 16px; margin-bottom: 20px; }
        .help-card h4 { font-size: 12px; margin-bottom: 6px; }
        .help-card p { font-size: 11px; line-height: 1.6; color: #777387; }

        .logout-button {
            width: 100%; border: none; background: transparent; display: flex;
            align-items: center; gap: 12px; padding: 12px 14px;
            color: #777387; font-size: 13px; font-weight: 600;
            cursor: pointer; border-radius: 10px;
        }

        .logout-button:hover { background: #FFF0F0; color: #D84B4B; }

        .main { flex: 1; min-width: 0; }

        .topbar {
            height: 78px; background: #FFFFFF; border-bottom: 1px solid #EFEDF5;
            display: flex; align-items: center; justify-content: space-between; padding: 0 42px;
        }

        .breadcrumb { font-size: 13px; color: #A09BAF; }
        .breadcrumb span { color: #19172B; font-weight: 700; }
        .profile { display: flex; align-items: center; gap: 11px; }

        .avatar {
            width: 38px; height: 38px; background: #EEE9FF; color: #6C4CF1;
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; font-size: 14px; font-weight: 800;
        }

        .profile-info h4 { font-size: 12px; font-weight: 700; }
        .profile-info p { font-size: 10px; color: #A09BAF; margin-top: 3px; }

        .content { max-width: 1250px; padding: 40px 42px; margin: auto; }

        .page-header { margin-bottom: 28px; }
        .page-header h1 { font-size: 25px; letter-spacing: -.8px; margin-bottom: 8px; }
        .page-header p { font-size: 13px; color: #898598; }

        .stats {
            display: grid; grid-template-columns: repeat(2, 1fr);
            gap: 17px; margin-bottom: 28px;
        }

        .stat-card { background: #FFFFFF; border: 1px solid #EFEDF5; border-radius: 14px; padding: 21px; }
        .stat-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
        .stat-label { font-size: 12px; color: #898598; font-weight: 600; }

        .stat-icon {
            width: 34px; height: 34px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; font-size: 16px;
        }

        .purple { background: #F0ECFF; color: #6C4CF1; }
        .green { background: #E9F8F0; color: #269B62; }
        .stat-value { font-size: 27px; font-weight: 800; letter-spacing: -1px; }
        .stat-description { font-size: 10px; color: #A09BAF; margin-top: 5px; }

        .section { background: #FFFFFF; border: 1px solid #EFEDF5; border-radius: 14px; overflow: hidden; }

        .section-header { padding: 22px 24px; border-bottom: 1px solid #F0EEF5; }
        .section-header h2 { font-size: 15px; font-weight: 800; }
        .section-header p { font-size: 11px; color: #A09BAF; margin-top: 5px; }

        .form-list { width: 100%; border-collapse: collapse; }

        .form-list th {
            text-align: left; font-size: 10px; color: #A09BAF;
            font-weight: 700; padding: 15px 24px; background: #FCFBFE;
        }

        .form-list td {
            padding: 17px 24px; border-top: 1px solid #F4F2F7;
            font-size: 11px; color: #777387;
        }

        .form-title { color: #19172B; font-size: 12px; font-weight: 700; }
        .form-title:hover { color: #6C4CF1; }

        .status {
            display: inline-block; padding: 6px 10px;
            border-radius: 20px; font-size: 10px; font-weight: 700;
        }

        .status-published { background: #E9F8F0; color: #269B62; }
        .status-draft { background: #FFF3E6; color: #D88A32; }
        .status-closed { background: #F0EFF3; color: #777387; }

        .response-count {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 30px; padding: 6px 9px; border-radius: 8px;
            background: #F0ECFF; color: #6C4CF1; font-size: 11px; font-weight: 800;
        }

        .action-link { color: #6C4CF1; font-weight: 700; }
        .action-link:hover { text-decoration: underline; }

        .empty-state { padding: 65px 20px; text-align: center; }

        .empty-icon {
            width: 58px; height: 58px; margin: 0 auto 17px;
            border-radius: 17px; background: #F0ECFF; color: #6C4CF1;
            display: flex; align-items: center; justify-content: center; font-size: 25px;
        }

        .empty-state h3 { font-size: 14px; margin-bottom: 8px; }
        .empty-state p { color: #A09BAF; font-size: 11px; line-height: 1.7; }

        .pagination { padding: 18px 24px; border-top: 1px solid #F4F2F7; }
        .pagination nav > div { display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        .pagination a, .pagination span {
            display: inline-block; padding: 7px 11px; border: 1px solid #EFEDF5;
            border-radius: 7px; font-size: 11px; margin: 2px;
        }
        .pagination [aria-current="page"] span { background: #6C4CF1; color: white; border-color: #6C4CF1; }

        .footer { text-align: center; padding: 25px 10px; color: #AAA6B6; font-size: 10px; }

        @media (max-width: 900px) {
            .sidebar { width: 210px; }
            .content { padding: 30px 22px; }
            .topbar { padding: 0 22px; }
        }

        @media (max-width: 700px) {
            .sidebar { width: 70px; padding: 22px 10px; position: sticky; top: 0; height: 100vh; align-self: flex-start; }
            .brand { justify-content: center; padding: 0; margin-bottom: 40px; }
            .brand-name, .nav-label, .nav-text { display: none; }
            .help-card { display: none; }
            .sidebar-bottom { padding-top: 14px; }
            .nav-link { justify-content: center; padding: 13px 5px; }
            .logout-button { justify-content: center; padding: 12px 5px; }
            .nav-icon { font-size: 19px; }
            .topbar { padding: 0 18px; height: 68px; }
            .content { padding: 28px 18px; }
            .stats { grid-template-columns: 1fr; }
            .section { overflow-x: auto; }
            .form-list { min-width: 650px; }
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

        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">▦</span>
            <span class="nav-text">Dashboard</span>
        </a>

        <a href="{{ route('forms.index') }}" class="nav-link {{ request()->routeIs('forms.index') ? 'active' : '' }}">
            <span class="nav-icon">▤</span>
            <span class="nav-text">My Forms</span>
        </a>

        <a href="{{ route('responses.overview') }}" class="nav-link {{ request()->routeIs('responses.*') ? 'active' : '' }}">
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
                <button type="submit" class="logout-button" aria-label="Sign Out" title="Sign Out">
                    <span class="nav-icon">↪</span>
                    <span class="nav-text">Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="breadcrumb">Workspace / <span>Responses</span></div>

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
            <section class="page-header">
                <h1>Responses</h1>
                <p>Track and manage responses submitted to all your forms.</p>
            </section>

            <section class="stats">
                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Forms</span>
                        <span class="stat-icon purple">▤</span>
                    </div>
                    <div class="stat-value">{{ $forms->total() }}</div>
                    <div class="stat-description">Forms you have created</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Responses</span>
                        <span class="stat-icon green">◷</span>
                    </div>
                    <div class="stat-value">{{ $forms->sum('responses_count') }}</div>
                    <div class="stat-description">Responses from the forms on this page</div>
                </div>
            </section>

            <section class="section">
                <div class="section-header">
                    <h2>Responses by Form</h2>
                    <p>Select a form to view its participants and submitted answers.</p>
                </div>

                @if ($forms->isNotEmpty())
                    <table class="form-list">
                        <thead>
                            <tr>
                                <th>FORM TITLE</th>
                                <th>STATUS</th>
                                <th>TOTAL RESPONSES</th>
                                <th>CREATED</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($forms as $form)
                                <tr>
                                    <td>
                                        <a href="{{ route('responses.index', $form->id) }}" class="form-title">
                                            {{ $form->title }}
                                        </a>
                                    </td>

                                    <td>
                                        @if ($form->status === 'published')
                                            <span class="status status-published">Published</span>
                                        @elseif ($form->status === 'draft')
                                            <span class="status status-draft">Draft</span>
                                        @else
                                            <span class="status status-closed">Closed</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="response-count">{{ $form->responses_count }}</span>
                                    </td>

                                    <td>{{ $form->created_at->format('d M Y') }}</td>

                                    <td>
                                        <a href="{{ route('responses.index', $form->id) }}" class="action-link">
                                            View Responses →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="pagination">
                        {{ $forms->links() }}
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">◷</div>
                        <h3>No forms available</h3>
                        <p>Create your first form to start collecting responses.</p>
                    </div>
                @endif
            </section>

            <div class="footer">© {{ date('Y') }} FORMLY. All rights reserved.</div>
        </div>
    </main>
</div>
</body>
</html>
