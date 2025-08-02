<?php

namespace App\Http\Controllers\Menu;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:manager|cashier');
    }

    public function index(): View
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->paginate(15);

        return view('menu.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('menu.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $file     = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path     = $file->storeAs('public/products', $filename);

            // Optional: resize
            $image = Image::make(storage_path("app/{$path}"))->resize(600, null, function ($c) {
                $c->aspectRatio();
                $c->upsize();
            });
            $image->save();

            $data['photo'] = "products/{$filename}";
        }

        Product::create($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->get();

        return view('menu.products.edit', compact('product', 'categories'));
    }

    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            // Delete old
            if ($product->photo) {
                Storage::delete('public/' . $product->photo);
            }
            // Store new
            $file     = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path     = $file->storeAs('public/products', $filename);

            $image = Image::make(storage_path("app/{$path}"))->resize(600, null, function ($c) {
                $c->aspectRatio();
                $c->upsize();
            });
            $image->save();

            $data['photo'] = "products/{$filename}";
        }

        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        // Delete photo
        if ($product->photo) {
            Storage::delete('public/' . $product->photo);
        }
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
