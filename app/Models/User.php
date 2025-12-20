<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'fname',
        'lname',
        'username',
        'email',
        'password',
        'user_type',
        'status',
        'password_changed_at', // ✅ Add this line
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password_changed_at' => 'datetime', // ✅ Automatically cast to Carbon instance
    ];

    // ✅ Relationships
    public function requests()
    {
        return $this->hasMany(Request::class, 'teacher_id');
    }

    public function approvedRequests()
    {
        return $this->hasMany(Request::class, 'approved_by');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
    // app/Models/User.php

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
