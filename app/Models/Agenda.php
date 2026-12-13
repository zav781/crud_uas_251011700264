<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $table = 'agendas';
    protected $primaryKey = 'id_agenda';

    protected $fillable = [
        'gambar',
        'nama_kegiatan',
        'tanggal_kegiatan',
        'lokasi',
        'penyelenggara',
    ];
}
