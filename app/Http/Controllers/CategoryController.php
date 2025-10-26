<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CategoryController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        return Inertia::render('Categories/Index', [
            'categories' => Category::forCurrentUser()->withCount('expenses')->latest()->get(),
        ]);
    }

    public function store(StoreCategoryRequest $request)
    {
        $request->user()->categories()->create($request->validated());
        return redirect()->route('categories.index')->with('success', 'Category created.');
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $this->authorize('update', $category);
        $category->update($request->validated());
        return redirect()->route('categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);
        if ($category->expenses()->exists()) {
             return redirect()->route('categories.index')->with('error', 'Cannot delete category with associated expenses.');
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted.');
    }
}