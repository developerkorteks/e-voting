<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\Room;
use App\Models\Token;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EVotingSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@evoting.test'],
            [
                'name' => 'Admin KPUM',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        $room = Room::firstOrCreate(
            ['room_code' => 'BEM-UNIV-2026'],
            [
                'title' => 'Pemilihan Raya Ketua & Wakil Ketua BEM Universitas 2026/2027',
                'organization' => 'Komisi Pemilihan Umum Mahasiswa (KPUM)',
                'description' => 'Pesta demokrasi kampus untuk menentukan pemimpin mahasiswa yang amanah, inovatif, dan berintegritas.',
                'status' => 'OPEN',
                'start_date' => '25 November 2026, 08:00 WIB',
                'end_date' => '26 November 2026, 16:00 WIB',
                'total_voters' => 1200,
            ]
        );

        if ($room->candidates()->count() === 0) {
            Candidate::create([
                'room_id' => $room->id,
                'candidate_number' => '01',
                'chairman' => 'Ahmad Fauzi',
                'vice_chairman' => 'Siti Nurhaliza',
                'faculty' => 'Fakultas Ilmu Komputer',
                'tagline' => 'Sinergi Digital Menuju Kampus Progresif dan Berdaya Saing',
                'photo' => 'landing/images/evote/paslon-1.jpg',
                'vision' => 'Mewujudkan BEM sebagai episentrum pergerakan, inovasi teknologi, dan advokasi mahasiswa yang inklusif, responsif, dan berdaya saing global.',
                'missions' => implode("\n", [
                    'Digitalisasi layanan advokasi dan aspirasi mahasiswa yang transparan, cepat, dan terintegrasi.',
                    'Optimalisasi inkubasi potensi karir, riset teknologi, dan kewirausahaan mahasiswa.',
                    'Mempererat kolaborasi lintas ormawa dan fakultas berbasis karya solutif untuk masyarakat.',
                ]),
                'votes_count' => 450,
            ]);

            Candidate::create([
                'room_id' => $room->id,
                'candidate_number' => '02',
                'chairman' => 'Bima Pratama',
                'vice_chairman' => 'Dewi Lestari',
                'faculty' => 'Fakultas Teknik & Ekonomi',
                'tagline' => 'Aksi Nyata, Berintegritas Tinggi, Mengabdi untuk Seluruh Civitas',
                'photo' => 'landing/images/evote/paslon-2.jpg',
                'vision' => 'Membangun kepengurusan mahasiswa yang akuntabel, peduli sosial, berkarakter kuat, dan memberikan dampak nyata bagi kampus dan masyarakat luas.',
                'missions' => implode("\n", [
                    'Transparansi penuh tata kelola anggaran dan keterbukaan informasi seluruh program kerja.',
                    'Penguatan jejaring pengabdian mahasiswa, kepedulian sosial, dan kemitraan eksternal.',
                    'Revitalisasi fasilitas dan pendampingan minat bakat seni, budaya, serta olahraga mahasiswa.',
                ]),
                'votes_count' => 392,
            ]);
        }

        $defaultTokens = [
            ['key' => 'VOTE-DEMO-01', 'status' => 'UNUSED', 'label' => 'Token Mahasiswa 01 (Siap Pakai)', 'used_at' => null],
            ['key' => 'VOTE-DEMO-02', 'status' => 'UNUSED', 'label' => 'Token Mahasiswa 02 (Siap Pakai)', 'used_at' => null],
            ['key' => 'VOTE-DEMO-99', 'status' => 'USED', 'label' => 'Token Mahasiswa 99 (Sudah Digunakan)', 'used_at' => '25 Nov 2026, 09:15 WIB'],
        ];

        foreach ($defaultTokens as $tok) {
            Token::firstOrCreate(
                ['key' => $tok['key']],
                [
                    'room_id' => $room->id,
                    'label' => $tok['label'],
                    'status' => $tok['status'],
                    'used_at' => $tok['used_at'],
                ]
            );
        }
    }
}
