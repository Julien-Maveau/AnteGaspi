<?php
// ── StockController ───────────────────────────────────────────────
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    public function index()
    {
        $storeId  = Auth::user()->store_id;
        $products = Product::with('stock')
            ->where('store_id', $storeId)
            ->where('is_active', true)
            ->orderBy('name')
            ->paginate(20);

        return view('stock.index', compact('products'));
    }

    public function show(Product $product)
    {
        abort_unless($product->store_id === Auth::user()->store_id, 403);
        $stock = $product->stock;
        return view('stock.show', compact('product', 'stock'));
    }

    public function update(Request $request, Stock $stock)
    {
        abort_unless($stock->store_id === Auth::user()->store_id, 403);
        $data = $request->validate([
            'quantity'      => 'required|numeric|min:0',
            'min_threshold' => 'required|numeric|min:0',
            'max_threshold' => 'nullable|numeric|min:0',
        ]);
        $stock->update(array_merge($data, ['last_updated' => today()]));
        return back()->with('success', __('messages.stock_updated'));
    }

    public function orders()
    {
        $orders = Order::with(['items.product'])
            ->where('store_id', Auth::user()->store_id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('stock.orders', compact('orders'));
    }
}
