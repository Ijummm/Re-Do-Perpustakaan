<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku'; 
    protected $primaryKey = 'bukuID';
    
    protected $fillable = [
        'judul', 
        'penulis', 
        'penerbit', 
        'tahunTerbit'
    ];

    public function kategoriRelasi()
    {
        return $this->hasMany(KategoriBukuRelasi::class, 'bukuID', 'bukuID');
    }
}