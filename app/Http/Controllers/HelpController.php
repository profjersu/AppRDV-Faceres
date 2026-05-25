<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HelpController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('help.index', [
            'role' => $request->user()->role,
        ]);
    }
}
