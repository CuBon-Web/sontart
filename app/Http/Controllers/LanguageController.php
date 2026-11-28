<?php

namespace App\Http\Controllers;

use App\models\language\Language;
use Illuminate\Http\Request;
use Session;

class LanguageController extends Controller
{
    public function index(Request $request)
    {
        $code = (string) $request->code;
        $active = Language::where('code', $code)->where('status', 1)->exists();
        if ($active) {
            Session::put('locale', $code);
        }

        return redirect()->back(302, [], url('/'));
    }
}
