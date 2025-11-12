<?php

namespace App\Orchid\Screens;

use App\Models\DaftarWarga;
use App\Orchid\Layouts\DaftarWargaEditLayout;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Illuminate\Support\Facades\Hash;
use Orchid\Support\Facades\Toast;

class ScreenDaftarWargaEdit extends Screen
{
    public $warga;

    public function query(DaftarWarga $warga): iterable
    {
        return [
            'warga' => $warga,
        ];
    }

    public function name(): ?string
    {
        return $this->warga->exists
            ? 'Edit Data Warga'
            : 'Tambah Warga Baru';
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
                ->canSee($this->warga->exists),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::block(DaftarWargaEditLayout::class)
                ->title('Formulir Warga')
                ->description('Isi data dengan lengkap sebelum menyimpan.'),
        ];
    }

    public function save(DaftarWarga $warga, Request $request)
    {
        $data = $request->get('warga');

        // Jika password diisi, hash dulu
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']); // Jangan ubah password jika kosong
        }

        // Simpan ke database
        $warga->fill($data)->save();

        Toast::info('Data warga berhasil disimpan.');

        return redirect()->route('platform.daftarwarga');
    }

    public function remove(DaftarWarga $warga)
    {
        $warga->delete();

        Toast::info('Data warga telah dihapus.');

        return redirect()->route('platform.daftarwarga');
    }
}
