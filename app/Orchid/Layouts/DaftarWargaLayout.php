<?php

namespace App\Orchid\Layouts;

use App\Models\DaftarWarga;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class DaftarWargaLayout extends Table
{
    /**
     * Target data dari query()
     */
    protected $target = 'wargas';

    /**
     * Kolom tabel
     */
    protected function columns(): iterable
    {
        return [
            // ✅ ID Warga (kolom utama)
            TD::make('id_warga', 'ID Warga')
                ->width('120px')
                ->sort()
                ->filter(),

            // ✅ Username + link edit
            TD::make('username', 'Username')
                ->render(fn (DaftarWarga $warga) =>
                    Link::make($warga->username)
                        ->icon('user')
                        ->route('platform.daftarwarga.edit', ['warga' => $warga->id_warga])
                )
                ->filter()
                ->sort(),

            // ✅ Email
            TD::make('email', 'Email')
                ->filter()
                ->sort(),

            // ✅ Telepon
            TD::make('telephone', 'Telepon')
                ->filter(),

            // ✅ Layanan (kolom baru)
            TD::make('layanan_id', 'Layanan')
                ->filter()
                ->sort()
                ->render(fn (DaftarWarga $warga) => $warga->layanan_id ?? 'Belum Dipilih'),

            // ✅ Status
            TD::make('status', 'Status')
                ->filter()
                ->render(fn (DaftarWarga $warga) => ucfirst($warga->status)),

            // ✅ Aksi edit
            TD::make('Aksi')
                ->align(TD::ALIGN_CENTER)
                ->width('100px')
                ->render(function (DaftarWarga $warga) {
                    return Link::make('Edit')
                        ->icon('pencil')
                        ->route('platform.daftarwarga.edit', ['warga' => $warga->id_warga]);
                }),
        ];
    }
}
