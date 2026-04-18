<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'table_id',
        'order_type',
        'delivery_address',
        'customer_name',
        'customer_phone',
        'notes',
        'subtotal',
        'tax',
        'delivery_fee',
        'total',
        'status',
        'payment_status',
        'confirmed_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'confirmed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    // Auto generate order number
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    // Helpers
    public function getStatusBadge()
    {
        $badges = [
            'pending' => '<span class="badge badge-warning">Menunggu</span>',
            'confirmed' => '<span class="badge badge-info">Dikonfirmasi</span>',
            'preparing' => '<span class="badge badge-primary">Diproses</span>',
            'ready' => '<span class="badge badge-success">Siap</span>',
            'on_delivery' => '<span class="badge badge-info">Dikirim</span>',
            'completed' => '<span class="badge badge-success">Selesai</span>',
            'cancelled' => '<span class="badge badge-danger">Dibatalkan</span>',
        ];

        return $badges[$this->status] ?? '';
    }

    public function formatTotal()
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }
}