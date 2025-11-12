<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;

class LanggananInternet extends Model
{
    use HasFactory, AsSource;

    protected $table = 'langganan_internet';

    // Gunakan primary key bawaan Laravel (id)
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_pelanggan',
        'id_paket',
        'tgl_mulai',
        'tgl_berakhir',
        'status',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(DaftarWarga::class, 'id_pelanggan', 'id_warga');
    }

    // Otomatis generate id_langganan (bukan primary)
    protected static function booted()
    {
        static::creating(function ($pelanggan) {
            if (empty($pelanggan->id_pelanggan)) {
                $maxId = self::max('id_pelanggan');
                $pelanggan->id_pelanggan = $maxId ? $maxId + 1 : 1001;
            }
        });
    }
}
