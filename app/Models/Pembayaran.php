<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;

class Pembayaran extends Model
{
    use HasFactory, AsSource;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'id_pembayaran',
        'id_langganan',
        'tgl_bayar',
        'jumlah_bayar',
        'metode_bayar',
        'status',
    ];

    // ✅ Relasi ke LanggananInternet
    public function langganan()
    {
        return $this->belongsTo(LanggananInternet::class, 'id_langganan', 'id_langganan');
    }

    // ✅ Relasi tidak langsung ke DaftarWarga melalui langganan
    public function warga()
    {
        return $this->hasOneThrough(
            DaftarWarga::class,
            LanggananInternet::class,
            'id_langganan',   // Foreign key di tabel langganan_internet
            'id_warga',       // Foreign key di tabel daftar_warga
            'id_langganan',   // Local key di tabel pembayaran
            'id_pelanggan'    // Local key di tabel langganan_internet
        );
    }

    protected static function booted()
    {
        static::creating(function ($pembayaran) {
            if (empty($pembayaran->id_pembayaran)) {
                $maxId = self::max('id_pembayaran');
                $pembayaran->id_pembayaran = $maxId ? $maxId + 1 : 1001;
            }
        });
    }
}
