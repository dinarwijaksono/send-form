<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    public function index(string $code)
    {
        $data['code'] = $code;

        return view('form.index', $data);
    }

    public function question(string $code)
    {
        $data['code'] = $code;

        return view('form.question', $data);
    }

    public function answer(string $code)
    {
        $data['code'] = $code;

        return view('form.answer', $data);
    }
}
