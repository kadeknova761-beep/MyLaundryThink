<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rack extends Model
{
    protected $fillable = [
        'code','label','location','status','capacity',
        'current_order_id','color','is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function currentOrder()
    {
        return $this->belongsTo(Order::class, 'current_order_id');
    }

    public function getStatusBadgeAttribute(): array
    {
        return match($this->status) {
            'available'   => ['label' => 'Tersedia',    'class' => 'badge-success'],
            'occupied'    => ['label' => 'Terisi',      'class' => 'badge-warning'],
            'maintenance' => ['label' => 'Maintenance', 'class' => 'badge-danger'],
            default       => ['label' => 'Unknown',     'class' => 'badge-secondary'],
        };
    }
}