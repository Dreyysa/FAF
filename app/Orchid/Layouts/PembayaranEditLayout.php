<?php

namespace App\Orchid\Layouts;

use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use App\Models\LanggananInternet;

class PembayaranEditLayout extends Rows
{
    protected function fields(): iterable
    {
        return [
            Input::make('pembayaran.id_pembayaran')
                ->title('ID Pembayaran')
                ->readonly()
                ->help('Otomatis dibuat oleh sistem.'),

            Input::make('pembayaran.id_langganan')
                ->title('ID Langganan')
                ->placeholder('Masukkan ID Pelanggan yang berlangganan')
                ->required()
                ->help('ID Pelanggan dari tabel Langganan Internet.'),

            Input::make('pembayaran.tgl_bayar')
                ->title('Tanggal Pembayaran')
                ->type('date')
                ->required(),

            Input::make('pembayaran.jumlah_bayar')
                ->title('Jumlah Bayar (Rp)')
                ->type('number')
                ->min(0)
                ->required()
                ->help('Masukkan jumlah pembayaran dalam rupiah.'),

            Input::make('pembayaran.metode_bayar')
                ->title('Metode Pembayaran')
                ->placeholder('Contoh: Transfer Bank / E-Wallet / Tunai')
                ->required(),

            Select::make('pembayaran.status')
                ->title('Status Pembayaran')
                ->options([
                    'pending' => 'Menunggu',
                    'success' => 'Berhasil',
                    'failed' => 'Gagal',
                ])
                ->required(),
        ];
    }
}
