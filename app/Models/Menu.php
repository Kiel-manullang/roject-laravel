<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'image',
        'price',
        'stock',
        'is_available',
        'is_recommended',
        'type',
        'rating',
        'total_reviews',
        'total_sold',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'rating' => 'decimal:1',
            'is_available' => 'boolean',
            'is_recommended' => 'boolean',
        ];
    }

    // Auto generate slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($menu) {
            if (empty($menu->slug)) {
                $menu->slug = Str::slug($menu->name);
            }
        });
    }

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)->where('stock', '>', 0);
    }

    public function scopeRecommended($query)
    {
        return $query->where('is_recommended', true);
    }

    public function scopeFood($query)
    {
        return $query->where('type', 'food');
    }

    public function scopeDrink($query)
    {
        return $query->where('type', 'drink');
    }

    // Helpers
    public function getImageUrl()
    {
        if ($this->image && $this->image !== 'default-menu.jpg') {
            return asset('storage/menus/' . $this->image);
        }
        return asset('assets/images/default-menu.jpg');
    }

    public function formatPrice()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}