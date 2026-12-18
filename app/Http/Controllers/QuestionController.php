<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuestionController extends Controller
{
    private function ownedForm(Request $request, int $formId): Form
    {
        return $request->user()
            ->forms()
            ->findOrFail($formId);
    }

    public function builder(Request $request, int $formId)
    {
        $form = $this->ownedForm($request, $formId);

        $questions = $form->questions()
            ->orderBy('position')
            ->get();

        return view('forms.builder', compact('form', 'questions'));
    }

    public function store(Request $request, int $formId)
    {
        $form = $this->ownedForm($request, $formId);

        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'type' => [
                'required',
                Rule::in([
                    'short_answer',
                    'paragraph',
                    'email',
                    'number',
                    'multiple_choice',
                    'dropdown',
                ]),
            ],
            'is_required' => ['nullable', 'boolean'],
            'options' => ['nullable', 'array'],
            'options.*' => ['nullable', 'string', 'max:255'],
        ]);

        $options = null;

        if (in_array($validated['type'], ['multiple_choice', 'dropdown'])) {
            $options = collect($validated['options'] ?? [])
                ->map(fn ($option) => trim($option))
                ->filter()
                ->unique()
                ->values()
                ->all();

            if (count($options) < 2) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'options' => 'Tambahkan minimal dua opsi jawaban.',
                    ]);
            }
        }

        $position = (int) $form->questions()->max('position') + 1;

        $form->questions()->create([
            'question' => $validated['question'],
            'type' => $validated['type'],
            'options' => $options,
            'is_required' => $request->boolean('is_required'),
            'position' => $position,
        ]);

        return redirect()
            ->route('forms.builder', $form->id)
            ->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    public function update(
        Request $request,
        int $formId,
        int $questionId
    ) {
        $form = $this->ownedForm($request, $formId);

        $question = $form->questions()->findOrFail($questionId);

        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'type' => [
                'required',
                Rule::in([
                    'short_answer',
                    'paragraph',
                    'email',
                    'number',
                    'multiple_choice',
                    'dropdown',
                ]),
            ],
            'is_required' => ['nullable', 'boolean'],
            'options' => ['nullable', 'array'],
            'options.*' => ['nullable', 'string', 'max:255'],
        ]);

        $options = null;

        if (in_array($validated['type'], ['multiple_choice', 'dropdown'])) {
            $options = collect($validated['options'] ?? [])
                ->map(fn ($option) => trim($option))
                ->filter()
                ->unique()
                ->values()
                ->all();

            if (count($options) < 2) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'options' => 'Tambahkan minimal dua opsi jawaban.',
                    ]);
            }
        }

        $question->update([
            'question' => $validated['question'],
            'type' => $validated['type'],
            'options' => $options,
            'is_required' => $request->boolean('is_required'),
        ]);

        return redirect()
            ->route('forms.builder', $form->id)
            ->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function destroy(
        Request $request,
        int $formId,
        int $questionId
    ) {
        $form = $this->ownedForm($request, $formId);

        $question = $form->questions()->findOrFail($questionId);

        $question->delete();

        return redirect()
            ->route('forms.builder', $form->id)
            ->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
