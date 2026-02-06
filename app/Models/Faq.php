<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;
    protected $fillable = [
        'question',
        'answer',
        'is_active',
    ];

    /**
     * Récupère uniquement les FAQs actives.
     */
    public static function active()
    {
        return self::where('is_active', true)->get();
    }
}
