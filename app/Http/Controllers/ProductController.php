<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorPNG;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->withCount('movements')
            ->latest()
            ->paginate(20);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'barcode'           => 'nullable|string|unique:products,barcode',
            'category_id'       => 'nullable|exists:categories,id',
            'description'       => 'nullable|string',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'selling_price'     => 'required|numeric|min:0',
            'selling_price_tzs' => 'required|numeric|min:0',
            'stock_quantity'    => 'required|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        return redirect()->route('products.show', $product)
                         ->with('success', 'Product added successfully!');
    }

    public function edit(Product $product)
    {
        return view('products.edit', [
            'product'    => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'barcode'           => 'nullable|string|unique:products,barcode,' . $product->id,
            'category_id'       => 'nullable|exists:categories,id',
            'description'       => 'nullable|string',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'selling_price'     => 'required|numeric|min:0',
            'selling_price_tzs' => 'required|numeric|min:0',
            'stock_quantity'    => 'required|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.show', $product)
                         ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        if ($product->movements()->exists()) {
            return redirect()->route('products.index')
                ->with('error', "Cannot delete \"{$product->name}\" — it has sale/stock history. Delete is locked.");
        }

        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Product deleted successfully.');
    }

    public function show(Product $product)
    {
        $product->load('movements.user');
        return view('products.show', compact('product'));
    }

    public function barcode(Product $product)
    {
        $gen = new BarcodeGeneratorPNG();
        $png = $gen->getBarcode($product->barcode, $gen::TYPE_CODE_128, 2, 60);

        return response($png)->header('Content-Type', 'image/png');
    }

    /**
     * QR code — encodes the STABLE public URL using the product ID.
     * The ID never changes, so a printed QR stays valid forever.
     */
    public function qr(Product $product)
    {
        $url = route('public.product', $product->id);

        return response(
            \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                ->size(400)->margin(1)->generate($url)
        )->header('Content-Type', 'image/svg+xml');
    }

    public function printLabels(Request $request)
    {
        $query = Product::query();

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $copies = max(1, (int) $request->input('copies', 1));

        $products   = $query->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('products.labels', compact('products', 'categories', 'copies'));
    }

    public function printQrLabels(Request $request)
    {
        $query = Product::query();

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $copies = max(1, (int) $request->input('copies', 1));

        $products   = $query->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('products.qr_labels', compact('products', 'categories', 'copies'));
    }
}