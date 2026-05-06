<?php
// app/Models/User.php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name','email','phone','address','password','role','avatar','is_active',
    ];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['email_verified_at'=>'datetime','is_active'=>'boolean'];

    public function isOwner(): bool { return $this->role === 'owner'; }
    public function isStaff(): bool { return $this->role === 'staff'; }
    public function isCustomer(): bool { return $this->role === 'customer'; }
    public function isAdmin(): bool { return in_array($this->role, ['owner','staff']); }

    public function orders(): HasMany { return $this->hasMany(Order::class, 'customer_id'); }
    public function assignedOrders(): HasMany { return $this->hasMany(Order::class, 'staff_id'); }
    public function testimonials(): HasMany { return $this->hasMany(Testimonial::class); }
    public function notifications(): HasMany { return $this->hasMany(Notification::class); }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/'.$this->avatar)
            : 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=2563EB&color=fff&size=128';
    }
    public function getUnreadNotificationsCountAttribute(): int
    {
        return $this->notifications()->where('is_read', false)->count();
    }
}
