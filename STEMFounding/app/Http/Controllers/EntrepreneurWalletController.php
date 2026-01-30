<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EntrepreneurWalletController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        $successfulProjects = $user->projects()
            ->where('status', 'inactive')
            ->where('current_funding', '>=', \DB::raw('min_funding'))
            ->get();

        return view('entrepreneur.wallet.index', compact('successfulProjects'));
    }


    public function withdraw(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $amount = $validated['amount'];
        $user = Auth::user();

        if ($user->wallet < $amount) {
            return redirect()->back()
                ->with('error', 'No tienes suficiente saldo para retirar.');
        }

        $user->decrement('wallet', $amount);

        return redirect()->back()
            ->with('success', '€' . number_format($amount, 2) . ' retirados exitosamente.');
    }
}
