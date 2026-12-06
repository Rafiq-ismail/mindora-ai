<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'language' => [
                'required',
                'string',
                'in:ms,en,ar,zh,es,fr,ja,ko,id',
            ],
        ]);

        $language = $validated['language'];

        // Simpan pilihan bahasa dalam session.
        session(['locale' => $language]);

        // Simpan pilihan bahasa dalam akaun pengguna.
        if ($request->user()) {
            $request->user()
                ->forceFill([
                    'preferred_language' => $language,
                ])
                ->save();
        }

        // Tukar bahasa aplikasi.
        App::setLocale($language);

        return back()->with(
            'success',
            'Language updated successfully.'
        );
    }
}
