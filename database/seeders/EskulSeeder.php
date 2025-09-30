<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EskulSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $eskul = [
            [
                'gambar' => '/image/ec.jpg',
                'judul' => 'English Club',
                'deskripsi' => 'Melatih kemampuan berbahasa Inggris melalui diskusi, debat, dan kegiatan interaktif lainnya.',
            ],
            [
                'gambar' => '/image/sr.jpg',
                'judul' => 'Safety Riding',
                'deskripsi' => 'Meningkatkan keterampilan berkendara aman dan tertib melalui pelatihan
                                serta praktik langsung.',
            ],
            [
                'gambar' => '/image/pd.jpg',
                'judul' => 'Perisai Diri',
                'deskripsi' => 'Ekstrakurikuler seni bela diri tradisional untuk melatih fisik dan
                                mental sekaligus menjaga warisan budaya.',
            ],
            [
                'gambar' => '/image/bt.jpg',
                'judul' => 'Bulu Tangkis',
                'deskripsi' => 'Meningkatkan kemampuan bermain bulu tangkis sambil menjaga kesehatan
                                dan semangat sportivitas.',
            ],
            [
                'gambar' => '/image/sn.jpg',
                'judul' => 'Seni',
                'deskripsi' => 'Mengeksplorasi bakat seni siswa, seperti tari, musik, dan teater.',
            ],
            [
                'gambar' => '/image/pk.jpg',
                'judul' => 'Paskibra',
                'deskripsi' => 'Melatih keterampilan baris-berbaris serta menanamkan semangat
                                kebangsaan dan kedisiplinan.',
            ],
            [
                'gambar' => '/image/pl.jpg',
                'judul' => 'PLH',
                'deskripsi' => 'Mengedukasi tentang pelestarian lingkungan melalui berbagai kegiatan
                                ramah lingkungan.',
            ],
            [
                'gambar' => '/image/ls.jpg',
                'judul' => 'Laskar Pustaka',
                'deskripsi' => 'Meningkatkan minat baca dan pengelolaan perpustakaan untuk mendukung
                                literasi siswa.',
            ],
            [
                'gambar' => '/image/sp.jpg',
                'judul' => 'Sepak Bola',
                'deskripsi' => 'Mengembangkan keterampilan bermain sepak bola sambil meningkatkan daya
                                tahan fisik dan kerjasama tim.',
            ],
            [
                'gambar' => '/image/vl.jpg',
                'judul' => 'Volly',
                'deskripsi' => 'Melatih kemampuan bermain voli dengan fokus pada teknik dan kerja sama
                                tim.',
            ],
            [
                'gambar' => '/image/bsk.jpg',
                'judul' => 'Basket',
                'deskripsi' => 'Mengasah keterampilan bermain bola basket dan membangun jiwa
                                kompetitif yang sehat.',
            ],
            [
                'gambar' => '/image/rs.jpg',
                'judul' => 'Rohis',
                'deskripsi' => 'Menanamkan nilai-nilai keagamaan Islam melalui kajian, diskusi, dan
                                kegiatan ibadah bersama.',
            ],
        ];

        DB::table('eskuls')->insert($eskul);
        // DB::table('eskuls')->truncate($eskul);
    }
}
