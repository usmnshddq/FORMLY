<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FormController extends Controller
{
    // Menampilkan seluruh formulir milik pengguna (My Forms)
    public function index(Request $request)
    {
        $forms = $request->user()
            ->forms()
            ->withCount('responses')
            ->latest()
            ->paginate(10);

        return view('forms.index', compact('forms'));
    }

    // Menampilkan halaman pembuatan formulir
    public function create()
    {
        return view('forms.create');
    }

    // Menyimpan formulir baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'title.required' => 'Judul formulir wajib diisi.',
            'title.max' => 'Judul formulir maksimal 255 karakter.',
            'description.max' => 'Deskripsi maksimal 2000 karakter.',
        ]);

        // Membuat slug dari judul formulir
        $baseSlug = Str::slug($validated['title']);

        if ($baseSlug === '') {
            $baseSlug = 'form';
        }

        $slug = $baseSlug;
        $counter = 1;

        // Memastikan slug tidak duplikat
        while (Form::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        // Menyimpan formulir
        $form = $request->user()->forms()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'slug' => $slug,
            'status' => 'draft',
        ]);

        return redirect()
            ->route('forms.builder', $form->id)
            ->with('success', 'Formulir berhasil dibuat.');
    }

    // Preview formulir milik pengguna
    public function preview(Request $request, int $formId)
    {
        $form = $request->user()
            ->forms()
            ->with('questions')
            ->findOrFail($formId);

        return view('forms.public', [
            'form' => $form,
            'isPreview' => true,
        ]);
    }

    // Menampilkan formulir publik berdasarkan slug
    public function publicShow(string $slug)
    {
        $form = Form::with('questions')
            ->where('slug', $slug)
            ->whereIn('status', ['published', 'closed'])
            ->firstOrFail();

        return view('forms.public', [
            'form' => $form,
            'isPreview' => false,
        ]);
    }

    // Mempublikasikan formulir
    public function publish(Request $request, int $formId)
    {
        $form = $request->user()
            ->forms()
            ->findOrFail($formId);

        // Memastikan formulir memiliki minimal satu pertanyaan
        if ($form->questions()->count() === 0) {
            return back()->with(
                'error',
                'Tambahkan minimal satu pertanyaan sebelum menerbitkan formulir.'
            );
        }

        $form->update([
            'status' => 'published',
        ]);

        return redirect()
            ->route('forms.builder', $form->id)
            ->with('success', 'Formulir berhasil dipublikasikan.');
    }

    // Menutup formulir
    public function close(Request $request, int $formId)
    {
        $form = $request->user()
            ->forms()
            ->findOrFail($formId);

        // Hanya formulir published yang bisa ditutup
        if ($form->status !== 'published') {
            return back()->with(
                'error',
                'Hanya formulir yang sudah dipublikasikan yang bisa ditutup.'
            );
        }

        $form->update([
            'status' => 'closed',
        ]);

        return back()->with(
            'success',
            'Formulir berhasil ditutup.'
        );
    }
}
