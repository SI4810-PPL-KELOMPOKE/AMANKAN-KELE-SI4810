<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\User\Controller;

class LowonganKerjaController extends Controller
{
    public function index()
    {
        return view('user.lowongan.index');
    }
}
