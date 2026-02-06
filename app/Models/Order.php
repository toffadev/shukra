<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Order extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'total_amount', 'status', 'type', 'delivery_name', 'delivery_address1',
        'delivery_address2', 'delivery_city','delivery_state', 'delivery_postal_code', 'delivery_country',
        'phone_number', 'reference','donation_id', 'message'];

    protected $casts = [
        'status' => 'string',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getFormattedDateAttribute()
    {
        return Carbon::parse($this->created_at)->format('F Y');
    }

    public function getDayAttribute()
    {
        return Carbon::parse($this->created_at)->format('d');
    }

    public function getMonthAttribute()
    {
        return Carbon::parse($this->created_at)->format('F');
    }

}
