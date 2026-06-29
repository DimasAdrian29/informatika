<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class StudentAccountController extends Controller
{
    public function index(): View
    {
        return view('admin.siswa.index', [
            'siswaList' => User::where('role', 'siswa')
                ->latest()
                ->get(),
        ]);
    }
}
