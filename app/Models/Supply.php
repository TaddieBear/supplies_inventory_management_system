<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supply extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'category_id',
        'item_name',
        'description',
        'quantity',
        'unit',
        'item_type',
        'supply_img', // 👈 added
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function requestItems()
    {
        return $this->hasMany(RequestItem::class);
    }
}
