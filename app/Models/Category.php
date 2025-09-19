<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model

   
{
    

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}


// app/Models/Item.php
class Item extends Model
{
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}

