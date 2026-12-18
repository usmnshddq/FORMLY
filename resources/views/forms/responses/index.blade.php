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
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #F8F7FC;
            color: #19172B;
        }

        a { text-decoration: none; color: inherit; }

        .topbar {
            height: 72px;
            background: white;
            border-bottom: 1px solid #EFEDF5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #6C4CF1;
            color: white;
            display: grid;
            place-items: center;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 12px;
            color: #777387;
        }

        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #EEE9FF;
            color: #6C4CF1;
            font-weight: 800;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 38px 22px 65px;
        }

        .back {
            display: inline-block;
            color: #777387;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .back:hover { color: #6C4CF1; }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            font-size: 25px;
            letter-spacing: -.8px;
            margin-bottom: 8px;
        }

        .heading p {
            color: #898598;
            font-size: 12px;
            line-height: 1.7;
        }

        .form-name {
            color: #6C4CF1;
            font-weight: 700;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            border: 1px solid #EFEDF5;
            border-radius: 12px;
            padding: 20px;
        }

        .stat-label {
            font-size: 11px;
            color: #898598;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .card {
            background: white;
            border: 1px solid #EFEDF5;
            border-radius: 13px;
            overflow: hidden;
        }

        .card-header {
            padding: 21px 23px;
            border-bottom: 1px solid #F0EEF5;
        }

        .card-header h2 {
            font-size: 14px;
            margin-bottom: 6px;
        }

        .card-header p {
            color: #A09BAF;
            font-size: 11px;
        }

        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #FBFAFD;
            color: #898598;
            text-align: left;
            font-size: 10px;
            font-weight: 700;
            padding: 15px 20px;
        }

        td {
            padding: 16px 20px;
            border-top: 1px solid #F3F1F7;
            font-size: 11px;
            color: #777387;
        }

        tbody tr:hover { background: #FCFBFF; }

        .participant {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .participant-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #EEE9FF;
            color: #6C4CF1;
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .participant-name {
            color: #19172B;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .participant-email {
            color: #A09BAF;
            font-size: 10px;
        }

        .answer-count {
            display: inline-block;
            background: #F1EDFF;
            color: #6C4CF1;
            padding: 6px 9px;
            border-radius: 20px;
            font-weight: 700;
        }

        .view-btn {
            display: inline-block;
            background: #EEE9FF;
            color: #6C4CF1;
            padding: 9px 12px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
            transition: .2s;
        }

        .view-btn:hover {
            background: #6C4CF1;
            color: white;
        }

        .empty {
            text-align: center;
            padding: 55px 20px;
        }

        .empty-icon {
            width: 55px;
            height: 55px;
            margin: 0 auto 15px;
            border-radius: 15px;
            background: #F1EDFF;
            color: #6C4CF1;
            display: grid;
            place-items: center;
            font-size: 23px;
        }

        .empty h3 {
            font-size: 14px;
            margin-bottom: 8px;
        }

        .empty p {
            color: #A09BAF;
            font-size: 11px;
            line-height: 1.7;
        }

        .pagination {
            padding: 18px 22px;
            border-top: 1px solid #F0EEF5;
            font-size: 11px;
        }

        .pagination nav > div:first-child {
            color: #898598;
            margin-bottom: 10px;
        }

        .pagination a,
        .pagination span[aria-current="page"] span,
        .pagination span[aria-disabled="true"] span {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 6px;
            margin-right: 4px;
        }

        .pagination a {
            background: #F3F1F8;
            color: #6C4CF1;
        }

        .pagination span[aria-current="page"] span {
            background: #6C4CF1;
            color: white;
        }

        .footer {
            text-align: center;
            color: #AAA6B6;
            font-size: 10px;
            padding-top: 28px;
        }

        @media(max-width: 600px) {
            .topbar { padding: 0 17px; }
            .topbar-right > span { display: none; }
            .container { padding: 25px 14px 45px; }
            .stats { grid-template-columns: 1fr 1fr; gap: 9px; }
            .stat-card { padding: 15px; }
            .stat-value { font-size: 21px; }
            .heading h1 { font-size: 22px; }
        }
    </style>
</head>

<body>

<header class="topbar">
    <a href="{{ route('dashboard') }}" class="brand">
        <span class="brand-icon">F</span>
        FORMLY
    </a>

    <div class="topbar-right">
        <span>{{ auth()->user()->email }}</span>
        <div class="avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
    </div>
</header>

<main class="container">

    <a href="{{ route('forms.builder', $form->id) }}" class="back">
        ← Back to Form Builder
    </a>

    <section class="heading">
        <h1>Form Responses</h1>

        <p>
            Kelola dan lihat jawaban peserta untuk formulir
            <span class="form-name">{{ $form->title }}</span>.
        </p>
    </section>

    <section class="stats">
        <div class="stat-card">
            <div class="stat-label">Total Responses</div>
            <div class="stat-value">
                {{ $form->responses()->count() }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Responses on This Page</div>
            <div class="stat-value">
                {{ $responses->count() }}
            </div>
        </div>
    </section>

    <section class="card">

        <div class="card-header">
            <h2>Participant Responses</h2>
            <p>Daftar peserta yang telah mengirimkan formulir.</p>
        </div>

        @forelse ($responses as $response)

            @if ($loop->first)
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>PARTICIPANT</th>
                                <th>SUBMITTED AT</th>
                                <th>ANSWERS</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>

                        <tbody>
            @endif

                            <tr>
                                <td>
                                    <div class="participant">
                                        <div class="participant-avatar">
                                            {{ strtoupper(substr($response->user->name ?? 'U', 0, 1)) }}
                                        </div>

                                        <div>
                                            <div class="participant-name">
                                                {{ $response->user->name ?? 'User tidak ditemukan' }}
                                            </div>

                                            <div class="participant-email">
                                                {{ $response->user->email ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    {{ $response->submitted_at
                                        ? $response->submitted_at->format('d M Y, H:i')
                                        : $response->created_at->format('d M Y, H:i') }}
                                </td>

                                <td>
                                    <span class="answer-count">
                                        {{ $response->answers_count }} Answers
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="{{ route('responses.show', [$form->id, $response->id]) }}"
                                        class="view-btn"
                                    >
                                        View Details →
                                    </a>
                                </td>
                            </tr>

            @if ($loop->last)
                        </tbody>
                    </table>
                </div>
            @endif

        @empty

            <div class="empty">
                <div class="empty-icon">▤</div>

                <h3>No Responses Yet</h3>

                <p>
                    Belum ada peserta yang mengirimkan jawaban.<br>
                    Bagikan link formulir agar peserta dapat mulai mengisi.
                </p>
            </div>

        @endforelse

        @if ($responses->hasPages())
            <div class="pagination">
                {{ $responses->links() }}
            </div>
        @endif

    </section>

    <div class="footer">
        © {{ date('Y') }} FORMLY. All rights reserved.
    </div>

</main>

</body>
</html>
