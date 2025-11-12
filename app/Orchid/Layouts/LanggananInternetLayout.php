<?php

namespace App\Orchid\Layouts;

use App\Models\LanggananInternet;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class LanggananInternetLayout extends Table
{
    protected $target = 'langganans';

    protected function columns(): iterable
    {
        return [
            TD::make('id_pelanggan', 'ID Pelanggan'),
            TD::make('id_paket', 'ID Paket'),
            TD::make('tgl_mulai', 'Tanggal Mulai'),
            TD::make('tgl_berakhir', 'Tanggal Berakhir'),
            TD::make('status', 'Status'),


TD::make('Aksi')
    ->render(fn($langganan) =>
        Link::make('Edit')
            ->icon('pencil')
            ->route('platform.langgananinternet.edit', $langganan->id)
    ),
        ];
    }
}
