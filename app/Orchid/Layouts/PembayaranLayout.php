<?php

namespace App\Orchid\Layouts;

use App\Models\Pembayaran;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class PembayaranLayout extends Table
{
    protected $target = 'pembayarans';

    protected function columns(): iterable
    {
        return [
            TD::make('id_pembayaran', 'ID Pembayaran')->sort(),
            TD::make('id_langganan', 'ID Langganan'),
            TD::make('tgl_bayar', 'Tanggal Pembayaran'),
            TD::make('jumlah_bayar', 'Jumlah Bayar'),
            TD::make('metode_bayar', 'Metode Pembayaran'),
            TD::make('status', 'Status'),

            TD::make('Aksi')
                ->align(TD::ALIGN_CENTER)
                ->render(fn (Pembayaran $pembayaran) =>
                    Link::make('Edit')
                        ->icon('pencil')
                        ->route('platform.pembayaran.edit', ['pembayaran' => $pembayaran->id_pembayaran])
                ),
        ];
    }
}
