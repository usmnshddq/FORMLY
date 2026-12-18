<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;

class ResponseViewController extends Controller
{
    // Menampilkan daftar seluruh formulir beserta jumlah responsnya
    public function overview(Request $request)
    {
        $forms = $request->user()
            ->forms()
            ->withCount('responses')
            ->latest()
            ->paginate(10);

        return view('forms.responses.overview', compact('forms'));
    }

    // Menampilkan daftar respons dari suatu formulir
    public function index(Request $request, int $formId)
    {
        // Pastikan formulir dimiliki oleh pengguna yang sedang login
        $form = $request->user()
            ->forms()
            ->findOrFail($formId);

        // Ambil respons beserta data peserta
        $responses = $form->responses()
            ->with('user')
            ->withCount('answers')
            ->latest('submitted_at')
            ->paginate(10);

        return view('forms.responses.index', compact(
            'form',
            'responses'
        ));
    }

    // Menampilkan detail jawaban seorang peserta
    public function show(
        Request $request,
        int $formId,
        int $responseId
    ) {
        // Pastikan formulir dimiliki oleh pengguna yang sedang login
        $form = $request->user()
            ->forms()
            ->findOrFail($formId);

        // Pastikan respons berasal dari formulir tersebut
        $response = $form->responses()
            ->with(['user', 'answers.question'])
            ->findOrFail($responseId);

        return view('forms.responses.show', compact(
            'form',
            'response'
        ));
    }
}
