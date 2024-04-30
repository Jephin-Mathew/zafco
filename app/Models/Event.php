<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    
    protected $table = "events";
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'title_ar',
        'slug',
        'thumbnail_image',
        'thumbnail_image_ar',
        'short_description',
        'short_description_ar',
        'banner',
        'banner_ar',
        'banner_title',
        'banner_title_ar',
        'description',
        'description_ar',
        'youtubeurl',
        'priority',
        'status',
        'loc',
        'locar',
        'featured',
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

