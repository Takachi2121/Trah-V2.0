<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListRumah extends Model
{
    /** @use HasFactory<\Database\Factories\ListRumahFactory> */
    use HasFactory;

    protected $fillable = [
        'nama_rumah',
        'kategori_id',
        'detail_rumah',
        'harga_rumah',
        'link_maps',
        'jml_kamar',
        'jml_km',
        'luas',
        'park_area',
        'harga',
        'img'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
