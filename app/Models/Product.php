<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
      use HasFactory;

        protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'image'
    ];

    public function category(){
        return $this->belongsTo(Category::class);   
}

public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}

public function wishlists(){
    return $this->hasMany(Wishlist::class);
}

public function reviews(){
    return $this->hasMany(Review::class);
}
public function demandForecasts(): HasMany
{
    return $this->hasMany(DemandForecast::class);
}
}