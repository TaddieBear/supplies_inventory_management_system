<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RequestItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_id',
        'supply_id',
        'quantity',
        'approved_quantity', // ✅ existing column
        'custom_item_name', // ✅ newly added
        'custom_item_description', // ✅ newly added
    ];

    // Relationships
    public function request()
    {
        return $this->belongsTo(Request::class);
    }

    public function supply()
    {
        return $this->belongsTo(Supply::class);
    }
}
