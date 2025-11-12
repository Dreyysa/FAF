<?php

namespace App\Orchid\Layouts;

use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;

class ProviderInternetEditLayout extends Rows
{
    protected $target = 'provider';

    protected function fields(): iterable
    {
        return [
            // 🆔 ID Layanan (otomatis, readonly)
            Input::make('provider.id_layanan')
                ->title('ID Layanan')
                ->readonly()
                ->help('ID layanan akan dibuat otomatis oleh sistem.'),

            // 🧩 Nama Layanan
            Input::make('provider.nama_layanan')
                ->title('Nama Layanan')
                ->placeholder('Contoh: Paket Internet 100 Mbps')
                ->required()
                ->help('Masukkan nama layanan yang mudah dikenali.'),

            // 📝 Deskripsi
            TextArea::make('provider.deskripsi')
                ->title('Deskripsi')
                ->rows(4)
                ->placeholder('Tuliskan deskripsi singkat layanan...')
                ->help('Deskripsikan fitur utama atau keunggulan layanan.'),

            // 💰 Harga Layanan
            Input::make('provider.harga_layanan')
                ->title('Harga Layanan (Rp)')
                ->type('number')
                ->min(0)
                ->required()
                ->help('Masukkan harga dalam rupiah tanpa titik atau koma.'),

            // 🏷️ Kategori
            Input::make('provider.kategori')
                ->title('Kategori')
                ->placeholder('Contoh: Rumah, Kantor, Gaming')
                ->required()
                ->help('Kategori target pelanggan untuk layanan ini.'),

            // 🔘 Status Layanan
            Select::make('provider.status')
                ->title('Status')
                ->options([
                    'active' => 'Aktif',
                    'inactive' => 'Nonaktif',
                ])
                ->empty('Pilih Status')
                ->required()
                ->help('Tentukan apakah layanan sedang aktif atau nonaktif.'),
        ];
    }
}
