<?php

namespace Database\Seeders;

use App\Models\Letter;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@egs-ams.local'],
            [
                'name' => 'Halisah',
                'nik' => '1234567890',
                'password' => Hash::make('password'),
            ],
        );

        $samples = [
            ['incoming', 'SM/001/2025', 'Permohonan Izin Pembangunan Gedung Baru', '2025-10-02', 'new'],
            ['incoming', 'SK/045/2025', 'Surat Keputusan Pengangkatan Pegawai', '2025-10-02', 'new'],
            ['incoming', 'UND/018/2025', 'Undangan Rapat Koordinasi Bulanan', '2025-10-01', 'action'],
            ['outgoing', 'EGS/032/2025', 'Pemberitahuan Jadwal Pemeliharaan Sistem', '2025-09-30', 'pending'],
            ['outgoing', 'EGS/031/2025', 'Surat Tugas Tim Administrasi', '2025-09-28', 'verification'],
            ['incoming', 'MEMO/009/2025', 'Memo Internal Pembaruan Data', '2025-09-25', 'draft'],
            ['outgoing', 'EGS/030/2025', 'Undangan Sosialisasi Aplikasi', '2025-09-24', 'scheduled'],
        ];

        foreach ($samples as [$type, $number, $subject, $date, $status]) {
            Letter::updateOrCreate(
                ['number' => $number],
                ['type' => $type, 'subject' => $subject, 'document_date' => $date, 'status' => $status],
            );
        }
    }
}
