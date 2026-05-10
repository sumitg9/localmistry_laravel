<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('sort_order')->orderBy('id')->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'icon'        => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'sort_order'  => ['required', 'integer', 'min:0'],
        ]);

        $data['slug']   = Str::slug($data['name']);
        $data['active'] = $request->boolean('active');

        if (Category::where('slug', $data['slug'])->exists()) {
            return back()->withInput()->withErrors(['name' => 'A category with a similar name already exists.']);
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'icon'        => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'sort_order'  => ['required', 'integer', 'min:0'],
        ]);

        $data['slug']   = Str::slug($data['name']);
        $data['active'] = $request->boolean('active');

        if (Category::where('slug', $data['slug'])->where('id', '!=', $category->id)->exists()) {
            return back()->withInput()->withErrors(['name' => 'A category with a similar name already exists.']);
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Cannot delete a category that has products assigned to it. Reassign those products first.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }

    public function toggleActive(Category $category)
    {
        $category->update(['active' => ! $category->active]);
        return back()->with('success', 'Category status updated.');
    }
}
