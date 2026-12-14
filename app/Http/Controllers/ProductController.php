<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\NeocitiesStorage;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Public product catalog: buyer can browse active products.
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)->with('seller')->latest();

        // Search by product name/category.
        if ($request->filled('q')) {
            $search = $request->string('q')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Product::where('is_active', true)
            ->whereNotNull('category')
            ->where('category', '<>', '')
            ->distinct()
            ->orderBy('category')
            ->limit(8)
            ->pluck('category');

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        $sellerPreview = false;
        return view('products.show', compact('product', 'sellerPreview'));
    }

    public function sellerView(Product $product)
    {
        $this->ensureSellerOwns($product);
        $sellerPreview = true;
        return view('products.show', compact('product', 'sellerPreview'));
    }

    public function sellerIndex()
    {
        // Seller only sees products owned by the logged-in account.
        $products = Product::where('seller_id', auth()->id())->latest()->paginate(12);
        return view('seller.products.index', compact('products'));
    }

    public function create()
    {
        return view('seller.products.create');
    }

    public function edit(Product $product)
    {
        $this->ensureSellerOwns($product);
        return view('seller.products.create', compact('product'));
    }

    public function store(Request $request, NeocitiesStorage $files)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'model' => ['nullable', 'string', 'max:150'],
            'specs' => ['nullable', 'string', 'max:3000'],
            'description' => ['nullable', 'string', 'max:5000'],
            'category' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:999999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $sellerId = auth()->id();
        $name = mb_strtolower(trim($data['name']));
        $model = mb_strtolower(trim($data['model'] ?? ''));
        $specs = mb_strtolower(trim($data['specs'] ?? ''));

        // Prevent exact duplicates in this seller's catalog while allowing variants.
        $existingProduct = Product::where('seller_id', $sellerId)
            ->whereRaw('LOWER(name) = ?', [$name])
            ->whereRaw("LOWER(COALESCE(model, '')) = ?", [$model])
            ->whereRaw("LOWER(TRIM(COALESCE(specs, ''))) = ?", [$specs])
            ->where('price', $data['price'])
            ->orderBy('id')
            ->first();

        if ($existingProduct) {
            return redirect()->route('seller.products.index')->with(
                'success',
                'May eksaktong kaparehong product na sa account mo. Hindi nagdagdag ng duplicate at hindi binago ang stock.'
            );
        }

        // Validate image type/size before saving it to public uploads.
        if ($request->hasFile('image')) {
            $data['image_path'] = $files->upload($request->file('image'), 'products', true);
        }
        unset($data['image']);

        // Never accept seller_id from the form; use the authenticated user.
        $data['seller_id'] = $sellerId;
        Product::create($data);

        return redirect()->route('seller.products.index')->with('success', 'Naidagdag ang bagong product.');
    }

    public function update(Request $request, Product $product, NeocitiesStorage $files)
    {
        $this->ensureSellerOwns($product);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'model' => ['nullable', 'string', 'max:150'],
            'specs' => ['nullable', 'string', 'max:3000'],
            'description' => ['nullable', 'string', 'max:5000'],
            'category' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:999999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $name = mb_strtolower(trim($data['name']));
        $model = mb_strtolower(trim($data['model'] ?? ''));
        $specs = mb_strtolower(trim($data['specs'] ?? ''));
        $duplicateExists = Product::where('seller_id', auth()->id())
            ->where('id', '!=', $product->id)
            ->whereRaw('LOWER(name) = ?', [$name])
            ->whereRaw("LOWER(COALESCE(model, '')) = ?", [$model])
            ->whereRaw("LOWER(TRIM(COALESCE(specs, ''))) = ?", [$specs])
            ->where('price', $data['price'])
            ->exists();

        if ($duplicateExists) {
            return back()->withErrors([
                'name' => 'May eksaktong kaparehong product na sa account mo. Para gumawa ng variant, baguhin ang specs o presyo.',
            ])->withInput();
        }

        $oldImagePath = $product->image_path;
        if ($request->hasFile('image')) {
            $data['image_path'] = $files->upload($request->file('image'), 'products', true);
        }
        unset($data['image']);

        $product->update($data);

        if ($request->hasFile('image') && $oldImagePath) {
            $files->delete($oldImagePath);
        }

        return redirect()->route('seller.products.index')->with('success', 'Na-update ang product.');
    }

    public function destroy(Product $product)
    {
        $this->ensureSellerOwns($product);
        $product->delete();

        return redirect()->route('seller.products.index')->with(
            'success',
            'Na-delete ang product at inalis ito sa shop. Napanatili ang record para sa mga dating order.'
        );
    }

    private function ensureSellerOwns(Product $product): void
    {
        abort_unless((int) $product->seller_id === (int) auth()->id(), 403);
    }
}
