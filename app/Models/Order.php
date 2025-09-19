<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Item;

class Order extends Model
{
    use HasFactory;


   protected $fillable = [
    'user_id',
    'orderno',
    'phone',
    'shipping_address',
    'payment_type',
    'total',
    'items', // ဒီလို ထည့်ပေးရမယ်
];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

   public function items(): BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'item_order')
                ->withPivot('quantity');
    }
}

