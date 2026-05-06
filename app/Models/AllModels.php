<?php
// app/Models/Service.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Service extends Model {
    protected $fillable = ['name','slug','description','type','price_per_kg','price_flat','estimated_days','min_weight_kg','is_express','free_pickup','is_active','icon','badge','sort_order'];
    protected $casts = ['is_express'=>'boolean','free_pickup'=>'boolean','is_active'=>'boolean'];
    public function orders() { return $this->hasMany(Order::class); }
    public function getPriceDisplayAttribute(): string {
        if ($this->price_per_kg) return 'Rp'.number_format($this->price_per_kg,0,',','.').' / kg';
        return 'Mulai Rp'.number_format($this->price_flat,0,',','.');
    }
}

// -----------------------------------------------
// app/Models/OrderItem.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OrderItem extends Model {
    protected $fillable = ['order_id','item_name','quantity','price','notes'];
    public function order() { return $this->belongsTo(Order::class); }
}

// -----------------------------------------------
// app/Models/OrderStatusLog.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OrderStatusLog extends Model {
    protected $fillable = ['order_id','user_id','status','notes'];
    public function order() { return $this->belongsTo(Order::class); }
    public function user() { return $this->belongsTo(User::class); }
}

// -----------------------------------------------
// app/Models/Testimonial.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Testimonial extends Model {
    protected $fillable = ['user_id','order_id','rating','comment','is_featured','is_approved'];
    protected $casts = ['is_featured'=>'boolean','is_approved'=>'boolean'];
    public function user() { return $this->belongsTo(User::class); }
    public function order() { return $this->belongsTo(Order::class); }
}

// -----------------------------------------------
// app/Models/Notification.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Notification extends Model {
    protected $fillable = ['user_id','title','body','type','icon','is_read','action_url'];
    protected $casts = ['is_read'=>'boolean'];
    public function user() { return $this->belongsTo(User::class); }
}

// -----------------------------------------------
// app/Models/Setting.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Setting extends Model {
    protected $fillable = ['key','value','type'];
    public static function get(string $key, mixed $default = null): mixed {
        $s = static::where('key',$key)->first();
        return $s ? $s->value : $default;
    }
    public static function set(string $key, mixed $value): void {
        static::updateOrCreate(['key'=>$key], ['value'=>$value]);
    }
}

// -----------------------------------------------
// app/Models/ServiceArea.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ServiceArea extends Model {
    protected $fillable = ['name','district','is_active'];
    protected $casts = ['is_active'=>'boolean'];
}

// -----------------------------------------------
// app/Models/PromoCode.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PromoCode extends Model {
    protected $fillable = ['code','description','type','value','min_order','max_discount','usage_limit','usage_count','starts_at','expires_at','is_active'];
    protected $casts = ['starts_at'=>'datetime','expires_at'=>'datetime','is_active'=>'boolean'];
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
        $discount = $this->type === 'percent' ? $subtotal * ($this->value/100) : $this->value;
        if ($this->max_discount) $discount = min($discount, $this->max_discount);
        return $discount;
    }
}
