<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            // ==========================================
            // 1. TEKNOLOGI TERAPAN (Teknik Mesin & Industri)
            // ==========================================
            ['name' => 'Mesin Pencacah & Pengolah', 'icon' => 'ph-gear', 'description' => 'Mesin pencacah plastik, kompos, dan pengolah limbah organik.'],
            ['name' => 'Alat Pertanian & Nelayan', 'icon' => 'ph-tractor', 'description' => 'Teknologi tepat guna untuk efisiensi panen dan penangkapan ikan.'],
            ['name' => 'Pompa & Pengairan', 'icon' => 'ph-waves', 'description' => 'Sistem pompa air tenaga surya dan alat irigasi cerdas.'],
            ['name' => 'Perkakas & Alat Bantu', 'icon' => 'ph-wrench', 'description' => 'Alat bantu produksi, dongkrak mekanis, dan perkakas bengkel kustom.'],
            ['name' => 'Energi Alternatif', 'icon' => 'ph-solar-panel', 'description' => 'Modul sel surya portabel, turbin angin mini, dan baterai penyimpan.'],

            // ==========================================
            // 2. SOFTWARE & DIGITAL (Informatika & Multimedia)
            // ==========================================
            ['name' => 'Website & Sistem Informasi', 'icon' => 'ph-browser', 'description' => 'Jasa pembuatan website company profile, e-commerce, dan sistem kasir.'],
            ['name' => 'Aplikasi Mobile (Android/iOS)', 'icon' => 'ph-device-mobile', 'description' => 'Pengembangan aplikasi smartphone untuk berbagai kebutuhan bisnis.'],
            ['name' => 'Template UI/UX & Tema', 'icon' => 'ph-layout', 'description' => 'Desain antarmuka aplikasi, template website, dan aset digital siap pakai.'],
            ['name' => 'Aset Grafis & Vektor', 'icon' => 'ph-bezier-curve', 'description' => 'Desain logo, maskot, ilustrasi, dan paket identitas merek (branding).'],
            ['name' => 'Video & Animasi', 'icon' => 'ph-video-camera', 'description' => 'Video profil, animasi pembelajaran, dan aset motion graphics.'],
            ['name' => 'Jasa Kelola Media Sosial', 'icon' => 'ph-share-network', 'description' => 'Paket desain feed Instagram, copywriting, dan manajemen konten.'],

            // ==========================================
            // 3. OLAHAN PANGAN (Tata Boga & Kuliner)
            // ==========================================
            ['name' => 'Kopi & Minuman Seduh', 'icon' => 'ph-coffee', 'description' => 'Biji kopi roasting lokal, teh artisan, dan minuman serbuk.'],
            ['name' => 'Minuman Herbal & Loloh', 'icon' => 'ph-drop', 'description' => 'Jamu botolan, loloh khas Bali, dan minuman kesehatan alami.'],
            ['name' => 'Kue Kering & Pastry', 'icon' => 'ph-croissant', 'description' => 'Kue kering lebaran, pie susu, tart, dan jajanan pasar premium.'],
            ['name' => 'Camilan & Keripik', 'icon' => 'ph-cookie', 'description' => 'Keripik inovasi dari hasil bumi lokal, kacang-kacangan, dan snack.'],
            ['name' => 'Frozen Food', 'icon' => 'ph-snowflake', 'description' => 'Makanan beku, nugget ikan/ayam, dan dimsum siap kukus.'],
            ['name' => 'Bumbu Masak Kemasan', 'icon' => 'ph-cooking-pot', 'description' => 'Bumbu dasar Bali, sambal kemasan botol, dan kaldu bubuk alami.'],
            ['name' => 'Jasa Katering', 'icon' => 'ph-fork-knife', 'description' => 'Paket nasi kotak, prasmanan, dan tumpeng untuk acara.'],

            // ==========================================
            // 4. BUSANA & TEKSTIL (Tata Busana)
            // ==========================================
            ['name' => 'Kemeja & Baju Dinas (PDH)', 'icon' => 'ph-shirt-folded', 'description' => 'Pembuatan seragam kantor, jas almamater, dan kemeja lapangan.'],
            ['name' => 'Kebaya & Endek Bali', 'icon' => 'ph-dress', 'description' => 'Pakaian adat modifikasi, kebaya wisuda, dan busana tenun.'],
            ['name' => 'Kaos & Sablon Custom', 'icon' => 'ph-t-shirt', 'description' => 'Kaos distro, polo shirt, dan layanan sablon digital/manual.'],
            ['name' => 'Tas & Dompet Kanvas', 'icon' => 'ph-handbag', 'description' => 'Tote bag, pouch suvenir, dan tas rajut buatan tangan.'],
            ['name' => 'Aksesoris Fashion', 'icon' => 'ph-sunglasses', 'description' => 'Topi custom, syal, jepit rambut, dan aksesoris tekstil lainnya.'],
            ['name' => 'Jasa Jahit & Permak', 'icon' => 'ph-scissors', 'description' => 'Layanan jahit baju ukuran kustom dan perbaikan busana.'],

            // ==========================================
            // 5. KECANTIKAN & WELLNESS (Tata Kecantikan)
            // ==========================================
            ['name' => 'Sabun & Body Care Herbal', 'icon' => 'ph-drop-half-bottom', 'description' => 'Sabun mandi organik, lulur tradisional, dan body scrub alami.'],
            ['name' => 'Minyak Esensial & Aromaterapi', 'icon' => 'ph-wind', 'description' => 'Minyak atsiri murni, dupa aromaterapi, dan lilin relaksasi.'],
            ['name' => 'Perawatan Wajah (Skincare)', 'icon' => 'ph-sparkle', 'description' => 'Masker wajah organik, serum herbal, dan pelembap kulit alami.'],
            ['name' => 'Voucher Spa & Relaksasi', 'icon' => 'ph-bathtub', 'description' => 'Paket layanan pijat refleksi, lulur, dan perawatan rambut (creambath).'],
            ['name' => 'Jasa Makeup Artist (MUA)', 'icon' => 'ph-magic-wand', 'description' => 'Layanan tata rias untuk wisuda, pernikahan, dan acara formal.'],

            // ==========================================
            // 6. KRIYA & DEKORASI (Pendidikan Seni Rupa/Kriya)
            // ==========================================
            ['name' => 'Plakat & Piala Custom', 'icon' => 'ph-trophy', 'description' => 'Pembuatan plakat akrilik, kayu, dan resin untuk penghargaan.'],
            ['name' => 'Hiasan Dinding & Lukisan', 'icon' => 'ph-image', 'description' => 'Lukisan kanvas, ukiran panel, dan dekorasi dinding estetik.'],
            ['name' => 'Furnitur Minimalis', 'icon' => 'ph-armchair', 'description' => 'Meja lipat kayu, rak buku, dan perabotan ruang kerja.'],
            ['name' => 'Keramik & Tembikar', 'icon' => 'ph-coffee', 'description' => 'Mug tanah liat, vas bunga artistik, dan piring keramik kustom.'],
            ['name' => 'Maket & Miniatur', 'icon' => 'ph-buildings', 'description' => 'Jasa pembuatan maket arsitektur dan miniatur diorama.'],
            ['name' => 'Suvenir & Gantungan Kunci', 'icon' => 'ph-gift', 'description' => 'Gantungan kunci kayu, pin, dan cendera mata skala besar.'],

            // ==========================================
            // 7. ELEKTRONIKA & ROBOTIKA (Teknik Elektro)
            // ==========================================
            ['name' => 'Kit Robotika Edukasi', 'icon' => 'ph-robot', 'description' => 'Paket perakitan robot line-follower dan robot arm untuk sekolah.'],
            ['name' => 'Modul Sensor & Mikrokontroler', 'icon' => 'ph-cpu', 'description' => 'Papan Arduino custom, modul sensor IoT, dan komponen elektronika.'],
            ['name' => 'Smart Home Devices', 'icon' => 'ph-house-line', 'description' => 'Saklar pintar, kunci pintu otomatis, dan sistem kendali jarak jauh.'],
            ['name' => 'Lampu & Pencahayaan Kustom', 'icon' => 'ph-lightbulb', 'description' => 'Lampu tidur LED akrilik, running text, dan lampu dekorasi cerdas.'],
            ['name' => 'Jasa Servis Elektronik', 'icon' => 'ph-plug', 'description' => 'Layanan perbaikan perangkat rumah tangga dan modul sirkuit.'],

            // ==========================================
            // 8. EDUKASI & MODUL (Keguruan & Ilmu Pendidikan)
            // ==========================================
            ['name' => 'Buku Ajar & Referensi', 'icon' => 'ph-books', 'description' => 'Buku cetak/PDF materi teknik, panduan praktikum, dan referensi vokasi.'],
            ['name' => 'Alat Peraga Edukasi', 'icon' => 'ph-cube', 'description' => 'Alat peraga fisika/kimia, puzzle edukasi kayu, dan media pembelajaran.'],
            ['name' => 'Tiket Workshop & Seminar', 'icon' => 'ph-ticket', 'description' => 'Pendaftaran kegiatan pelatihan keterampilan dan seminar akademik.'],
            ['name' => 'Video Tutorial Premium', 'icon' => 'ph-play-circle', 'description' => 'Akses kursus online bersertifikat buatan dosen dan mahasiswa.'],
            ['name' => 'Jasa Konsultasi Riset', 'icon' => 'ph-chats', 'description' => 'Layanan konsultasi rancang bangun, analisis data, dan penyusunan paper.'],

            // ==========================================
            // 9. ALAT KESEHATAN (Riset Ergonomi & K3)
            // ==========================================
            ['name' => 'Furnitur Ergonomis', 'icon' => 'ph-chair-office', 'description' => 'Kursi kerja anti-nyeri punggung dan meja berdiri (standing desk).'],
            ['name' => 'Alat Bantu Terapi & Fisik', 'icon' => 'ph-wheelchair', 'description' => 'Alat pijat mekanis inovasi lokal dan perangkat bantu disabilitas.'],
            ['name' => 'Perangkat Sanitasi & K3', 'icon' => 'ph-first-aid', 'description' => 'Wastafel portabel injak, kotak P3K estetik, dan alat sterilisasi UV.'],
        ];

        // Kosongkan tabel sebelum mengisi agar tidak menumpuk jika dijalankan berulang
        Category::truncate();

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'icon' => $cat['icon'],
                'description' => $cat['description'],
            ]);
        }
    }
}