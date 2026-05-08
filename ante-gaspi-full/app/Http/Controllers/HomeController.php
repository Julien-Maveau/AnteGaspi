<?php
// app/Http/Controllers/HomeController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        return view('home.index');
    }

    public function switchLang(Request $request, string $locale) {
        abort_unless(in_array($locale, ['fr', 'en']), 404);
        session(['locale' => $locale]);
        app()->setLocale($locale);
        return redirect()->back();
    }
}
