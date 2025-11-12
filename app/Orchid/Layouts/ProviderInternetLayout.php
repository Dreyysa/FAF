<?php

namespace App\Orchid\Layouts;

use App\Models\ProviderInternet;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;
use Illuminate\Support\Str;

class ProviderInternetLayout extends Table
{
    protected $target = 'providers';

    protected function columns(): iterable
    {
        return [
            TD::make('id', 'ID')
                ->sort(),

            TD::make('nama_layanan', 'Nama Layanan')
                ->render(fn (ProviderInternet $provider) =>
                    Link::make($provider->nama_layanan)
                        ->route('platform.providerinternet.edit', $provider)
                        ->icon('pencil')
                ),

            TD::make('deskripsi', 'Deskripsi')
                ->render(fn (ProviderInternet $provider) =>
                    Str::limit(strip_tags($provider->deskripsi), 50)
                ),

            TD::make('harga_layanan', 'Harga Layanan')
                ->render(fn (ProviderInternet $provider) =>
                    'Rp ' . number_format($provider->harga_layanan, 0, ',', '.')
                ),

            TD::make('kategori', 'Kategori'),

            TD::make('status', 'Status')
                ->render(fn (ProviderInternet $provider) =>
                    $provider->status === 'active'
                        ? 'Aktif '
                        : 'Nonaktif '
                ),

            TD::make('created_at', 'Dibuat')
                ->sort()
                ->render(fn (ProviderInternet $provider) =>
                    $provider->created_at?->format('d M Y H:i')
                ),

            TD::make('updated_at', 'Diupdate')
                ->sort()
                ->render(fn (ProviderInternet $provider) =>
                    $provider->updated_at?->format('d M Y H:i')
                ),
        ];
    }

    /**
     * Tombol di atas tabel
     */
    public function commandBar(): array
    {
        return [
            Link::make('Tambah Provider')
                ->icon('plus')
                ->route('platform.providerinternet.create'),
        ];
    }
}
