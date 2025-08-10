<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch(Request $request)
    {
        $locale = $request->input('locale', config('app.locale'));
        $request->session()->put('locale', $locale);
        return redirect()->back();
    }
}
