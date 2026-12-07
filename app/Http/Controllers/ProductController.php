<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where('user_id', Auth::id())
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($request->platform, function ($query, $platform) {
                $query->where('platform', $platform);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'platform' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'affiliate_url' => 'nullable|url|max:2048',
            'image_url' => 'nullable|url|max:2048',
            'status' => 'required|in:draft,active,inactive',
            'notes' => 'nullable|string',
        ]);

        $data['user_id'] = Auth::id();

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'platform' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'affiliate_url' => 'nullable|url|max:2048',
            'image_url' => 'nullable|url|max:2048',
            'status' => 'required|in:draft,active,inactive',
            'notes' => 'nullable|string',
        ]);

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
