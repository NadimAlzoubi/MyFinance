<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class WalletController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Wallets/Index', [
            'wallets' => Auth::user()->wallets()->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:cash,bank,credit_card,other',
            'balance' => 'required|numeric',
            'color' => 'nullable|string|max:7',
        ]);

        Auth::user()->wallets()->create($validated);

        return redirect()->back()->with('success', 'Wallet created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Wallet $wallet)
    {
        if ($wallet->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:cash,bank,credit_card,other',
            'balance' => 'required|numeric',
            'color' => 'nullable|string|max:7',
        ]);

        $wallet->update($validated);

        return redirect()->back()->with('success', 'Wallet updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Wallet $wallet)
    {
        if ($wallet->user_id !== Auth::id()) {
            abort(403);
        }

        if ($wallet->expenses()->exists()) {
            return redirect()->back()->with('error', 'Cannot delete wallet with associated expenses.');
        }

        $wallet->delete();

        return redirect()->back()->with('success', 'Wallet deleted successfully.');
    }
}
