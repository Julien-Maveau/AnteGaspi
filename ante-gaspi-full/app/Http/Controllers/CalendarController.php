<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index() {
        return view('calendar.index');
    }

    /** Endpoint JSON pour FullCalendar */
    public function events()
    {
        $orders = Order::with('items.product')
            ->where('store_id', Auth::user()->store_id)
            ->whereNotNull('expected_delivery_date')
            ->get()
            ->map(fn($order) => [
                'id'    => $order->id,
                'title' => 'Commande #' . $order->id . ' (' . $order->statusLabel() . ')',
                'start' => $order->expected_delivery_date->toDateString(),
                'color' => match($order->status) {
                    'confirmed' => '#00cbcc',
                    'delivered' => '#00e5e5',
                    'cancelled' => '#dc3545',
                    default     => '#ffc107',
                },
                'url'   => route('stock.orders'),
                'extendedProps' => [
                    'status' => $order->statusLabel(),
                    'total'  => number_format($order->totalAmount(), 2) . ' €',
                    'items'  => $order->items->count(),
                ],
            ]);

        return response()->json($orders);
    }
}
