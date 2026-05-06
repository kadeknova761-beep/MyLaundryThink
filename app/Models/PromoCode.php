<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PromoCode extends Model {
    protected $fillable = [
        'code','description','type','value','min_order','max_discount',
        'usage_limit','usage_count','starts_at','expires_at','is_active',
    ];
    protected $casts = [
        'starts_at'  => 'datetime',
        'expires_at' => 'datetime',
        'is_active'  => 'boolean',
    ];
    public function isValid(): bool {
        if (!$this->is_active) return false;
        if ($this->usage_limit && $this->usage_count >= $this->usage_limit) return false;
        if ($this->starts_at && now()->lt($this->starts_at)) return false;
        if ($this->expires_at && now()->gt($this->expires_at)) return false;
        return true;
    }
    public function calculateDiscount(float $subtotal): float {
        if (!$this->isValid()) return 0;
        if ($subtotal < $this->min_order) return 0;
        $discount = $this->type === 'percent'
            ? $subtotal * ($this->value / 100)
            : $this->value;
        if ($this->max_discount) $discount = min($discount, $this->max_discount);
        return $discount;
    }
}
