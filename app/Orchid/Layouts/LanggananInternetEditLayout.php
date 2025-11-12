<?php

namespace App\Orchid\Layouts;

use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\DateTimer;

class LanggananInternetEditLayout extends Rows
{
    protected function fields(): iterable
    {
        return [

            Input::make('langganan.id_pelanggan')
                ->title('ID Pelanggan')
                ->placeholder('akan diisi otomatis')
                ->readonly(),

            Input::make('langganan.id_paket')
                ->title('ID Paket')
                ->placeholder('Masukkan ID Paket Internet')
                ->required(),

            DateTimer::make('langganan.tgl_mulai')
                ->title('Tanggal Mulai')
                ->required(),

            DateTimer::make('langganan.tgl_berakhir')
                ->title('Tanggal Berakhir')
                ->required(),

            Select::make('langganan.status')
                ->title('Status Langganan')
                ->options([
                    'aktif' => 'Aktif',
                    'nonaktif' => 'Nonaktif',
                ])
                ->required(),
        ];
    }
}
