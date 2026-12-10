<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    /**
     * Set payment method in session
     */
    public function setPaymentMethod(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:qris,cash',
            'table_number' => 'required|integer|min:1',
        ]);

        session([
            'payment_method' => $validated['payment_method'],
            'table_number' => $validated['table_number'],
        ]);

        return redirect()->route('beranda')->with('success', 'Metode pembayaran berhasil dipilih: ' . strtoupper($validated['payment_method']) . ' - Meja ' . $validated['table_number']);
    }

    /**
     * Get current payment method
     */
    public function getPaymentMethod()
    {
        return session('payment_method', 'qris'); // default to qris
    }

    /**
     * Clear payment method
     */
    public function clearPaymentMethod()
    {
        session()->forget('payment_method');
        return redirect()->route('beranda');
    }
}
