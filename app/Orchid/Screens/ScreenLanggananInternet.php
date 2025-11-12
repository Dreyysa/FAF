<?php

namespace App\Orchid\Screens;

use App\Models\LanggananInternet;
use App\Orchid\Layouts\LanggananInternetLayout;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;

class ScreenLanggananInternet extends Screen
{
    public function query(): iterable
    {
        return [
            'langganans' => LanggananInternet::paginate(),
        ];
    }

    public function name(): ?string
    {
        return 'Daftar Langganan Internet';
    }

public function commandBar(): iterable
{
    return [
        Link::make('Tambah Langganan')
            ->icon('plus')
            ->route('platform.langgananinternet.create'),
    ];
}

    public function layout(): iterable
    {
        return [
            LanggananInternetLayout::class,
        ];
    }
}
