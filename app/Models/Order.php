<?php
// app/Models/Order.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number','customer_id','staff_id','service_id','status',
        'weight_kg','quantity','subtotal','discount','delivery_fee','total_price',
        'pickup_address','pickup_area','pickup_time','delivery_time','estimated_done_at','done_at',
        'notes','staff_notes','is_pickup','is_delivery','payment_method','payment_status',
        'is_walkin','walkin_name','walkin_phone',    
        'rack_id','rack_code',                          
        'payment_method','payment_status',
        'paid_at','payment_proof','rating','review','reviewed_at',
    ];
    protected $casts = [
        'pickup_time'=>'datetime','delivery_time'=>'datetime',
        'estimated_done_at'=>'datetime','done_at'=>'datetime','paid_at'=>'datetime',
        'reviewed_at'=>'datetime','is_pickup'=>'boolean','is_delivery'=>'boolean',
    ];

    public function customer(): BelongsTo { return $this->belongsTo(User::class,'customer_id'); }
    public function staff(): BelongsTo { return $this->belongsTo(User::class,'staff_id'); }
    public function service(): BelongsTo { return $this->belongsTo(Service::class); }
    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
    public function statusLogs(): HasMany { return $this->hasMany(OrderStatusLog::class); }

    public static function generateOrderNumber(): string
    {
        return 'MLT-'.date('Ymd').'-'.str_pad(self::whereDate('created_at', today())->count()+1, 3, '0', STR_PAD_LEFT);
    }

    public function getStatusBadgeAttribute(): array
    {
        return match($this->status) {
            'pending'        => ['label' => 'Menunggu',        'class' => 'badge-warning'],
            'confirmed'      => ['label' => 'Dikonfirmasi',    'class' => 'badge-info'],
            'picked_up'      => ['label' => 'Dijemput',        'class' => 'badge-info'],
            'processing'     => ['label' => 'Diproses',        'class' => 'badge-primary'],
            'washing'        => ['label' => 'Dicuci',          'class' => 'badge-primary'],
            'drying'         => ['label' => 'Dikeringkan',     'class' => 'badge-primary'],
            'ironing'        => ['label' => 'Disetrika',       'class' => 'badge-primary'],
            'ready'          => ['label' => 'Siap Diantar',    'class' => 'badge-success'],
            'ready_pickup'   => ['label' => 'Siap Diambil',    'class' => 'badge-success'],
            'delivering'     => ['label' => 'Sedang Diantar',  'class' => 'badge-info'],
            'delivered'      => ['label' => 'Selesai',         'class' => 'badge-success'],
            'picked_by_cust' => ['label' => 'Diambil Customer','class' => 'badge-success'],
            'cancelled'      => ['label' => 'Dibatalkan',      'class' => 'badge-danger'],
            default          => ['label' => ucfirst($this->status), 'class' => 'badge-secondary'],
        };
    }

    public function getStatusProgressAttribute(): int
    {
        $steps = [
            'pending'        => 0,
            'confirmed'      => 10,
            'picked_up'      => 20,
            'processing'     => 35,
            'washing'        => 50,
            'drying'         => 65,
            'ironing'        => 80,
            'ready'          => 90,
            'ready_pickup'   => 90,
            'delivering'     => 95,
            'delivered'      => 100,
            'picked_by_cust' => 100,
            'cancelled'      => 0,
        ];
        return $steps[$this->status] ?? 0;
    }
}
