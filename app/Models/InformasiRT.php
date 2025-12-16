<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformasiRT extends Model
{
    protected $table = 'informasi_rt';

    protected $fillable = [
        'judul',
        'isi'
    ];
}
