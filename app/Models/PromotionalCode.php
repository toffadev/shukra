<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromotionalCode extends Model
{
    use HasFactory;
    protected $fillable = ['code', 'discount_amount', 'discount_percentage', 'expires_at', 'conditions',];

    protected $dates = ['expires_at'];

}
