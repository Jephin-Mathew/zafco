<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Textblock extends Model
{
    use HasFactory;
    
    protected $table = "text_block";
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'section',
        'title',
        'title_ar',
        'title_rs',
        'image',
        'image_ar',
        'image_rs',
        'description',
        'description_ar',
        'description_rs',
        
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

