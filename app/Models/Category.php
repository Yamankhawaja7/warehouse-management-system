<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'category_name',
        'category_photo',
    ];

    public function warehouses(){
        return $this->belongsToMany(Warehouse::class,'warehouses_categories');

    }
    public function products()
    {
        return $this->hasMany(Product::class);
    }



}
