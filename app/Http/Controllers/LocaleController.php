<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LocaleController extends Controller
{
    public function switch($locale)
    {
        if (in_array($locale, ['en', 'id', 'ja', 'zh_CN'])) {
            session()->put('locale', $locale);
        }
        return back();
    }
}
