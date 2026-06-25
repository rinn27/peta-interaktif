<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $table = 'destination';
    
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category',
        'latitude',
        'longitude',
        'id_kelurahan',
        'image',
        'fasilitas',
        'opening_hours',
        'close_hours',
        'price',
    ];


    protected $casts = [
        'fasilitas' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
        'price' => 'integer',
    ];


    public function user()
    {
        return $this->hasOne(User::class, 'destination_id', 'id');
    }

    public function kelurahan()
    {
        return $this->belongsTo(Kelurahan::class, 'id_kelurahan', 'id');
    }

    public function galeri()
    {
        return $this->hasMany(Galeri::class, 'destination_id', 'id');
    }
}