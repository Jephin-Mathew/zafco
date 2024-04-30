<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aboutus extends Model
{
    use HasFactory;
    
    protected $table = "about_us";
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'title_ar',
        'image',
        'image_ar',
        'short_description',
        'short_description_ar',
        'description',
        'description_ar',
        'description_one',
        'description_one_ar',
        'description_two',
        'description_two_ar',
        'image_two',
        'image_two_ar',
        'description_three',
        'description_three_ar',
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

