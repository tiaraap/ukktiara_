<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beritalist = [
            [
                'judul' => 'Pembinaan dari kepolisian setelah upacara (kenalpot brong)',
                'gambar' => 'https://newstasikmalaya.com/storage/kapolsek-cibeureum-berikan-penyuluhan.jpg',
                'isi' => 'https://newstasikmalaya.com/tag/smkn-4-kota-tasikmalaya',
            ],
            [
                'judul' => '320 pesilat perisai diri ikuti ukt ke-72 di SMKN 4 Tasikmalaya ',
                'gambar' => 'https://assets.pikiran-rakyat.com/crop/12x0:1228x612/x/photo/2024/07/14/1530137579.png',
                'isi' => 'https://kabarpriangan.pikiran-rakyat.com/kabar-priangan/pr-1488326544/320-pesilat-perisai-diri-ikuti-ukt-periode-72-di-smkn-4-tasikmalaya-penerimaan-anggota-baru-dibuka?page=all',
            ],
            [
                'judul' => 'Tujuh Siswa SMKN 4 Tasikmalaya Raih Beasiswa dari Yayasan Astra Honda Motor',
                'gambar' => 'https://assets.radartasik.id/main/2024/10/SMKN-4-tasikmalaya-raih-beasiswa-AHM.webp',
                'isi' => 'https://radartasik.id/2024/10/07/tujuh-siswa-smkn-4-tasikmalaya-raih-beasiswa-dari-yayasan-astra-honda-motor/',
            ],
            [
                'judul' => 'Sinergi Bagi Negeri, DAM Jalin Kerjasama Dengan SMKN 4 Tasikmalaya',
                'gambar' => 'https://assets.promediateknologi.id/crop/0x0:0x0/750x500/webp/photo/2023/03/02/IMG_20230302_120715-2211547420.jpg',
                'isi' => 'https://www.ayotasik.com/berita-tasik/337810758/sinergi-bagi-negeri-dam-jalin-kerjasama-dengan-smkn-4-tasikmalaya',
            ],
        ];

        DB::table('beritas')->insert($beritalist);
        // DB::table('beritas')->truncate($beritalist);
    }
}
