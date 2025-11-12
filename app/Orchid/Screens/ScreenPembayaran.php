<?php

namespace App\Orchid\Screens;

use Orchid\Screen\Screen;
use App\Models\Pembayaran;
use App\Orchid\Layouts\PembayaranLayout;
use Orchid\Screen\Actions\Link;

class ScreenPembayaran extends Screen
{
    public function query(): iterable
    {
        return [
            'pembayarans' => Pembayaran::paginate(),
        ];
    }

    public function name(): ?string
    {
        return 'Daftar Pembayaran';
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Tambah Pembayaran')
                ->icon('plus')
                ->route('platform.pembayaran.create'),
        ];
    }

    public function layout(): iterable
    {
        return [
            PembayaranLayout::class,
        ];
    }
}
