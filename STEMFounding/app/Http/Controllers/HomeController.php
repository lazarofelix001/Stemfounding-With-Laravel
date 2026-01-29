<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

        public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'investor') {
            return redirect()->route('investor.projects.index');
        } elseif ($user->role === 'entrepreneur') {
            return redirect()->route('entrepreneur.projects.index');
        }

        return view('home');
    }
}
