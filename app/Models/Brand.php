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
        'short_description',
        'short_description_ar',
        'description',
        'description_ar',
        'image',
        'image_ar',
        'banner',
        'banner_ar',
        'banner_two',
        'banner_two_ar',
        'highlight_one_title',
        'highlight_one_title_ar',   
        
        'highlight_one',
        'highlight_one_ar',
        
        'highlight_two_title',
        'highlight_two_title_ar',

        'highlight_two',
        'highlight_two_ar',

        'highlight_three_title',
        'highlight_three_title_ar',
        
        'highlight_three',
        'highlight_three_ar',
        
        'highlight_four_title',
        'highlight_four_title_ar',
        
        'highlight_four',
        'highlight_four_ar',
        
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

