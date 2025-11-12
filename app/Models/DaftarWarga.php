<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;

class DaftarWarga extends Model
{
    use HasFactory, AsSource;

    protected $table = 'daftar_warga';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_warga',
        'username',
        'email',
        'telephone',
        'status',
        'password',
        'layanan_id',
    ];

    // ✅ Relasi ke langganan (satu warga bisa punya banyak langganan)
    public function langganans()
    {
        return $this->hasMany(LanggananInternet::class, 'id_pelanggan', 'id_warga');
    }

    protected static function booted()
    {
        static::creating(function ($warga) {
            if (empty($warga->id_warga)) {
                $maxId = self::max('id_warga');
                $warga->id_warga = $maxId ? $maxId + 1 : 1001;
            }
        });
    }
}
