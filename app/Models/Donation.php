<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'type','amount', 'category_id', 'anonymous', 'message', 'status', 'reference'];

    protected $casts = ['anonymous' => 'boolean', 'amount' => 'decimal:2',];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'donation_category');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'donation_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class); // Relation vers le don associé, s'il y en a un
    }

}
