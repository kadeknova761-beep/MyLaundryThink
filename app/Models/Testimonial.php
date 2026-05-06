<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Testimonial extends Model {
    protected $fillable = ['user_id','order_id','rating','comment','is_featured','is_approved'];
    protected $casts    = ['is_featured'=>'boolean','is_approved'=>'boolean'];
    public function user()  { return $this->belongsTo(User::class); }
    public function order() { return $this->belongsTo(Order::class); }
}
