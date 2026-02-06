<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    use HasFactory;
    protected $guarded = [];

    /*public function imageUrl(): string
    {
        if ($this->photo) {

            return Storage::disk('public')->url($this->photo);
        }
        return 'https://via.placeholder.com/150';
    }*/
}
