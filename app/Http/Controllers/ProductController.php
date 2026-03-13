<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function daily()
    {
        $products = \App\Models\Product::where('type', 'daily')->latest()->get();
        return view('admin.products.daily', compact('products'));
    }

    public function bills()
    {
        $products = \App\Models\Product::where('type', 'bills')->latest()->get();
        return view('admin.products.bills', compact('products'));
    }

    public function entertainment()
    {
        $products = \App\Models\Product::where('type', 'entertainment')->latest()->get();
        return view('admin.products.entertainment', compact('products'));
    }

    public function games()
    {
        $products = \App\Models\Product::where('type', 'games')->latest()->get();
        return view('admin.products.games', compact('products'));
    }

    public function index(Request $request)
    {
        $query = \App\Models\Product::query();

        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->query('type'));
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->query('category'));
        }

        $products = $query->latest()->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    public function apiIndex(Request $request)
    {
        $query = \App\Models\Product::query();

        if ($request->has('type')) {
            $query->where('type', $request->query('type'));
        }

        if ($request->has('category')) {
            $query->where('category', $request->query('category'));
        }

        // Return only active products for the API/frontend
        $products = $query->where('status', 'aktif')->get();

        return response()->json($products);
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'nullable|url', // Assuming image is a URL string as per mockup "Masukkan Tautan"
            'code' => 'required|unique:products,code',
            'name' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'status' => 'required|string',
            'category' => 'required|string',
            'type' => 'required|string',
        ]);

        $product = \App\Models\Product::create($request->all());

        if ($request->type === 'bills') {
            return redirect()->route('products.bills')->with('success', 'Produk berhasil ditambahkan.');
        } elseif ($request->type === 'entertainment') {
            return redirect()->route('products.entertainment')->with('success', 'Produk berhasil ditambahkan.');
        } elseif ($request->type === 'games') {
            return redirect()->route('products.games')->with('success', 'Produk berhasil ditambahkan.');
        }

        return redirect()->route('products.daily')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        // Not used with Alpine modals, but kept for fallback or API usage
        $product = \App\Models\Product::findOrFail($id);
        return response()->json($product); 
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'image' => 'nullable|url',
            'code' => 'required|unique:products,code,'.$id,
            'name' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'status' => 'required|string',
            'category' => 'required|string',
            'type' => 'required|string',
        ]);

        $product = \App\Models\Product::findOrFail($id);
        $product->update($request->all());

        if ($product->type === 'bills') {
            return redirect()->route('products.bills')->with('success', 'Produk berhasil diperbarui.');
        } elseif ($product->type === 'entertainment') {
            return redirect()->route('products.entertainment')->with('success', 'Produk berhasil diperbarui.');
        } elseif ($product->type === 'games') {
            return redirect()->route('products.games')->with('success', 'Produk berhasil diperbarui.');
        }

        return redirect()->route('products.daily')->with('success', 'Produk berhasil diperbarui.');
    }

    public function sync(\App\Services\DigiflazzService $digiflazzService)
    {
        try {
            $count = $digiflazzService->syncProducts();
            return redirect()->back()->with('success', "Berhasil sinkronisasi $count produk dari Digiflazz.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal sinkronisasi: ' . $e->getMessage());
        }
    }

    public function updatePrice(Request $request, $id)
    {
        $request->validate([
            'profit' => 'required|numeric|min:0',
        ]);

        $product = \App\Models\Product::findOrFail($id);
        $product->profit = $request->profit;
        $product->price = $product->original_price + $request->profit;
        $product->save();

        return redirect()->back()->with('success', 'Harga jual berhasil diperbarui.');
    }

    public function updateStatusAll(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'status' => 'required|in:aktif,tidak aktif',
            'category' => 'nullable|string'
        ]);

        $query = \App\Models\Product::where('type', $request->type);
        
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        $count = $query->update(['status' => $request->status]);

        return redirect()->back()->with('success', "Berhasil memperbarui status $count produk.");
    }

    public function bulkMarkup(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'category' => 'nullable|string',
            'markup_type' => 'required|in:fixed,percent',
            'amount' => 'required|numeric|min:0',
        ]);

        $query = \App\Models\Product::where('type', $request->type);
        if ($request->category) {
            $query->where('category', $request->category);
        }

        $count = 0;
        // Chunk to handle many records without memory issues
        $query->chunk(100, function ($products) use ($request, &$count) {
            foreach ($products as $product) {
                if ($request->markup_type === 'fixed') {
                    $profit = $request->amount;
                } else {
                    $profit = $product->original_price * ($request->amount / 100);
                }
                
                $product->profit = $profit;
                $product->price = $product->original_price + $profit;
                $product->save();
                $count++;
            }
        });

        return redirect()->back()->with('success', "Berhasil memperbarui harga $count produk.");
    }

    public function destroy(string $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $type = $product->type;
        $product->delete();

        if ($type === 'bills') {
            return redirect()->route('products.bills')->with('success', 'Produk berhasil dihapus.');
        } elseif ($type === 'entertainment') {
            return redirect()->route('products.entertainment')->with('success', 'Produk berhasil dihapus.');
        } elseif ($type === 'games') {
            return redirect()->route('products.games')->with('success', 'Produk berhasil dihapus.');
        }

        return redirect()->route('products.daily')->with('success', 'Produk berhasil dihapus.');
    }
}
