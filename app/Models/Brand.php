<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;
    
    protected $table = "brands";
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'title_ar',
        'title_rs',
        'short_description',
        'short_description_ar',
        'short_description_rs',
        'description',
        'description_ar',
        'description_rs',
        'image',
        'image_ar',
        'image_rs',
        'banner',
        'banner_ar',
        'banner_rs',
        'banner_two',
        'banner_two_ar',
        'banner_two_rs',
        'highlight_one_title',
        'highlight_one_title_ar',   
        'highlight_one_title_rs',   
        
        'highlight_one',
        'highlight_one_ar',
        'highlight_one_rs',
        
        'highlight_two_title',
        'highlight_two_title_ar',
        'highlight_two_title_rs',

        'highlight_two',
        'highlight_two_ar',
        'highlight_two_rs',

        'highlight_three_title',
        'highlight_three_title_ar',
        'highlight_three_title_rs',
        
        'highlight_three',
        'highlight_three_ar',
        'highlight_three_rs',
        
        'highlight_four_title',
        'highlight_four_title_ar',
        'highlight_four_title_rs',
        
        'highlight_four',
        'highlight_four_ar',
        'highlight_four_rs',
        
        'site_url',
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

