<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = [
        'warehouse_name',
        'warehouse_location',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class,'warehouses_categories');
    }
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_warehouse');
    }
    public function zones() {
        return $this->hasMany(Zone::class);
    }








}
