<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $form->title }} | FORMLY</title>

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

        .topbar {
            height: 68px;
            background: white;
            border-bottom: 1px solid #EFEDF5;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #19172B;
        }

        .brand span { color: #6C4CF1; }

        .container {
            width: min(680px, calc(100% - 30px));
            margin: 38px auto 60px;
        }

        .form-card {
            background: white;
            border: 1px solid #EFEDF5;
            border-top: 5px solid #6C4CF1;
            border-radius: 13px;
            padding: 28px;
            margin-bottom: 17px;
        }

        h1 {
            font-size: 24px;
            letter-spacing: -.8px;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .description {
            color: #858194;
            font-size: 12px;
            line-height: 1.8;
            white-space: pre-line;
        }

        .question-card {
            background: white;
            border: 1px solid #EFEDF5;
            border-radius: 12px;
            padding: 23px;
            margin-bottom: 14px;
        }

        .question-title {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .required {
            color: #E35B5B;
            margin-left: 3px;
        }

        .answer-input {
            width: 100%;
            border: none;
            border-bottom: 1px solid #DDD9E8;
            padding: 11px 2px;
            font-family: inherit;
            font-size: 12px;
            outline: none;
            background: transparent;
            color: #19172B;
        }

        .answer-input:focus {
            border-color: #6C4CF1;
        }

        textarea.answer-input {
            resize: vertical;
            min-height: 85px;
            border: 1px solid #E9E6F0;
            border-radius: 8px;
            padding: 12px;
        }

        select.answer-input {
            border: 1px solid #E9E6F0;
            border-radius: 8px;
            padding: 12px;
        }

        .choice {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 12px 0;
            color: #666176;
            font-size: 12px;
            cursor: pointer;
        }

        .choice input {
            accent-color: #6C4CF1;
            width: 15px;
            height: 15px;
        }

        .closed-notice {
            background: #FFF2E8;
            color: #B66D2D;
            padding: 14px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 17px;
            line-height: 1.7;
        }

        .preview-notice {
            background: #EEE9FF;
            color: #6C4CF1;
            padding: 13px 15px;
            border-radius: 9px;
            font-size: 11px;
            margin-bottom: 17px;
        }

        .notice {
            padding: 14px 16px;
            border-radius: 9px;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 17px;
        }

        .success-notice {
            background: #EAF8EF;
            color: #247A43;
            border: 1px solid #CDEBD6;
        }

        .error-notice {
            background: #FFF0F0;
            color: #C04444;
            border: 1px solid #F5D1D1;
        }

        .field-error {
            color: #D34B4B;
            font-size: 11px;
            margin-top: 9px;
        }

        .submit-btn {
            border: none;
            border-radius: 8px;
            padding: 13px 22px;
            background: #6C4CF1;
            color: white;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .submit-btn:hover {
            background: #5940D0;
            transform: translateY(-1px);
        }

        .login-notice {
            background: white;
            border: 1px solid #EFEDF5;
            border-radius: 12px;
            padding: 22px;
            margin-top: 17px;
            font-size: 12px;
            line-height: 1.8;
            color: #777286;
        }

        .login-link {
            display: inline-block;
            margin-top: 13px;
            padding: 11px 18px;
            border-radius: 8px;
            background: #6C4CF1;
            color: white;
            text-decoration: none;
            font-weight: 700;
            font-size: 12px;
        }

        .footer {
            text-align: center;
            color: #A09BAF;
            font-size: 10px;
            margin-top: 30px;
        }

        @media(max-width: 500px) {
            .form-card, .question-card { padding: 20px; }
            h1 { font-size: 21px; }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="brand">FORM<span>LY</span></div>
</header>

<main class="container">

    @if (($isPreview ?? false) === true)
        <div class="preview-notice">
            Ini adalah tampilan preview. Formulir belum ditampilkan sebagai halaman publik.
        </div>
    @endif

    @if (session('success'))
        <div class="notice success-notice">
            <strong>Berhasil!</strong><br>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="notice error-notice">
            <strong>Periksa kembali jawaban Anda.</strong><br>
            Terdapat beberapa jawaban yang belum sesuai.
        </div>
    @endif

    <section class="form-card">
        <h1>{{ $form->title }}</h1>

        <p class="description">
            {{ $form->description ?: 'Tidak ada deskripsi formulir.' }}
        </p>
    </section>

    @if ($form->status === 'closed' && !($isPreview ?? false))
        <div class="closed-notice">
            <strong>Formulir sudah ditutup.</strong><br>
            Saat ini formulir tidak lagi menerima pendaftaran.
        </div>
    @endif

    @php
        $canSubmit = $form->status === 'published'
            && !($isPreview ?? false);
    @endphp

    @if ($canSubmit && auth()->check())
        <form
            action="{{ route('responses.store', $form->slug) }}"
            method="POST"
        >
            @csrf
    @endif

    @foreach ($form->questions as $index => $question)

        @php
            $fieldName = "answers.{$question->id}";
            $fieldValue = old($fieldName);
            $isDisabled = !$canSubmit || !auth()->check();
        @endphp

        <section class="question-card">

            <div class="question-title">
                {{ $index + 1 }}. {{ $question->question }}

                @if ($question->is_required)
                    <span class="required">*</span>
                @endif
            </div>

            @if ($question->type === 'short_answer')
                <input
                    class="answer-input"
                    type="text"
                    name="answers[{{ $question->id }}]"
                    placeholder="Jawaban Anda"
                    value="{{ $fieldValue }}"
                    @if ($question->is_required) required @endif
                    @disabled($isDisabled)
                >

            @elseif ($question->type === 'paragraph')
                <textarea
                    class="answer-input"
                    name="answers[{{ $question->id }}]"
                    placeholder="Jawaban Anda"
                    @if ($question->is_required) required @endif
                    @disabled($isDisabled)
                >{{ $fieldValue }}</textarea>

            @elseif ($question->type === 'email')
                <input
                    class="answer-input"
                    type="email"
                    name="answers[{{ $question->id }}]"
                    placeholder="nama@email.com"
                    value="{{ $fieldValue }}"
                    @if ($question->is_required) required @endif
                    @disabled($isDisabled)
                >

            @elseif ($question->type === 'number')
                <input
                    class="answer-input"
                    type="number"
                    name="answers[{{ $question->id }}]"
                    placeholder="Masukkan angka"
                    value="{{ $fieldValue }}"
                    @if ($question->is_required) required @endif
                    @disabled($isDisabled)
                >

            @elseif ($question->type === 'multiple_choice')
                @foreach ($question->options ?? [] as $option)
                    <label class="choice">
                        <input
                            type="radio"
                            name="answers[{{ $question->id }}]"
                            value="{{ $option }}"
                            @checked((string) $fieldValue === (string) $option)
                            @if ($question->is_required) required @endif
                            @disabled($isDisabled)
                        >
                        {{ $option }}
                    </label>
                @endforeach

            @elseif ($question->type === 'dropdown')
                <select
                    class="answer-input"
                    name="answers[{{ $question->id }}]"
                    @if ($question->is_required) required @endif
                    @disabled($isDisabled)
                >
                    <option value="">Pilih jawaban</option>

                    @foreach ($question->options ?? [] as $option)
                        <option
                            value="{{ $option }}"
                            @selected((string) $fieldValue === (string) $option)
                        >
                            {{ $option }}
                        </option>
                    @endforeach
                </select>
            @endif

            @error($fieldName)
                <p class="field-error">{{ $message }}</p>
            @enderror

        </section>

    @endforeach

    @if ($canSubmit && auth()->check())

        <button class="submit-btn" type="submit">
            Submit Response
        </button>

        </form>

    @elseif ($canSubmit && !auth()->check())

        <div class="login-notice">
            <strong>Login diperlukan</strong><br>
            Silakan login terlebih dahulu untuk mengirim jawaban formulir ini.

            <a
                href="{{ route('login') }}"
                class="login-link"
            >
                Login untuk Mengirim Jawaban
            </a>
        </div>

    @endif

    <div class="footer">
        Powered by FORMLY
    </div>

</main>

</body>
</html>
