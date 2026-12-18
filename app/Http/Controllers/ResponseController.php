<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ResponseController extends Controller
{
    public function store(Request $request, string $slug)
    {
        // Ambil formulir yang sudah dipublikasikan.
        $form = Form::with('questions')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $questions = $form->questions;
        $answers = $request->input('answers', []);

        if (!is_array($answers)) {
            throw ValidationException::withMessages([
                'answers' => 'Format jawaban tidak valid.',
            ]);
        }

        $errors = [];
        $questionIds = $questions->pluck('id')->map(fn ($id) => (string) $id)->all();

        // Pastikan tidak ada jawaban untuk pertanyaan yang bukan milik formulir ini.
        foreach (array_keys($answers) as $answerId) {
            if (!in_array((string) $answerId, $questionIds, true)) {
                $errors['answers'] = 'Terdapat jawaban yang tidak valid.';
                break;
            }
        }

        // Validasi setiap jawaban.
        foreach ($questions as $question) {
            $value = $answers[$question->id] ?? null;

            if (is_string($value)) {
                $value = trim($value);
            }

            $isEmpty = $value === null || $value === '';

            if ($question->is_required && $isEmpty) {
                $errors["answers.{$question->id}"] =
                    "Pertanyaan \"{$question->question}\" wajib diisi.";
                continue;
            }

            // Jawaban opsional yang kosong tidak perlu disimpan.
            if ($isEmpty) {
                continue;
            }

            if (!is_string($value) && !is_numeric($value)) {
                $errors["answers.{$question->id}"] =
                    'Format jawaban tidak valid.';
                continue;
            }

            $value = (string) $value;

            switch ($question->type) {
                case 'short_answer':
                case 'paragraph':
                    if (mb_strlen($value) > 10000) {
                        $errors["answers.{$question->id}"] =
                            'Jawaban maksimal 10.000 karakter.';
                    }
                    break;

                case 'email':
                    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $errors["answers.{$question->id}"] =
                            'Masukkan alamat email yang valid.';
                    }
                    break;

                case 'number':
                    if (!is_numeric($value)) {
                        $errors["answers.{$question->id}"] =
                            'Jawaban harus berupa angka.';
                    }
                    break;

                case 'multiple_choice':
                case 'dropdown':
                    $options = $question->options ?? [];

                    if (!in_array($value, $options, true)) {
                        $errors["answers.{$question->id}"] =
                            'Pilih salah satu opsi yang tersedia.';
                    }
                    break;

                default:
                    $errors["answers.{$question->id}"] =
                        'Tipe pertanyaan tidak valid.';
                    break;
            }

            // Simpan nilai yang sudah dinormalisasi.
            $answers[$question->id] = $value;
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }

        // Simpan respons dan seluruh jawabannya dalam satu transaksi.
        DB::transaction(function () use ($request, $form, $questions, $answers) {
            $response = Response::create([
                'form_id' => $form->id,
                'user_id' => $request->user()->id,
                'submitted_at' => now(),
            ]);

            foreach ($questions as $question) {
                $value = $answers[$question->id] ?? null;

                if ($value === null || $value === '') {
                    continue;
                }

                $response->answers()->create([
                    'question_id' => $question->id,
                    'answer_value' => $value,
                ]);
            }
        });

        return redirect()
            ->route('forms.public', $form->slug)
            ->with('success', 'Jawaban berhasil dikirim. Terima kasih telah mengisi formulir!');
    }
}
