<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name', 'unit', 'price', 'cost',
        'batch_no', 'serial_no', 'expiry_date', 'barcode', 'img_url', 'category_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function warehouses()
    {
        return $this->belongsToMany(Warehouse::class, 'product_warehouse');
    }
    public function shelves()
{
    return $this->belongsToMany(Shelf::class, 'product_shelf')->withPivot('quantity')->withTimestamps();
}
}
