<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Request extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'status',
        'is_priority',       // ✅ added
        'priority_date',     // ✅ added
        'priority_reason',   // ✅ added
        'requested_at',
        'approved_by',
        'approved_at',
        'remarks',           // ✅ added
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'approved_at'  => 'datetime',
        'priority_date' => 'datetime',
        'is_priority'  => 'boolean',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items()
    {
        return $this->hasMany(RequestItem::class);
    }
    public function requestItems()
    {
        return $this->hasMany(RequestItem::class);
    }
}
