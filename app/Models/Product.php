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
        'title_rs',
        'slug',
        'home_background_image',
        'home_background_image_ar',
        'home_background_image_rs',
        'description',
        'description_ar',
        'description_rs',
        'image',
        'image_ar',
        'image_rs',
        'short_description',
        'short_description_ar',
        'short_description_rs',
        'banner',
        'banner_ar',
        'banner_rs',
        'banner_title',
        'banner_title_ar',
        'banner_title_rs',
        'our_brand_description',
        'our_brand_description_ar',
        'our_brand_description_rs',
        'background_image',
        'background_image_ar',
        'background_image_rs',
        'partner_brand_description',
        'partner_brand_description_ar',
        'partner_brand_description_rs',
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

