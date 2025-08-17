<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;
    protected $fillable = ['nama_guru', 'nip', 'alamat', 'jenis_kelamin', 'email', 'mapel_id'];

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }
}

