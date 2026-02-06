<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug', 'numero', 'autre', 'description', 'short', 'price'];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Relation many-to-many avec Donation
    public function donations()
    {
        return $this->belongsToMany(Donation::class, 'donation_categoy');
    }

    public function updatedPerPage()
    {
        $this->resetPage(); // Remet à zéro la pagination quand la valeur de perPage change
    }


    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function photos(){
        return $this->hasMany(Photo::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($type) {
            $type->slug = static::generateUniqueSlug($type->name);
        });

        static::updating(function ($type) {
            if ($type->isDirty('name')) {
                $type->slug = static::generateUniqueSlug($type->name);
            }
        });
    }

    protected static function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $count = static::whereRaw("slug RLIKE '^{$slug}(-[0-9]+)?$'")->count();

        return $count ? "{$slug}-{$count}" : $slug;
    }
}
