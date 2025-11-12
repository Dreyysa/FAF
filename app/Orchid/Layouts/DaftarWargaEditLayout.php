<?php

namespace App\Orchid\Layouts;

use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;

class DaftarWargaEditLayout extends Rows
{
    protected $target = 'warga';

    protected function fields(): iterable
    {
        return [
            // 🆔 ID Warga (readonly, otomatis)
            Input::make('warga.id_warga')
                ->title('ID Warga')
                ->readonly()
                ->help('Otomatis dibuat oleh sistem.'),

            // 1️⃣ Username
            Input::make('warga.username')
                ->title('Username')
                ->placeholder('Masukkan username warga')
                ->required()
                ->help('Gunakan nama unik yang mudah diingat.'),

            // 2️⃣ Email
            Input::make('warga.email')
                ->title('Email')
                ->type('email')
                ->placeholder('contoh: nama@email.com')
                ->required()
                ->help('Alamat email aktif untuk keperluan komunikasi.'),

            // 3️⃣ Nomor Telepon
            Input::make('warga.telephone')
                ->title('Nomor Telepon')
                ->placeholder('contoh: 081234567890')
                ->required()
                ->help('Nomor telepon yang bisa dihubungi.'),

            // 🆕 4️⃣ Layanan (input manual, bukan select)
            Input::make('warga.layanan_id')
                ->title('Layanan')
                ->placeholder('contoh: Internet Rumah / CCTV / Telepon')
                ->required()
                ->help('Masukkan jenis layanan yang digunakan oleh warga.'),

            // 5️⃣ Status Akun
            Select::make('warga.status')
                ->title('Status Akun')
                ->options([
                    'active' => 'Aktif',
                    'inactive' => 'Tidak Aktif',
                ])
                ->empty('Pilih Status')
                ->required()
                ->help('Pilih status aktif/tidak aktif untuk akun ini.'),

            // 6️⃣ Password
            Input::make('warga.password')
                ->title('Password')
                ->type('password')
                ->placeholder('Isi untuk mengganti password (opsional)')
                ->help('Kosongkan jika tidak ingin mengubah password.'),
        ];
    }
}
