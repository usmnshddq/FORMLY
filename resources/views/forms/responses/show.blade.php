<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Response Details | FORMLY</title>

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
            max-width: 850px;
            margin: auto;
            padding: 38px 22px 65px;
        }

        .back {
            display: inline-block;
            color: #777387;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 23px;
        }

        .back:hover { color: #6C4CF1; }

        .heading {
            margin-bottom: 23px;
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

        .card {
            background: white;
            border: 1px solid #EFEDF5;
            border-radius: 13px;
            padding: 23px;
            margin-bottom: 17px;
        }

        .participant-card {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .participant-avatar {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: #EEE9FF;
            color: #6C4CF1;
            font-size: 20px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .participant-info h2 {
            font-size: 15px;
            margin-bottom: 5px;
        }

        .participant-info p {
            color: #898598;
            font-size: 11px;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }

        .submitted {
            color: #A09BAF;
            font-size: 10px;
        }

        .section-title {
            font-size: 14px;
            margin-bottom: 6px;
        }

        .section-description {
            color: #A09BAF;
            font-size: 11px;
            margin-bottom: 23px;
        }

        .answer-item {
            padding: 19px 0;
            border-top: 1px solid #F0EEF5;
        }

        .answer-item:first-of-type {
            border-top: none;
            padding-top: 0;
        }

        .question-number {
            color: #A09BAF;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .question-title {
            font-size: 12px;
            font-weight: 700;
            line-height: 1.6;
            margin-bottom: 12px;
        }

        .answer-value {
            background: #F8F7FC;
            border: 1px solid #EFEDF5;
            border-radius: 9px;
            padding: 13px 15px;
            color: #555166;
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
            min-height: 43px;
        }

        .empty-answer {
            color: #AAA6B6;
            font-style: italic;
        }

        .footer {
            text-align: center;
            color: #AAA6B6;
            font-size: 10px;
            padding-top: 25px;
        }

        @media(max-width: 600px) {
            .topbar { padding: 0 17px; }
            .topbar-right > span { display: none; }
            .container { padding: 25px 14px 45px; }
            .card { padding: 19px; }
            .heading h1 { font-size: 22px; }
            .participant-card { align-items: flex-start; }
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

    <a
        href="{{ route('responses.index', $form->id) }}"
        class="back"
    >
        ← Back to Responses
    </a>

    <section class="heading">
        <h1>Response Details</h1>

        <p>
            Detail jawaban peserta untuk formulir
            <strong>{{ $form->title }}</strong>.
        </p>
    </section>

    <!-- PARTICIPANT INFORMATION -->
    <section class="card">

        <div class="participant-card">

            <div class="participant-avatar">
                {{ strtoupper(substr($response->user->name ?? 'U', 0, 1)) }}
            </div>

            <div class="participant-info">

                <h2>
                    {{ $response->user->name ?? 'User tidak ditemukan' }}
                </h2>

                <p>
                    {{ $response->user->email ?? '-' }}
                </p>

                <div class="submitted">
                    Submitted:
                    {{ $response->submitted_at
                        ? $response->submitted_at->format('d M Y, H:i')
                        : $response->created_at->format('d M Y, H:i') }}
                </div>

            </div>

        </div>

    </section>

    <!-- ANSWERS -->
    <section class="card">

        <h2 class="section-title">Submitted Answers</h2>

        <p class="section-description">
            Berikut adalah jawaban yang dikirimkan oleh peserta.
        </p>

        @forelse ($response->answers as $index => $answer)

            <article class="answer-item">

                <div class="question-number">
                    QUESTION {{ $index + 1 }}
                </div>

                <div class="question-title">
                    {{ $answer->question->question ?? 'Pertanyaan tidak tersedia' }}
                </div>

                <div class="answer-value">
                    @if ($answer->answer_value !== null && $answer->answer_value !== '')
                        {{ $answer->answer_value }}
                    @else
                        <span class="empty-answer">
                            Tidak ada jawaban.
                        </span>
                    @endif
                </div>

            </article>

        @empty

            <div class="answer-value empty-answer">
                Tidak ada jawaban yang tersimpan untuk respons ini.
            </div>

        @endforelse

    </section>

    <div class="footer">
        © {{ date('Y') }} FORMLY. All rights reserved.
    </div>

</main>

</body>
</html>
