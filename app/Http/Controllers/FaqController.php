<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class FaqController extends Controller
{
    /**
     * Halaman pertanyaan umum publik. Seluruh teks diambil dari berkas
     * bahasa agar konsisten dalam bahasa Indonesia dan Inggris; halaman
     * ini tidak mengakses basis data sama sekali.
     */
    public function index(): View
    {
        return view('faq.index', [
            'categories' => __('ui.faq.categories'),
        ]);
    }
}
