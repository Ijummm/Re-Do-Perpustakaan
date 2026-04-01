<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBukuRelasi extends Model
{
    protected $table = 'kategoribuku_relasi';
    protected $primaryKey = 'kategoriBukuID';
    public $timestamps = false;
    protected $fillable = [
        'bukuID', 
        'kategoriID'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriBuku::class, 'kategoriID', 'kategoriID');
    }
}