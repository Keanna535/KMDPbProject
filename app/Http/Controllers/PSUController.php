<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PSUController extends Controller
{
    public function welcome(string $author, string $systemName): View
    {
        return view('psu.welcome', compact('author', 'systemName'));
    }

    public function mission(): View
    {
        return view('psu.mission');
    }

    public function vision(): View
    {
        return view('psu.vision');
    }

    public function EOMSPolicy(): View
    {
        return view('psu.eoms');
    }

    public function student(string $name, string $course): View
    {
        return view('student.student', [
            'name' => $name,
            'course' => $course,
            'date' => now()->toDateString(),
        ]);
    }
}
