<?php

namespace App\Orchid\Screens;

use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Button;
use Orchid\Support\Facades\Alert;
use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Orchid\Layouts\PembayaranEditLayout;

class ScreenPembayaranEdit extends Screen
{
    public $pembayaran;

    public function query(Pembayaran $pembayaran): iterable
    {
        $this->pembayaran = $pembayaran;
        return [
            'pembayaran' => $pembayaran,
        ];
    }

    public function name(): ?string
    {
        return $this->pembayaran->exists ? 'Edit Pembayaran' : 'Tambah Pembayaran';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Simpan')
                ->icon('check')
                ->method('save'),

            Button::make('Hapus')
                ->icon('trash')
                ->method('remove')
                ->canSee($this->pembayaran->exists),
        ];
    }

    public function layout(): iterable
    {
        return [
            PembayaranEditLayout::class,
        ];
    }

    public function save(Request $request, Pembayaran $pembayaran)
    {
        $pembayaran->fill($request->get('pembayaran'))->save();

        Alert::info('Data pembayaran berhasil disimpan.');
        return redirect()->route('platform.pembayaran');
    }

    public function remove(Pembayaran $pembayaran)
    {
        $pembayaran->delete();

        Alert::info('Data pembayaran berhasil dihapus.');
        return redirect()->route('platform.pembayaran');
    }
}
