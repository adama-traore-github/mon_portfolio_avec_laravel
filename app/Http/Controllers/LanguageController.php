<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class LanguageController extends Controller
{
    /**
     * Change la langue active en session après validation stricte.
     */
    public function switch(string $locale): RedirectResponse
    {
        if (in_array($locale, ['en', 'fr'], true)) {
            session()->put('locale', $locale);
        }

        return redirect()->back(fallback: route('home'));
    }
}
