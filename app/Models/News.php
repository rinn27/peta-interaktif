<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'foto',
        'judul',
        'deskripsi',
        'user_id',
    ];
    
    public function getRouteKeyName()
    {
        return 'id';
    }

    // Berita dimiliki oleh satu user (admin/pengelola)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
