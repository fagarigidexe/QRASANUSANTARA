<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user && $user->role === 'admin') {
            return view('dashboard.admin');
        } elseif ($user && $user->role === 'kasir') {
            // Load menus and pending orders for kasir
            $menus = Menu::orderBy('name')->get();
            $orders = Order::where('status', 'pending')->latest()->get();

            return view('dashboard.kasir', compact('menus', 'orders'));
        }

        return view('dashboard.index');
    }

    /**
     * Update stock for a menu item (kasir action)
     */
    public function updateStock(Request $request, Menu $menu)
    {
        $user = auth()->user();
        if (! $user || $user->role !== 'kasir') {
            abort(403);
        }

        $data = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $menu->stock = $data['stock'];
        $menu->save();

        return back()->with('success', 'Stok diperbarui.');
    }

    /**
     * Kasir accepts/marks an order as completed
     */
    public function acceptOrder(Request $request, Order $order)
    {
        $user = auth()->user();
        if (! $user || $user->role !== 'kasir') {
            abort(403);
        }

        $order->status = 'completed';
        $order->save();

        return back()->with('success', 'Pesanan diterima.');
    }
}
