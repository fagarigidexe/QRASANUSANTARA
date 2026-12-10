<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class OrderController extends Controller
{
    /**
     * Create a new order with selected payment method
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'total_amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
            'payment_method' => 'nullable|in:qris,cash',
            'table_number' => 'nullable|integer|min:1',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|integer|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $paymentMethod = $validated['payment_method'] ?? session('payment_method', 'qris');
        $tableNumber = $validated['table_number'] ?? session('table_number');

        session([
            'payment_method' => $paymentMethod,
            'table_number' => $tableNumber,
        ]);

        $items = collect($validated['items']);
        $menuIds = $items->pluck('menu_id')->unique()->values();

        try {
            $order = DB::transaction(function () use ($validated, $items, $menuIds, $paymentMethod, $tableNumber) {
                $menus = Menu::whereIn('id', $menuIds)->lockForUpdate()->get()->keyBy('id');

                foreach ($items as $item) {
                    $menu = $menus->get($item['menu_id']);
                    if (! $menu) {
                        throw new \Exception('Menu tidak ditemukan.');
                    }

                    $requestedQty = $item['quantity'];
                    if ($requestedQty > $menu->stock) {
                        throw new \Exception("Stok {$menu->name} hanya tersisa {$menu->stock} buah.");
                    }
                }

                foreach ($items as $item) {
                    $menu = $menus->get($item['menu_id']);
                    $menu->decrement('stock', $item['quantity']);
                }

                $itemsDescription = $items->map(function ($item) use ($menus) {
                    $menu = $menus->get($item['menu_id']);
                    return $menu ? $menu->name : null;
                })->filter()->implode(' - ');

                return Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'payment_method' => $paymentMethod,
                    'table_number' => $tableNumber,
                    'status' => 'pending',
                    'total_amount' => $validated['total_amount'],
                    'notes' => $validated['notes'] ?? null,
                    'items_description' => $itemsDescription,
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'order' => $order,
            'message' => 'Pesanan berhasil dibuat dengan metode pembayaran: ' . $order->payment_method_label,
            'qr_code_url' => $paymentMethod === 'qris'
                ? 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode("E-Waroeng QRIS Payment {$order->order_number} Rp {$order->total_amount}")
                : null,
        ]);
    }

    /**
     * Get all orders
     */
    public function index(Request $request)
    {
        $selectedDate = $request->query('date');
        $ordersQuery = Order::latest();

        $dateCount = null;
        $dateRevenue = null;

        if ($selectedDate) {
            try {
                $date = Carbon::parse($selectedDate)->startOfDay();
                $ordersQuery->whereBetween('created_at', [$date, $date->copy()->endOfDay()]);

                $dateCount = Order::whereBetween('created_at', [$date, $date->copy()->endOfDay()])->count();
                $dateRevenue = Order::whereBetween('created_at', [$date, $date->copy()->endOfDay()])->sum('total_amount');
            } catch (\Exception $e) {
                $selectedDate = null;
            }
        }

        $orders = $ordersQuery->paginate(15)->withQueryString();

        return view('orders.index', compact(
            'orders',
            'selectedDate',
            'dateCount',
            'dateRevenue'
        ));
    }

    /**
     * Show order details
     */
    public function show(Order $order)
    {
        return view('orders.show', compact('order'));
    }

    /**
     * Show printable receipt for order
     */
    public function receipt(Order $order)
    {
        return view('orders.receipt', compact('order'));
    }

    /**
     * Complete payment for order
     */
    public function completePayment(Order $order)
    {
        if ($order->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan sudah ' . $order->status_label,
            ], 400);
        }

        $order->update(['status' => 'completed']);

        return response()->json([
            'success' => true,
            'order' => $order,
            'message' => 'Pembayaran berhasil! Metode: ' . $order->payment_method_label,
            'receipt_url' => route('orders.receipt', $order),
        ]);
    }

    /**
     * Cancel order
     */
    public function cancel(Order $order)
    {
        if ($order->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak dapat dibatalkan',
            ], 400);
        }

        $order->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan dibatalkan',
        ]);
    }

    /**
     * Get current session payment method
     */
    public function getSessionPaymentMethod()
    {
        $paymentMethod = session('payment_method', 'qris');

        $label = match ($paymentMethod) {
            'qris' => '💳 QRIS',
            'cash' => '💵 Tunai',
            default => 'Unknown',
        };

        return response()->json([
            'payment_method' => $paymentMethod,
            'label' => $label,
        ]);
    }
}
