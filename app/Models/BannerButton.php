<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BannerButton extends Model
{
    use HasFactory;
    
    protected $table = "banner_button";
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'banner_id',
        'title',
        'title_ar',
        'title_rs',
        'title_2',
        'title_ar2',
        'title_rs2',
        'link',
        'link_ar',
        'link_rs',
        'link_2',
        'link_ar2',
        'link_rs2',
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

