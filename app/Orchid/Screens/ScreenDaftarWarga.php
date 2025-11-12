<?php

namespace App\Orchid\Screens;

use App\Models\DaftarWarga;
use App\Orchid\Layouts\DaftarWargaLayout;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;

class ScreenDaftarWarga extends Screen
{
    /**
     * Ambil data dari database
     */
    public function query(): iterable
    {
        return [
            'wargas' => DaftarWarga::latest()->get(),
        ];
    }

    /**
     * Nama tampilan di header halaman
     */
    public function name(): ?string
    {
        return 'Daftar Warga';
    }

    /**
     * Tombol di atas tabel (misal tombol Tambah Warga)
     */
public function commandBar(): iterable
{
    return [
        Link::make('Tambah Warga')
            ->icon('plus')
            ->route('platform.daftarwarga.create'), // pakai route baru
    ];
}
    /**
     * Layout yang digunakan (tabel data warga)
     */
    public function layout(): iterable
    {
        return [
            DaftarWargaLayout::class,
        ];
    }
}
