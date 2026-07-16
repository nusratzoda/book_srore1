<?php

namespace App\Http\Controllers;

class CabinetController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load('purchases.book');

        return view('cabinet.index', compact('user'));
    }
}
