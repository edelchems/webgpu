<?php

namespace Database\Seeders;

use App\Models\BusinessField;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BusinessFieldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $fields = [
            [
                'name' => 'Permesinan & Manufaktur',
                'description' => 'Layanan pembuatan komponen mesin, pengelasan konstruksi, bengkel otomotif, dan produksi alat teknologi tepat guna.',
            ],
            [
                'name' => 'Teknologi Informasi & Software',
                'description' => 'Pengembangan aplikasi web/mobile, sistem informasi manajemen, instalasi jaringan, dan solusi Internet of Things (IoT).',
            ],
            [
                'name' => 'Energi Terbarukan & Listrik',
                'description' => 'Instalasi panel surya (PLTS), perakitan modul energi mandiri, dan jasa konsultasi kelistrikan industri.',
            ],
            [
                'name' => 'Elektronika & Robotika',
                'description' => 'Perancangan sistem otomasi kontrol, perbaikan perangkat elektronik presisi, dan edukasi robotika.',
            ],
            [
                'name' => 'Kuliner & Pastry',
                'description' => 'Produksi makanan olahan inovatif, layanan katering acara, serta pengembangan produk minuman herbal dan kopi.',
            ],
            [
                'name' => 'Tata Busana & Tekstil',
                'description' => 'Produksi pakaian seragam, busana adat modifikasi, kerajinan tekstil, serta jasa jahit dan bordir komputer.',
            ],
            [
                'name' => 'Kriya & Desain Interior',
                'description' => 'Pembuatan furnitur, kerajinan tangan bernilai seni tinggi, dan layanan desain interior serta maket arsitektur.',
            ],
            [
                'name' => 'Kecantikan & Wellness',
                'description' => 'Layanan perawatan kecantikan profesional, produksi kosmetik alami, dan manajemen spa edukasi.',
            ],
            [
                'name' => 'Pendidikan & Pelatihan Teknik',
                'description' => 'Layanan kursus singkat (short course), sertifikasi kompetensi, dan penyusunan modul pelatihan vokasi.',
            ],
            [
                'name' => 'Multimedia & Creative Studio',
                'description' => 'Jasa videografi, fotografi produk, desain grafis branding, serta produksi konten digital kreatif.',
            ],
        ];

        foreach ($fields as $field) {
            BusinessField::updateOrCreate(
                ['slug' => Str::slug($field['name'])], // Unik berdasarkan slug agar tidak duplikat saat dijalankan ulang
                [
                    'name' => $field['name'],
                    'description' => $field['description'],
                ]
            );
        }
    }
}
