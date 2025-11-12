<?php

declare(strict_types=1);

namespace App\Orchid;

use Orchid\Platform\Dashboard;
use Orchid\Platform\ItemPermission;
use Orchid\Platform\OrchidServiceProvider;
use Orchid\Screen\Actions\Menu;
use Orchid\Support\Color;

class PlatformProvider extends OrchidServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @param Dashboard $dashboard
     *
     * @return void
     */
    public function boot(Dashboard $dashboard): void
    {
        parent::boot($dashboard);

        // ...
    }

    /**
     * Register the application menu.
     *
     * @return Menu[]
     */
    public function menu(): array
    {
        return [
            // --- MENU APLIKASI KUSTOM ---
            Menu::make('Pembayaran')
                ->title('Pembayaran') // Judul baru untuk grup menu
                ->icon('cash') // Icon untuk grup menu
                ->route('platform.pembayaran'),

            Menu::make('Provider Internet')
                ->parent('Pengaturan Layanan') // Ditempatkan di bawah judul 'Layanan Internet'
                ->icon('wifi')
                ->route('platform.providerinternet'),

            Menu::make('Langganan Internet')
                ->parent('Pengaturan Layanan') // Ditempatkan di bawah judul 'Layanan Internet'
                ->icon('globe')
                ->route('platform.langgananinternet')
                ->divider(), // Tambahkan garis pemisah di bawahnya

            Menu::make('Daftar Warga')
                ->icon('house')
                ->route('platform.daftarwarga'),

            Menu::make(__('Users'))
                ->icon('bs.people')
                ->route('platform.systems.users')
                ->permission('platform.systems.users')
                ->title(__('Access Controls')),

            Menu::make(__('Roles'))
                ->icon('bs.shield')
                ->route('platform.systems.roles')
                ->permission('platform.systems.roles')
                ->divider(),

            Menu::make('Documentation')
                ->title('Docs')
                ->icon('bs.box-arrow-up-right')
                ->url('https://orchid.software/en/docs')
                ->target('_blank'),

            Menu::make('Changelog')
                ->icon('bs.box-arrow-up-right')
                ->url('https://github.com/orchidsoftware/platform/blob/master/CHANGELOG.md')
                ->target('_blank')
                ->badge(fn () => Dashboard::version(), Color::DARK),
        ];
    }

    /**
     * Register permissions for the application.
     *
     * @return ItemPermission[]
     */
    public function permissions(): array
    {
        return [
            ItemPermission::group(__('System'))
                ->addPermission('platform.systems.roles', __('Roles'))
                ->addPermission('platform.systems.users', __('Users')),
        ];
    }

    /**
     * Register the user menu.
     *
     * @return Menu[]
     */
    public function registerUserMenu(): array
    {
        return [
            Menu::make('Logout')
                ->icon('bs.box-arrow-right')
                ->route('platform.logout'), // ini default ada
        ];
    }

}
