<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Form Builder | FORMLY</title>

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

        button, input, textarea, select { font-family: inherit; }

        .topbar {
            height: 72px;
            background: #FFFFFF;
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
            gap: 18px;
            font-size: 12px;
            color: #777387;
        }

        .avatar {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #EEE9FF;
            color: #6C4CF1;
            font-weight: 800;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 38px 22px 70px;
        }

        .back {
            display: inline-block;
            color: #777387;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .back:hover { color: #6C4CF1; }

        .form-heading {
            background: white;
            border: 1px solid #EFEDF5;
            border-top: 5px solid #6C4CF1;
            border-radius: 13px;
            padding: 26px;
            margin-bottom: 20px;
        }

        .form-heading h1 {
            font-size: 23px;
            margin-bottom: 9px;
            letter-spacing: -.7px;
        }

        .form-heading p {
            font-size: 12px;
            line-height: 1.7;
            color: #898598;
        }

        .draft-label {
            display: inline-block;
            margin-top: 16px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #FFF3E6;
            color: #D88A32;
            font-size: 10px;
            font-weight: 700;
        }

        .notice {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 9px;
            background: #E9F8F0;
            color: #269B62;
            font-size: 12px;
        }

        .error-notice {
            background: #FFF0F0;
            color: #C34B4B;
        }

        .card {
            background: white;
            border: 1px solid #EFEDF5;
            border-radius: 13px;
            padding: 24px;
            margin-bottom: 17px;
        }

        .card h2 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .card-description {
            color: #A09BAF;
            font-size: 11px;
            margin-bottom: 23px;
        }

        .field { margin-bottom: 19px; }

        .field label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .field input,
        .field textarea,
        .field select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #E9E6F0;
            border-radius: 8px;
            outline: none;
            background: white;
            color: #19172B;
            font-size: 12px;
        }

        .field input:focus,
        .field textarea:focus,
        .field select:focus {
            border-color: #8B78F8;
            box-shadow: 0 0 0 3px rgba(108,76,241,.08);
        }

        .field textarea {
            resize: vertical;
            min-height: 85px;
        }

        .required-check {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 11px;
            color: #777387;
            cursor: pointer;
        }

        .required-check input {
            accent-color: #6C4CF1;
            width: 15px;
            height: 15px;
        }

        .options-area {
            display: none;
            margin-bottom: 20px;
        }

        .option-row {
            display: flex;
            gap: 9px;
            margin-bottom: 9px;
        }

        .option-row input { flex: 1; }

        .remove-option {
            width: 38px;
            border: 1px solid #F0DCDC;
            border-radius: 8px;
            background: white;
            color: #D84B4B;
            cursor: pointer;
        }

        .add-option {
            border: none;
            background: transparent;
            color: #6C4CF1;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 4px;
        }

        .primary-btn {
            border: none;
            background: #6C4CF1;
            color: white;
            border-radius: 8px;
            padding: 12px 18px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .primary-btn:hover { background: #5739D6; }

        .secondary-btn {
            display: inline-block;
            background: #F3F1F8;
            color: #777387;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 11px;
            font-weight: 700;
        }

        .question-item {
            border: 1px solid #EFEDF5;
            border-radius: 10px;
            padding: 17px;
            margin-top: 13px;
        }

        .question-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }

        .question-number {
            font-size: 10px;
            color: #A09BAF;
            margin-bottom: 7px;
        }

        .question-title {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.5;
        }

        .question-meta {
            color: #898598;
            font-size: 10px;
            margin-top: 8px;
        }

        .question-actions {
            display: flex;
            gap: 7px;
            flex-shrink: 0;
        }

        .text-btn {
            border: none;
            background: #F3F1F8;
            color: #6C4CF1;
            border-radius: 7px;
            padding: 8px 10px;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .delete-btn {
            background: #FFF0F0;
            color: #D84B4B;
        }

        details {
            margin-top: 16px;
            border-top: 1px solid #F0EEF5;
            padding-top: 13px;
        }

        summary {
            font-size: 11px;
            font-weight: 700;
            color: #6C4CF1;
            cursor: pointer;
        }

        .edit-form { margin-top: 18px; }

        .empty {
            padding: 35px 15px;
            text-align: center;
            color: #A09BAF;
            font-size: 12px;
            line-height: 1.8;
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
            .container { padding: 25px 14px 50px; }
            .card, .form-heading { padding: 19px; }
            .question-top { flex-direction: column; }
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

    <a href="{{ route('dashboard') }}" class="back">
        ← Back to Dashboard
    </a>

    <section class="form-heading">
        <h1>{{ $form->title }}</h1>

        <p>
            {{ $form->description ?: 'Belum ada deskripsi formulir.' }}
        </p>

        <span class="draft-label">
            {{ strtoupper($form->status) }}
        </span>
    </section>

    <!-- FORM PUBLICATION -->
    <section class="card">

        <h2>Form Settings</h2>

        <p class="card-description">
            Atur status formulir dan bagikan link kepada peserta.
        </p>

        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">

            <a
                href="{{ route('forms.preview', $form->id) }}"
                target="_blank"
                class="secondary-btn"
            >
                Preview Form
            </a>

            <a
                href="{{ route('responses.index', $form->id) }}"
                class="secondary-btn"
            >
                View Responses
            </a>

            @if ($form->status !== 'published')

                <form
                    action="{{ route('forms.publish', $form->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin mempublikasikan formulir ini?')"
                >
                    @csrf

                    <button type="submit" class="primary-btn">
                        Publish Form
                    </button>
                </form>

            @else

                <form
                    action="{{ route('forms.close', $form->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menutup formulir ini?')"
                >
                    @csrf

                    <button
                        type="submit"
                        class="primary-btn"
                        style="background:#D84B4B;"
                    >
                        Close Form
                    </button>
                </form>

            @endif

        </div>

        @if ($form->status === 'published')

            <div style="background:#F6F4FC;padding:15px;border-radius:9px;">

                <label style="font-size:11px;font-weight:700;display:block;margin-bottom:9px;">
                    Public Form Link
                </label>

                <div style="display:flex;gap:8px;">

                    <input
                        type="text"
                        id="publicLink"
                        value="{{ route('forms.public', $form->slug) }}"
                        readonly
                        style="flex:1;min-width:0;padding:11px;border:1px solid #E9E6F0;border-radius:7px;font-size:11px;"
                    >

                    <button
                        type="button"
                        class="primary-btn"
                        onclick="copyPublicLink()"
                    >
                        Copy
                    </button>

                </div>

                <p style="font-size:10px;color:#898598;margin-top:9px;">
                    Bagikan link ini agar peserta dapat melihat formulir.
                </p>

            </div>

        @elseif ($form->status === 'closed')

            <p style="font-size:11px;color:#D88A32;">
                Formulir sudah ditutup. Kamu dapat mempublikasikannya kembali jika diperlukan.
            </p>

        @else

            <p style="font-size:11px;color:#898598;">
                Formulir masih berupa draft dan belum dapat diakses melalui link publik.
            </p>

        @endif

    </section>

    @if (session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="notice error-notice">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="notice error-notice">
            Ada data yang belum sesuai. Periksa kembali formulir pertanyaan.
            <ul style="margin:8px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ADD QUESTION -->
    <section class="card">

        <h2>Add a Question</h2>

        <p class="card-description">
            Buat pertanyaan yang akan dijawab oleh peserta formulir.
        </p>

        <form
            action="{{ route('forms.questions.store', $form->id) }}"
            method="POST"
            class="question-form"
        >
            @csrf

            <div class="field">
                <label for="question">Question Title *</label>

                <input
                    type="text"
                    name="question"
                    id="question"
                    value="{{ old('question') }}"
                    placeholder="Contoh: Siapa nama lengkap Anda?"
                    maxlength="255"
                    required
                >
            </div>

            <div class="field">
                <label for="type">Question Type *</label>

                <select name="type" class="type-select" required>
                    <option value="short_answer">Short Answer</option>
                    <option value="paragraph">Paragraph</option>
                    <option value="email">Email</option>
                    <option value="number">Number</option>
                    <option value="multiple_choice">Multiple Choice</option>
                    <option value="dropdown">Dropdown</option>
                </select>
            </div>

            <div class="options-area">
                <label style="display:block;font-size:11px;font-weight:700;margin-bottom:10px;">
                    Answer Options *
                </label>

                <div class="options-list">
                    <div class="option-row">
                        <input type="text" name="options[]" placeholder="Option 1">
                        <button type="button" class="remove-option">×</button>
                    </div>

                    <div class="option-row">
                        <input type="text" name="options[]" placeholder="Option 2">
                        <button type="button" class="remove-option">×</button>
                    </div>
                </div>

                <button type="button" class="add-option">
                    + Add Option
                </button>
            </div>

            <div class="field">
                <label class="required-check">
                    <input type="checkbox" name="is_required" value="1">
                    Required question
                </label>
            </div>

            <button type="submit" class="primary-btn">
                + Add Question
            </button>

        </form>

    </section>

    <!-- QUESTION LIST -->
    <section class="card">

        <h2>Form Questions ({{ $questions->count() }})</h2>

        <p class="card-description">
            Daftar pertanyaan yang sudah ditambahkan ke formulir ini.
        </p>

        @forelse ($questions as $index => $question)

            <article class="question-item">

                <div class="question-top">

                    <div>
                        <div class="question-number">
                            QUESTION {{ $index + 1 }}
                        </div>

                        <div class="question-title">
                            {{ $question->question }}
                        </div>

                        <div class="question-meta">
                            {{ ucwords(str_replace('_', ' ', $question->type)) }}
                            ·
                            {{ $question->is_required ? 'Required' : 'Optional' }}
                        </div>

                        @if (in_array($question->type, ['multiple_choice', 'dropdown']))
                            <div class="question-meta">
                                Options:
                                {{ implode(', ', $question->options ?? []) }}
                            </div>
                        @endif
                    </div>

                    <div class="question-actions">

                        <button
                            type="button"
                            class="text-btn"
                            onclick="document.getElementById('edit-{{ $question->id }}').open = !document.getElementById('edit-{{ $question->id }}').open"
                        >
                            Edit
                        </button>

                        <form
                            action="{{ route('forms.questions.destroy', [$form->id, $question->id]) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus pertanyaan ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="text-btn delete-btn">
                                Delete
                            </button>
                        </form>

                    </div>

                </div>

                <details id="edit-{{ $question->id }}">

                    <summary>Edit this question</summary>

                    <form
                        action="{{ route('forms.questions.update', [$form->id, $question->id]) }}"
                        method="POST"
                        class="edit-form question-form"
                    >
                        @csrf
                        @method('PUT')

                        <div class="field">
                            <label>Question Title *</label>

                            <input
                                type="text"
                                name="question"
                                value="{{ $question->question }}"
                                maxlength="255"
                                required
                            >
                        </div>

                        <div class="field">
                            <label>Question Type *</label>

                            <select name="type" class="type-select" required>
                                @foreach ([
                                    'short_answer' => 'Short Answer',
                                    'paragraph' => 'Paragraph',
                                    'email' => 'Email',
                                    'number' => 'Number',
                                    'multiple_choice' => 'Multiple Choice',
                                    'dropdown' => 'Dropdown',
                                ] as $value => $label)
                                    <option
                                        value="{{ $value }}"
                                        @selected($question->type === $value)
                                    >
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="options-area">
                            <label style="display:block;font-size:11px;font-weight:700;margin-bottom:10px;">
                                Answer Options *
                            </label>

                            <div class="options-list">
                                @foreach ($question->options ?? ['', ''] as $option)
                                    <div class="option-row">
                                        <input
                                            type="text"
                                            name="options[]"
                                            value="{{ $option }}"
                                            placeholder="Answer option"
                                        >
                                        <button type="button" class="remove-option">×</button>
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" class="add-option">
                                + Add Option
                            </button>
                        </div>

                        <div class="field">
                            <label class="required-check">
                                <input
                                    type="checkbox"
                                    name="is_required"
                                    value="1"
                                    @checked($question->is_required)
                                >
                                Required question
                            </label>
                        </div>

                        <button type="submit" class="primary-btn">
                            Save Changes
                        </button>

                    </form>

                </details>

            </article>

        @empty

            <div class="empty">
                <div style="font-size:30px;margin-bottom:10px;">▤</div>
                Belum ada pertanyaan.<br>
                Mulai tambahkan pertanyaan melalui formulir di atas.
            </div>

        @endforelse

    </section>

    <div class="footer">
        © {{ date('Y') }} FORMLY. All rights reserved.
    </div>

</main>

<script>
    // Mengatur fitur tambah dan edit pertanyaan
    function setupQuestionForm(form) {
        const typeSelect = form.querySelector('.type-select');
        const optionsArea = form.querySelector('.options-area');
        const optionsList = form.querySelector('.options-list');
        const addOptionButton = form.querySelector('.add-option');

        function updateOptionsVisibility() {
            const needsOptions = [
                'multiple_choice',
                'dropdown'
            ].includes(typeSelect.value);

            optionsArea.style.display = needsOptions ? 'block' : 'none';

            optionsList.querySelectorAll('input').forEach(input => {
                input.required = needsOptions;
            });
        }

        function addOption() {
            const row = document.createElement('div');
            row.className = 'option-row';

            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'options[]';
            input.placeholder = 'Answer option';

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'remove-option';
            removeButton.textContent = '×';

            row.append(input, removeButton);
            optionsList.appendChild(row);

            input.required = ['multiple_choice', 'dropdown'].includes(typeSelect.value);
        }

        typeSelect.addEventListener('change', updateOptionsVisibility);

        addOptionButton.addEventListener('click', addOption);

        optionsList.addEventListener('click', event => {
            if (!event.target.classList.contains('remove-option')) return;

            const rows = optionsList.querySelectorAll('.option-row');

            if (rows.length <= 2) {
                alert('Minimal dua opsi harus tersedia.');
                return;
            }

            event.target.closest('.option-row').remove();
        });

        updateOptionsVisibility();
    }

    // Mengaktifkan fitur Form Builder
    document.querySelectorAll('.question-form').forEach(setupQuestionForm);


    // Menyalin link formulir publik
    function copyPublicLink() {
        const link = document.getElementById('publicLink');

        if (!link) {
            alert('Link formulir tidak ditemukan.');
            return;
        }

        navigator.clipboard.writeText(link.value)
            .then(() => {
                alert('Link formulir berhasil disalin!');
            })
            .catch(() => {
                link.select();
                link.setSelectionRange(0, 99999);

                const copied = document.execCommand('copy');

                if (copied) {
                    alert('Link formulir berhasil disalin!');
                } else {
                    alert('Gagal menyalin link. Silakan salin secara manual.');
                }
            });
    }
</script>

</body>
</html>
