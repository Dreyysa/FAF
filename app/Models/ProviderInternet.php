<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;

class ProviderInternet extends Model
{
    use HasFactory, AsSource;

    protected $table = 'provider_internet';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_layanan',
        'nama_layanan',
        'deskripsi',
        'harga_layanan',
        'kategori',
        'status',
    ];

    // ✅ Relasi ke langganan (satu provider punya banyak langganan)
    public function langganans()
    {
        return $this->hasMany(LanggananInternet::class, 'id_paket', 'id_layanan');
    }

    protected static function booted()
    {
        static::creating(function ($provider) {
            if (empty($provider->id_layanan)) {
                $maxId = self::max('id_layanan');
                $provider->id_layanan = $maxId ? $maxId + 1 : 1001;
            }
        });
    }
}
