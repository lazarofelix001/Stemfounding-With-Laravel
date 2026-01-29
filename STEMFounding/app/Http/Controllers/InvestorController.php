<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvestorController extends Controller
{

    public function wallet()
    {
        return view('investor.wallet');
    }
}
