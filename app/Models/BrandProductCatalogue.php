<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrandProductCatalogue extends Model
{
    use HasFactory;
    
    protected $table = "brand_product_catalogue";
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'brand_id',
        'product_id',
        'sub_product_id',
        'filename',
        'status',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];
    
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function product()
{
    return $this->belongsTo(Product::class, 'product_id');
}

public function subProduct()
{
    return $this->belongsTo(ProductSubProduct::class, 'sub_product_id');
}
}

