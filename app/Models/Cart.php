<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Cart extends Model
{


    protected $fillable = ['user_id',];

     public function user(): BelongsTo{

        return $this->belongsTo(User::class);
    }

    public function cartItems() : HasMany{
        return $this->hasMany(CartItem::class);
    }

     public function getTotalPrice()
    {
        $total = 0;

        foreach ($this->cartItems as $item) {
            $total += $item->quantity * $item->product->price;
        }

        return $total;
    }
}


