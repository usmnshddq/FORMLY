<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $forms = $user->forms()
            ->latest()
            ->take(5)
            ->get();

        $totalForms = $user->forms()->count();

        $publishedForms = $user->forms()
            ->where('status', 'published')
            ->count();

        $draftForms = $user->forms()
            ->where('status', 'draft')
            ->count();

        $closedForms = $user->forms()
            ->where('status', 'closed')
            ->count();

        return view('dashboard', compact(
            'user',
            'forms',
            'totalForms',
            'publishedForms',
            'draftForms',
            'closedForms'
        ));
    }
}
