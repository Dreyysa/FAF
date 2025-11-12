<?php

namespace App\Orchid\Screens;

use App\Models\ProviderInternet;
use App\Orchid\Layouts\ProviderInternetLayout;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;

class ScreenProviderInternet extends Screen
{
    public function query(): iterable
    {
        return [
            'providers' => ProviderInternet::paginate(), // pagination
        ];
    }

    public function name(): ?string
    {
        return 'Daftar Provider Internet';
    }

public function commandBar(): iterable
{
    return [
        Link::make('Tambah Provider')
            ->icon('plus')
            ->route('platform.providerinternet.create'),
    ];
}

    public function layout(): iterable
    {
        return [
            ProviderInternetLayout::class,
        ];
    }
}
