<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private function getCategories()
    {
        return Category::active()->orderBy('sort_order')->orderBy('id')->get();
    }

    public function index()
    {
        $products = Product::latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = $this->getCategories();
        return view('admin.products.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string'],
            'price'       => ['required', 'integer', 'min:0'],
            'rating'      => ['required', 'integer', 'min:1', 'max:5'],
            'badge'       => ['required', 'string', 'max:60'],
            'badge_class' => ['required', 'string', 'max:100'],
            'action'      => ['required', 'string', 'max:60'],
            'svg'         => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'max:2048'],
            'active'      => ['boolean'],
        ]);

        $data['active']   = $request->boolean('active');
        $data['category'] = Category::find($data['category_id'])->slug;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']);
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = $this->getCategories();
        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string'],
            'price'       => ['required', 'integer', 'min:0'],
            'rating'      => ['required', 'integer', 'min:1', 'max:5'],
            'badge'       => ['required', 'string', 'max:60'],
            'badge_class' => ['required', 'string', 'max:100'],
            'action'      => ['required', 'string', 'max:60'],
            'svg'         => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'max:2048'],
            'active'      => ['boolean'],
        ]);

        $data['active']   = $request->boolean('active');
        $data['category'] = Category::find($data['category_id'])->slug;

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->boolean('remove_image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    public function toggleActive(Product $product)
    {
        $product->update(['active' => ! $product->active]);
        return back()->with('success', 'Product status updated.');
    }
}
