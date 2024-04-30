<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model
{
    use HasFactory;
    
    protected $table = "contact_us";
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'brand_id',
        'product_id',
        'country',
        'city',
        'request_type',
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'confirm_email',
        'telephone_code',
        'phone_number',
        'subject',
        'message',
        'status',
        'created_at',
        'updated_at',
        'tyre_type',
    ];
    
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /* public function products()
    {
        return $this->hasMany(Product::class);
    
    } */
}

