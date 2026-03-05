<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSubProduct extends Model
{
    use HasFactory;

    protected $table = 'product_sub_products';

    protected $fillable = [
        'product_id',
        'title_1',
        'title_2'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}