<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'image', 'type'];

    public function imageUrl(): string
    {
        if ($this->image) {
            return Storage::disk('public')->url($this->image);
        }
        return 'https://via.placeholder.com/150';
    }
}
