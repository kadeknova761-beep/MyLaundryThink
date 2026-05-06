<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'name','slug','description','type','price_per_kg','price_flat',
        'estimated_days','min_weight_kg','is_express','free_pickup',
        'is_active','icon','badge','sort_order',
    ];

    protected $casts = [
        'is_express'  => 'boolean',
        'free_pickup' => 'boolean',
        'is_active'   => 'boolean',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getPriceDisplayAttribute(): string
    {
        if ($this->price_per_kg) {
            return 'Rp'.number_format($this->price_per_kg, 0, ',', '.').' / kg';
        }
        return 'Mulai Rp'.number_format($this->price_flat, 0, ',', '.');
    }
}
