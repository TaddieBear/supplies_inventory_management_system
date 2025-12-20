<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'carts';

    protected $fillable = [
        'user_id',
        'supply_id',
        'custom_item_name',
        'custom_item_description',
        'quantity',
    ];

    /**
     * Relationships
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function supply()
    {
        return $this->belongsTo(Supply::class);
    }

    /**
     * Scope: current user's cart items
     */
    public function scopeForUser($query, $userId = null)
    {
        return $query->where('user_id', $userId ?? Auth::id());
    }

    /**
     * Get cart item count (for badge)
     */
    public static function getCartCount($userId = null)
    {
        return self::forUser($userId)->count();
    }

    /**
     * Add supply item to cart
     */
    public static function addSupply($userId, $supplyId, $quantity)
    {
        $existing = self::where('user_id', $userId)
            ->where('supply_id', $supplyId)
            ->first();

        if ($existing) {
            $existing->increment('quantity', $quantity);
            return $existing;
        }

        return self::create([
            'user_id'   => $userId,
            'supply_id' => $supplyId,
            'quantity'  => $quantity,
        ]);
    }

    /**
     * Add custom item to cart
     */
    public static function addCustomItem($userId, $name, $description, $quantity)
    {
        return self::create([
            'user_id' => $userId,
            'custom_item_name' => $name,
            'custom_item_description' => $description,
            'quantity' => $quantity,
        ]);
    }

    /**
     * Check if cart item is a custom item
     */
    public function isCustomItem()
    {
        return is_null($this->supply_id);
    }
}
