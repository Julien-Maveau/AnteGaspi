<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\PredictionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PredictionController extends Controller
{
    public function __construct(private PredictionService $predictionService) {}

    public function index()
    {
        $storeId  = Auth::user()->store_id;
        $products = Product::with(['stock', 'sales' => fn($q) => $q->orderByDesc('sale_date')->take(30)])
            ->where('store_id', $storeId)
            ->where('is_active', true)
            ->get()
            ->map(function ($product) {
                $product->recommended_qty = $this->predictionService->recommendedQuantity($product, 7);
                return $product;
            });

        return view('predictions.index', compact('products'));
    }

    public function show(Product $product)
    {
        $this->authorizeStore($product);

        $predictions  = $this->predictionService->getPredictions($product, 30);
        $salesHistory = $product->sales()
            ->orderBy('sale_date')
            ->take(90)
            ->get()
            ->map(fn($s) => ['date' => $s->sale_date->toDateString(), 'qty' => (float)$s->quantity_sold]);

        $recommended = $this->predictionService->recommendedQuantity($product, 7);

        return view('predictions.show', compact('product', 'predictions', 'salesHistory', 'recommended'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'items'                    => 'required|array|min:1',
            'items.*.product_id'       => 'required|exists:products,id',
            'items.*.quantity'         => 'required|numeric|min:0.001',
            'expected_delivery_date'   => 'nullable|date|after:today',
            'notes'                    => 'nullable|string|max:500',
        ]);

        $user = Auth::user();

        DB::transaction(function () use ($request, $user) {
            $order = Order::create([
                'store_id'               => $user->store_id,
                'user_id'                => $user->id,
                'status'                 => 'pending',
                'order_date'             => today(),
                'expected_delivery_date' => $request->expected_delivery_date,
                'notes'                  => $request->notes,
            ]);

            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                OrderItem::create([
                    'order_id'         => $order->id,
                    'product_id'       => $product->id,
                    'quantity_ordered'  => $item['quantity'],
                    'unit_price'       => $product->unit_price,
                ]);
            }
        });

        return redirect()->route('predictions.history')
            ->with('success', __('messages.order_placed'));
    }

    public function history()
    {
        $orders = Order::with(['items.product'])
            ->where('store_id', Auth::user()->store_id)
            ->orderByDesc('order_date')
            ->paginate(15);

        return view('predictions.history', compact('orders'));
    }

    private function authorizeStore(Product $product): void
    {
        abort_unless($product->store_id === Auth::user()->store_id, 403);
    }
}
