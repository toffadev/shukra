<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'order_id', 'donation_id', 'method_type', 'details', 'amount', 'status', 'numero', 'autre',
    ];

    protected $casts = ['amount' => 'decimal:2', 'status' => 'string', 'method_type' => 'string', 'details' => 'string', 'numero' => 'integer', 'autre' => 'string',
    ];

    // Define relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }
}
