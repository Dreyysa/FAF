<?php

declare(strict_types=1);



use App\Orchid\Screens\Examples\ExampleActionsScreen;
use App\Orchid\Screens\Examples\ExampleCardsScreen;
use App\Orchid\Screens\Examples\ExampleChartsScreen;
use App\Orchid\Screens\Examples\ExampleFieldsAdvancedScreen;
use App\Orchid\Screens\Examples\ExampleFieldsScreen;
use App\Orchid\Screens\Examples\ExampleGridScreen;
use App\Orchid\Screens\Examples\ExampleLayoutsScreen;
use App\Orchid\Screens\Examples\ExampleScreen;
use App\Orchid\Screens\Examples\ExampleTextEditorsScreen;
use App\Orchid\Screens\PlatformScreen;
use App\Orchid\Screens\ScreenPembayaran;
use App\Orchid\Screens\ScreenPembayaranEdit;
use App\Orchid\Screens\ScreenDaftarWarga;
use App\Orchid\Screens\ScreenDaftarWargaEdit;
use App\Orchid\Screens\ScreenDaftarWargaLayout;
use App\Orchid\Screens\ScreenProviderInternet;
use App\Orchid\Screens\ScreenProviderInternetEdit;
use App\Orchid\Screens\ScreenLanggananInternet;
use App\Orchid\Screens\ScreenLanggananInternetEdit;
use App\Orchid\Screens\Role\RoleEditScreen;
use App\Orchid\Screens\Role\RoleListScreen;
use App\Orchid\Screens\User\UserEditScreen;
use App\Orchid\Screens\User\UserListScreen;
use Illuminate\Support\Facades\Route;
use Tabuna\Breadcrumbs\Trail;

/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the need "dashboard" middleware group. Now create something great!
|
*/
Route::screen('pembayaran', ScreenPembayaran::class)
    ->name('platform.pembayaran');

// Rute BARU untuk membuat langganan baru (URL: /langgananinternet/create)
Route::screen('pembayaran/create', ScreenPembayaranEdit::class)
    ->name('platform.pembayaran.create'); // NAMA RUTE BARU

// Rute UNTUK EDIT (URL: /langgananinternet/{id})
Route::screen('pembayaran/{pembayaran}', ScreenPembayaranEdit::class)
    ->name('platform.pembayaran.edit');


Route::screen('langgananinternet', ScreenLanggananInternet::class)
    ->name('platform.langgananinternet');

// Rute BARU untuk membuat langganan baru (URL: /langgananinternet/create)
Route::screen('langgananinternet/create', ScreenLanggananInternetEdit::class)
    ->name('platform.langgananinternet.create'); // NAMA RUTE BARU

// Rute UNTUK EDIT (URL: /langgananinternet/{id})
Route::screen('langgananinternet/{langganan}', ScreenLanggananInternetEdit::class)
    ->name('platform.langgananinternet.edit');

Route::screen('providerinternet', ScreenProviderInternet::class)
    ->name('platform.providerinternet');

Route::screen('providerinternet/create', ScreenProviderInternetEdit::class)
    ->name('platform.providerinternet.create');

Route::screen('providerinternet/{provider?}', ScreenProviderInternetEdit::class)
    ->name('platform.providerinternet.edit');


// Main
Route::screen('/main', PlatformScreen::class)
    ->name('platform.main');

// Halaman daftar
Route::screen('daftarwarga', ScreenDaftarWarga::class)
    ->name('platform.daftarwarga');

// 🔹 Halaman tambah warga (CREATE)
Route::screen('daftarwarga/create', ScreenDaftarWargaEdit::class)
    ->name('platform.daftarwarga.create');

// 🔹 Halaman edit warga (EDIT)
Route::screen('daftarwarga/{warga?}', ScreenDaftarWargaEdit::class)
    ->name('platform.daftarwarga.edit');

Route::get('/profile', [ProfileController::class, 'show'])->name('platform.profile');



// Platform > System > Users > User
Route::screen('users/{user}/edit', UserEditScreen::class)
    ->name('platform.systems.users.edit')
    ->breadcrumbs(fn (Trail $trail, $user) => $trail
        ->parent('platform.systems.users')
        ->push($user->name, route('platform.systems.users.edit', $user)));

// Platform > System > Users > Create
Route::screen('users/create', UserEditScreen::class)
    ->name('platform.systems.users.create')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.systems.users')
        ->push(__('Create'), route('platform.systems.users.create')));

// Platform > System > Users
Route::screen('users', UserListScreen::class)
    ->name('platform.systems.users')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.index')
        ->push(__('Users'), route('platform.systems.users')));

// Platform > System > Roles > Role
Route::screen('roles/{role}/edit', RoleEditScreen::class)
    ->name('platform.systems.roles.edit')
    ->breadcrumbs(fn (Trail $trail, $role) => $trail
        ->parent('platform.systems.roles')
        ->push($role->name, route('platform.systems.roles.edit', $role)));

// Platform > System > Roles > Create
Route::screen('roles/create', RoleEditScreen::class)
    ->name('platform.systems.roles.create')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.systems.roles')
        ->push(__('Create'), route('platform.systems.roles.create')));

// Platform > System > Roles
Route::screen('roles', RoleListScreen::class)
    ->name('platform.systems.roles')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.index')
        ->push(__('Roles'), route('platform.systems.roles')));

// Example...
Route::screen('example', ExampleScreen::class)
    ->name('platform.example')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.index')
        ->push('Example Screen'));

Route::screen('/examples/form/fields', ExampleFieldsScreen::class)->name('platform.example.fields');
Route::screen('/examples/form/advanced', ExampleFieldsAdvancedScreen::class)->name('platform.example.advanced');
Route::screen('/examples/form/editors', ExampleTextEditorsScreen::class)->name('platform.example.editors');
Route::screen('/examples/form/actions', ExampleActionsScreen::class)->name('platform.example.actions');

Route::screen('/examples/layouts', ExampleLayoutsScreen::class)->name('platform.example.layouts');
Route::screen('/examples/grid', ExampleGridScreen::class)->name('platform.example.grid');
Route::screen('/examples/charts', ExampleChartsScreen::class)->name('platform.example.charts');
Route::screen('/examples/cards', ExampleCardsScreen::class)->name('platform.example.cards');

// Route::screen('idea', Idea::class, 'platform.screens.idea');
