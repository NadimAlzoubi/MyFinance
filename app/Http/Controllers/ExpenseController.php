<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Models\Category;
use App\Models\Expense;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ExpenseController extends Controller
{
    use AuthorizesRequests;
    
    public function index(Request $request)
    {
        $filters = $request->only(['from_date', 'to_date', 'category_id']);

        $expenses = $request->user()->expenses()
            ->with('category:id,name,color') // Eager load with specific columns
            ->filter($filters)
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Expenses/Index', [
            'expenses' => $expenses,
            'categories' => Category::forCurrentUser()->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }

    public function store(StoreExpenseRequest $request)
    {
        $request->user()->expenses()->create($request->validated());
        return redirect()->route('expenses.index')->with('success', 'Expense added.');
    }

    public function update(UpdateExpenseRequest $request, Expense $expense)
    {
        $this->authorize('update', $expense);
        $expense->update($request->validated());
        return redirect()->back()->with('success', 'Expense updated.');
    }

    public function destroy(Expense $expense)
    {
        $this->authorize('delete', $expense);
        $expense->delete();
        return redirect()->back()->with('success', 'Expense deleted.');
    }
}