<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DasarHukum extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $fillable = [
        'npsn',
        'tahun_anggaran',
        'dasar_hukum',
    ];

    protected $casts = [
        'dasar_hukum' => 'array',
        'tahun_anggaran' => 'integer',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'npsn');
    }
}
