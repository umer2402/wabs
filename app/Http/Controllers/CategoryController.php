<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Category::forBusiness($this->business()->id)
            ->withCount('products')
            ->latest();

        if ($request->filled('search')) {
            $query->where('category_name', 'like', '%'.$request->string('search')->trim().'%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        return view('categories.index', [
            'categories' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function create(): View
    {
        return view('categories.form', [
            'category' => new Category(),
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['business_id'] = $this->business()->id;

        if ($request->hasFile('category_image')) {
            $data['category_image'] = $request->file('category_image')->store('categories', 'public');
        }

        Category::create($data);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(Category $category): View
    {
        $this->ensureBusinessOwnership($category);

        return view('categories.form', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $this->ensureBusinessOwnership($category);
        $data = $request->validated();

        if ($request->hasFile('category_image')) {
            if ($category->category_image) {
                Storage::disk('public')->delete($category->category_image);
            }

            $data['category_image'] = $request->file('category_image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->ensureBusinessOwnership($category);

        if ($category->category_image) {
            Storage::disk('public')->delete($category->category_image);
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
