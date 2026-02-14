<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ExpenseController extends Controller
{
    use AuthorizesRequests;
    
    public function index(Request $request)
    {
        $filters = $request->only(['from_date', 'to_date', 'category_id']);

        $expenses = $request->user()->expenses()
            ->with(['category:id,name,color', 'wallet:id,name,type,color']) // Eager load with specific columns
            ->filter($filters)
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Expenses/Index', [
            'expenses' => $expenses,
            'categories' => Category::forCurrentUser()->get(['id', 'name']),
            'wallets' => $request->user()->wallets()->get(['id', 'name', 'type']),
            'filters' => $filters,
        ]);
    }

    public function store(StoreExpenseRequest $request)
    {
        DB::transaction(function () use ($request) {
            $validated = $request->validated();
            $request->user()->expenses()->create($validated);

            $wallet = Wallet::find($validated['wallet_id']);
            if ($wallet) {
                $wallet->decrement('balance', $validated['amount']);
            }
        });

        return redirect()->route('expenses.index')->with('success', 'Expense added.');
    }

    public function update(UpdateExpenseRequest $request, Expense $expense)
    {
        $this->authorize('update', $expense);

        DB::transaction(function () use ($request, $expense) {
            $validated = $request->validated();

            // Revert old transaction
            $oldWallet = $expense->wallet;
            if ($oldWallet) {
                $oldWallet->increment('balance', $expense->amount);
            }

            // Update expense
            $expense->update($validated);

            // Apply new transaction
            $newWallet = Wallet::find($validated['wallet_id']);
            if ($newWallet) {
                $newWallet->decrement('balance', $validated['amount']);
            }
        });

        return redirect()->back()->with('success', 'Expense updated.');
    }

    public function destroy(Expense $expense)
    {
        $this->authorize('delete', $expense);

        DB::transaction(function () use ($expense) {
            // Refund to wallet
            $wallet = $expense->wallet;
            if ($wallet) {
                $wallet->increment('balance', $expense->amount);
            }

            $expense->delete();
        });

        return redirect()->back()->with('success', 'Expense deleted.');
    }
}