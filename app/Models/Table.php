<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_number',
        'capacity',
        'qr_code',
        'status',
        'notes',
    ];

    // Relationships
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    // Helpers
    public function isAvailable()
    {
        return $this->status === 'available';
    }

    public function getQrCodeUrl()
    {
        return asset('storage/qrcodes/' . $this->qr_code);
    }
}