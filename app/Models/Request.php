<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Request extends Model
{
    use HasFactory;

    // Release Status Constants
    const NOT_RELEASED = 'not_released';
    const PARTIALLY_RELEASED = 'partially_released';
    const RELEASED = 'released';

    // Request Status Constants
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_DENIED = 'denied';

    protected $fillable = [
        'teacher_id',
        'status',
        'is_priority',
        'priority_date',
        'priority_reason',
        'requested_at',
        'approved_by',
        'approved_at',
        'remarks',
        'release_status',
        'release_qr_code',
        'released_at',
        'released_by',
        'is_released',
        'qr_token',           // ✅ ADDED
        'qr_code_svg',        // ✅ ADDED
        'qr_generated_at',    // ✅ ADDED
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'approved_at'  => 'datetime',
        'priority_date' => 'datetime',
        'released_at' => 'datetime',
        'qr_generated_at' => 'datetime', // ✅ ADDED
        'is_priority'  => 'boolean',
        'is_released'  => 'boolean',
    ];

    // Relationships
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function releaser()
    {
        return $this->belongsTo(User::class, 'released_by');
    }

    public function items()
    {
        return $this->hasMany(RequestItem::class);
    }
    
    public function requestItems()
    {
        return $this->hasMany(RequestItem::class);
    }

    // ✅ NEW: Generate QR Code for Request
    public function generateQRCode()
    {
        if (!$this->qr_token) {
            $this->qr_token = \Illuminate\Support\Str::random(64);
        }

        // Generate QR code as SVG
        $this->qr_code_svg = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(280)
            ->margin(1)
            ->generate($this->qr_token);

        $this->qr_generated_at = now();
        $this->save();

        return $this;
    }

    // ✅ NEW: Check if QR code is expired (30 days validity)
    public function isQRCodeExpired()
    {
        if (!$this->qr_generated_at) {
            return true;
        }

        return $this->qr_generated_at->diffInDays(now()) > 30;
    }

    // Helper Methods for Release Status
    public function isFullyReleased()
    {
        return $this->release_status === self::RELEASED;
    }

    public function isPartiallyReleased()
    {
        return $this->release_status === self::PARTIALLY_RELEASED;
    }

    public function isNotReleased()
    {
        return $this->release_status === self::NOT_RELEASED;
    }

    // Helper Methods for Request Status
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isDenied()
    {
        return $this->status === self::STATUS_DENIED;
    }

    // Get total items in cart for a teacher
    public static function getCartCount($teacherId)
    {
        return self::where('teacher_id', $teacherId)->count();
    }
}