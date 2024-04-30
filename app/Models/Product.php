<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    protected $table = "product";
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'title_ar',
        'slug',
        'home_background_image',
        'home_background_image_ar',
        'description',
        'description_ar',
        'image',
        'image_ar',
        'short_description',
        'short_description_ar',
        'banner',
        'banner_ar',
        'banner_title',
        'banner_title_ar',
        'our_brand_description',
        'our_brand_description_ar',
        'background_image',
        'background_image_ar',
        'partner_brand_description',
        'partner_brand_description_ar',
        'priority',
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
}

