<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'payment_method',
        'table_number',
        'status',
        'total_amount',
        'notes',
        'items_description',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'table_number' => 'integer',
    ];

    public function getTableNumberLabelAttribute()
    {
        return $this->table_number ? 'Meja ' . $this->table_number : '-';
    }

    /**
     * Get the payment method label
     */
    public function getPaymentMethodLabelAttribute()
    {
        return match ($this->payment_method) {
            'qris' => '💳 QRIS',
            'cash' => '💵 Tunai',
            default => 'Unknown',
        };
    }

    /**
     * Get the status label
     */
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'pending' => 'Menunggu',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => 'Unknown',
        };
    }

    /**
     * Generate unique order number
     */
    public static function generateOrderNumber()
    {
        $prefix = 'ORD-' . date('Ymd');
        $count = self::where('order_number', 'like', $prefix . '%')->count() + 1;
        return $prefix . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
