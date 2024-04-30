<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobOpening extends Model
{
    use HasFactory;
    
    protected $table = "job_opening";
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'title_ar',
        'slug',
        'sub_title',
        'sub_title_ar',
        'short_description',
        'short_description_ar',
        'description',
        'description_ar',
        'about_team',
        'about_team_ar',
        'requirement',
        'requirement_ar',
        'benefits',
        'benefits_ar',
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

