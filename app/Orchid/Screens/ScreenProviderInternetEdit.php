<?php

namespace App\Orchid\Screens;

use App\Models\ProviderInternet;
use App\Orchid\Layouts\ProviderInternetEditLayout;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Alert;
use Illuminate\Http\Request;

class ScreenProviderInternetEdit extends Screen
{
    public $provider;

    public function query(ProviderInternet $provider): iterable
    {
        $this->provider = $provider;

        return [
            'provider' => $provider,
        ];
    }

    public function name(): ?string
    {
        return $this->provider->exists
            ? 'Edit Provider Internet'
            : 'Tambah Provider Internet';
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
                ->canSee($this->provider->exists),
        ];
    }

    public function layout(): iterable
    {
        return [
            ProviderInternetEditLayout::class,
        ];
    }

    public function save(Request $request, ProviderInternet $provider)
    {
        // 🔹 Jika ID layanan kosong, buat otomatis (karena tidak auto increment)
        if (!$provider->exists) {
            $lastId = ProviderInternet::max('id_layanan') ?? 1000;
            $request->merge([
                'provider.id_layanan' => $lastId + 1,
            ]);
        }

        $provider->fill($request->get('provider'))->save();

        Alert::info('Data provider berhasil disimpan.');
        return redirect()->route('platform.providerinternet');
    }

    public function remove(ProviderInternet $provider)
    {
        $provider->delete();

        Alert::info('Data provider berhasil dihapus.');
        return redirect()->route('platform.providerinternet');
    }
}
