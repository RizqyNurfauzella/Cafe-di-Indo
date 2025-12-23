<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cafe extends Model
{
    use HasFactory;

    protected $fillable = [
        'osm_id',
        'name',
        'latitude',
        'longitude',
        'address',
        'city',
        'kategori',
        'rating',
        'harga',
        'slug',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function getNamaAttribute()
    {
        return $this->name;
    }

    public function getAlamatAttribute()
    {
        return $this->address;
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}