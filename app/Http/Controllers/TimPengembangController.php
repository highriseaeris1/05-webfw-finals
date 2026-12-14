<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class TimPengembangController extends Controller
{
    /**
     * Halaman statis tim pengembang. Dipisah dari footer agar identitas
     * kelompok punya ruang sendiri dan tidak membebani setiap halaman.
     */
    public function index(): View
    {
        return view('team.index');
    }
}
