<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jenis_surat',
        'keperluan',
        'status',
        'nomor_surat',
        'file_pdf',
        'lampiran',
        'catatan_rt'
    ];

    /**
     * Decode keperluan JSON to array if valid JSON, otherwise return fallback array.
     */
    public function getKeperluanDetailAttribute()
    {
        $decoded = json_decode($this->keperluan, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }
        return ['Keperluan' => $this->keperluan];
    }

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
