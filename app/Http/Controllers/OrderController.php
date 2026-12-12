<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status', 'semua');

        $ordersQuery = Order::with('product')->latest();

        if (in_array($statusFilter, ['baru', 'diproses', 'selesai'], true)) {
            $ordersQuery->where('status', $statusFilter);
        }

        $orders = $ordersQuery->get();
        $allOrders = Order::with('product')->get();

        $totalOrders = $allOrders->count();
        $totalBottles = $allOrders->sum('quantity');
        $totalRevenue = $allOrders->sum('total_price');
        $totalProfit = $allOrders->sum(function (Order $order): int {
            $costPerUnit = $order->product?->production_cost ?? 9000;

            return ($order->unit_price - $costPerUnit) * $order->quantity;
        });

        return view('orders', compact(
            'orders',
            'statusFilter',
            'totalOrders',
            'totalBottles',
            'totalRevenue',
            'totalProfit'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_type' => ['required', 'string', 'max:60'],
            'quantity' => ['required', 'integer', 'min:1', 'max:200'],
            'delivery_address' => ['required', 'string', 'max:400'],
            'notes' => ['nullable', 'string', 'max:400'],
        ], [
            'product_id.required' => 'Silakan pilih varian produk KopiSubur.',
            'customer_name.required' => 'Nama pemesan wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'quantity.min' => 'Jumlah minimal 1 botol.',
            'delivery_address.required' => 'Alamat pengiriman atau titik temu wajib diisi.',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $nextNumber = (Order::max('id') ?? 0) + 1;
        $orderCode = 'KS-' . now()->format('Ymd') . '-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        $order = Order::create([
            'order_code' => $orderCode,
            'product_id' => $product->id,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_type' => $validated['customer_type'],
            'quantity' => $validated['quantity'],
            'unit_price' => $product->price,
            'total_price' => $product->price * $validated['quantity'],
            'delivery_address' => $validated['delivery_address'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'baru',
        ]);

        return redirect('/#pesan')->with('order_success', [
            'order_code' => $order->order_code,
            'customer_name' => $order->customer_name,
            'product_name' => $product->name,
            'quantity' => $order->quantity,
            'total_formatted' => $order->formatted_total,
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,diproses,selesai'],
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()
            ->route('orders.index', ['status' => $request->input('current_filter', 'semua')])
            ->with('status_updated', "Status pesanan {$order->order_code} diperbarui menjadi {$validated['status']}.");
    }
}
