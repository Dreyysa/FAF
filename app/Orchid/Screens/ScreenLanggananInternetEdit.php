<?php

namespace App\Orchid\Screens;

use App\Models\LanggananInternet;
use App\Orchid\Layouts\LanggananInternetEditLayout;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Alert;
use Orchid\Screen\Actions\Button;
use Illuminate\Http\Request;

class ScreenLanggananInternetEdit extends Screen
{
    public $langganan;

    public function query(LanggananInternet $langganan): iterable
    {
        return [
            'langganan' => $langganan,
        ];
    }

    public function name(): ?string
    {
        return $this->langganan->exists ? 'Edit Langganan' : 'Tambah Langganan';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Simpan')
                ->icon('check')
                ->method('save'),
        ];
    }

    public function layout(): iterable
    {
        return [
            LanggananInternetEditLayout::class,
        ];
    }

    public function save(Request $request, LanggananInternet $langganan)
    {
        $data = $request->get('langganan');
        $langganan->fill($data)->save();

        Alert::info('Data langganan berhasil disimpan.');

        return redirect()->route('platform.langgananinternet');
    }
}
