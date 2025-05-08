<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shelf extends Model
{
    protected $fillable = [
        'code',
        'zone_id',
    ];
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_shelf')->withPivot('quantity')->withTimestamps();
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }
    }
