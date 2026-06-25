<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelurahan extends Model
{
    use HasFactory;

    protected $table = 'kelurahan';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_kelurahan'
    ];

    /**
     * Relasi ke tabel Destinasi
     * Satu kelurahan memiliki banyak destinasi
     */
    public function destination()
    {
        return $this->hasMany(Destination::class, 'id_kelurahan', 'id');
    }
}