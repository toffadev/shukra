<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'slug', 'content', 'short', 'image', 'author'];

    public function photos(){
        return $this->hasMany(Photo::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($type) {
            $type->slug = static::generateUniqueSlug($type->title);
        });

        static::updating(function ($type) {
            if ($type->isDirty('title')) {
                $type->slug = static::generateUniqueSlug($type->title);
            }
        });
    }

    protected static function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        $count = static::whereRaw("slug RLIKE '^{$slug}(-[0-9]+)?$'")->count();

        return $count ? "{$slug}-{$count}" : $slug;
    }

    // Accesseur pour formater la date
    public function getFormattedDateAttribute()
    {
        return Carbon::parse($this->created_at)->translatedFormat('F Y');
    }

    public function getDayAttribute()
    {
        return Carbon::parse($this->created_at)->translatedFormat('d');
    }

    public function getMonthAttribute()
    {
        return Carbon::parse($this->created_at)->translatedFormat('M');
    }

}
