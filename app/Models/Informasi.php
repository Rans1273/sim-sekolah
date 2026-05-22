<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Informasi extends Model
{
    use HasFactory;

    protected $table = 'informasis';

    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'gambar',
        'tanggal_publish',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}