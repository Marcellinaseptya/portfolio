<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class PortfolioContentSeeder extends Seeder
{
    public function run(): void
    {
        Profile::updateOrCreate(['id' => 1], [
            'name' => 'Marcellina Septya Safira',
            'hero_description' => 'Backend Developer & Business Enthusiast',
            'hero_image' => 'assets/images/pfp.jpg',
            'about_description' => 'Saya adalah siswa SMK Telkom Sidoarjo yang aktif dan berpengalaman dalam pengembangan web backend dan manajemen server. Saya tertarik untuk berkontribusi sebagai Back End Developer, dengan keahlian dalam membangun sistem yang efisien, terdokumentasi dengan baik, serta kolaboratif. Selain kemampuan teknis, saya juga aktif dalam organisasi, yang mengasah keterampilan public speaking, komunikasi, dan kepemimpinan. Pengalaman ini membuat saya terbiasa bekerja dalam tim, memimpin proyek, dan menyampaikan ide secara jelas dan meyakinkan.',
        ]);

        foreach ([
            ['Laravel', 'Framework', 'fab fa-laravel'],
            ['PHP', 'Programming', 'fab fa-php'],
            ['MySQL', 'Database', 'fas fa-database'],
            ['RESTFul API', 'Programming', 'fas fa-code'],
            ['GIT', 'Tools', 'fab fa-git'],
            ['Python', 'Programming', 'fab fa-python'],
        ] as $index => [$name, $category, $icon]) {
            Skill::updateOrCreate(['name' => $name], [
                'category' => $category,
                'icon_class' => $icon,
                'sort_order' => $index + 1,
                'is_visible' => true,
            ]);
        }

        $projects = [
            [
                'title' => 'Website Skotrash - Bank Sampah',
                'description' => 'Saya berperan sebagai Project Manager dalam pengembangan Skotrash, sebuah sistem digital manajemen bank sampah berbasis web yang ditujukan untuk lingkungan sekolah SMK Telkom Sidoarjo. Proyek ini dibangun menggunakan PHP Native tanpa framework dan melibatkan tim kolaboratif untuk menyelesaikan pengembangan frontend dan backend.',
                'image_path' => 'assets/images/skotrash.png',
                'github_url' => 'https://github.com/Rajindra12/skotrash2.0',
                'demo_url' => null,
                'technologies' => ['PHP', 'MySQL', 'TeamWork', 'Git', 'Project Manager'],
            ],
            [
                'title' => 'Website Bakery - Bakelicious',
                'description' => 'Bakelicious adalah website toko kue berbasis Laravel yang saya kembangkan sebagai proyek kolaboratif untuk menampilkan produk, mengelola pesanan, dan membangun komunitas pecinta baking. Website ini tidak hanya menjual kue, tetapi juga menyediakan ruang bagi pengguna untuk berbagi tips, trik, dan resep seputar dunia baking. Website ini bagian dari Ujian Kenaikan Level 2 (UKL).',
                'image_path' => 'assets/images/bakelicious.png',
                'github_url' => 'https://github.com/Marcellinaseptya/Bakeliciouss.git',
                'demo_url' => null,
                'technologies' => ['PHP', 'LARAVEL', 'MySQL', 'Teamwork', 'GIT'],
            ],
            [
                'title' => 'Website Malang Spot - Rekomendasi Wisata & Kuliner Kota Malang',
                'description' => 'Saya mengembangkan sebuah website informasi dan rekomendasi tempat wisata serta kuliner khas Malang menggunakan PHP Native sebagai bagian dari Ujian Kenaikan Level 1 (UKL). Website ini membantu pengguna menemukan destinasi wisata dan pilihan kuliner berdasarkan kategori, lokasi, dan popularitas.',
                'image_path' => 'assets/images/malang_spot.png',
                'github_url' => 'https://github.com/Marcellinaseptya/Progres-UKL.git',
                'demo_url' => null,
                'technologies' => ['HTML', 'PHP', 'MySQL', 'UI / UX', 'GIT'],
            ],
        ];

        foreach ($projects as $index => $attributes) {
            $technologies = $attributes['technologies'];
            unset($attributes['technologies']);
            $project = Project::updateOrCreate(['title' => $attributes['title']], $attributes + [
                'sort_order' => $index + 1,
                'is_visible' => true,
            ]);
            $project->technologies()->delete();
            foreach ($technologies as $technology) {
                $project->technologies()->create(['name' => $technology]);
            }
        }

        $achievements = [
            [
                'title' => 'Juara 1 UI/UX Design Competition',
                'description' => 'Meraih juara pertama dalam kompetisi UI/UX design tingkat nasional dengan membuat menciptakan aplikasi bernama ReOil, sebuah solusi digital untuk penyaluran limbah minyak jelantah.',
                'organizer' => 'Moklet Youth Innovators (MOYI) · SMK Telkom Malang',
                'date_label' => 'Juni 2025',
                'image_path' => 'assets/images/moyi.jpg',
                'url' => 'https://new.smktelkom-sda.sch.id/desain-keren-ide-brilian-skomda-juara-ui-ux-guys🏆🤩/',
            ],
            [
                'title' => 'Sertifikasi Linux System Administrator',
                'description' => 'Sertifikasi ini membekali saya dengan kemampuan mengelola dan mengoptimalkan server berbasis Linux, termasuk instalasi, konfigurasi, keamanan, dan monitoring sistem. Kompetensi ini sangat mendukung peran saya sebagai Back-End Developer, karena memastikan aplikasi server-side yang saya kembangkan berjalan stabil, aman, dan efisien di lingkungan produksi. Pemahaman mendalam tentang sistem operasi Linux juga membantu saya dalam deployment, manajemen database, serta integrasi layanan berbasis cloud.',
                'organizer' => 'ADINUSA',
                'date_label' => 'Januari 2025',
                'image_path' => 'assets/images/adinusa.jpeg',
                'url' => null,
            ],
            [
                'title' => 'Semifinalis KOMPeK27',
                'description' => 'Berhasil lolos hingga tahap semifinal dalam kompetisi perencanaan bisnis dengan mengusung produk buku gambar anak berbasis metode finger painting. Inovasi ini dirancang untuk mengembangkan kreativitas dan motorik halus anak dengan media yang interaktif dan edukatif. Dalam prosesnya, saya mengembangkan konsep produk, strategi pemasaran, serta analisis kelayakan bisnis, yang memperkuat keterampilan saya dalam perencanaan dan manajemen proyek kreatif.',
                'organizer' => 'KOMPeK27 · Universitas Indonesia',
                'date_label' => 'Desember 2024',
                'image_path' => 'assets/images/kompek.png',
                'url' => null,
            ],
            [
                'title' => 'Juara Harapan 1 SOBAT COMPETITION 2024',
                'description' => 'Berpartisipasi dalam SOBAT Competition dengan menciptakan Eco Clair, sebuah inovasi ramah lingkungan diintegrasi oleh sistem IoT yang dirancang untuk mengurangi polusi udara dalam ruangan dengan sistem filtrasi alami. Inovasi ini memadukan prinsip keberlanjutan dan teknologi sederhana agar mudah diterapkan oleh masyarakat. Melalui kompetisi ini, saya mengasah kemampuan riset, problem solving, dan presentasi ide kreatif di depan juri, sekaligus menguatkan komitmen saya terhadap pengembangan solusi berbasis green innovation.',
                'organizer' => 'SOBAT COMPETITION 2024 · PT. United Tractors Tbk',
                'date_label' => 'Oktober 2024',
                'image_path' => 'assets/images/sobat.jpg',
                'url' => 'https://www.unitedtractors.com/cetak-generasi-muda-kompetitif-masuki-dunia-usaha-dan-industri-united-tractors-gelar-sobat-competition-2024/',
            ],
            [
                'title' => 'Semifinalis UI Innovation war',
                'description' => 'Berpartisipasi dalam UI Innovation War, sebuah kompetisi inovasi yang mengasah kemampuan berpikir kreatif, kolaborasi tim, dan penyusunan ide berbasis teknologi. Melalui ajang ini, saya mendapatkan pengalaman berharga dalam mengikuti proses kompetisi, mulai dari pengembangan konsep, pembuatan presentasi, hingga penyampaian ide.',
                'organizer' => 'UI Innovation War · Universitas Indonesia',
                'date_label' => 'Oktober 2024',
                'image_path' => 'assets/images/uii.png',
                'url' => null,
            ],
            [
                'title' => 'Pelatihan Cyber Security',
                'description' => 'Berpartisipasi dalam pelatihan Cyber Security Awareness "Membangun Kesadaran Siber: Keamana Digital untuk Generasi Masa Depan".',
                'organizer' => 'Telkom Indonesia',
                'date_label' => 'Juli 2024',
                'image_path' => 'assets/images/image.png',
                'url' => null,
            ],
        ];

        foreach ($achievements as $index => $achievement) {
            Achievement::updateOrCreate(['title' => $achievement['title']], $achievement + [
                'sort_order' => $index + 1,
                'is_visible' => true,
            ]);
        }

        foreach ([
            ['Email', 'celinecey9@gmail.com', 'mailto:celinecey9@gmail.com', 'fas fa-envelope'],
            ['LinkedIn', 'linkedin.com/in/marcellina-septya', 'https://linkedin.com/in/marcellina-septya', 'fab fa-linkedin'],
            ['GitHub', 'github.com/Marcellinaseptya', 'https://github.com/Marcellinaseptya', 'fab fa-github'],
            ['WhatsApp', '+62 8195-3971-30354', 'https://wa.me/62895397130354', 'fab fa-whatsapp'],
        ] as $index => [$label, $value, $url, $icon]) {
            SocialLink::updateOrCreate(['label' => $label], [
                'value' => $value,
                'url' => $url,
                'icon_class' => $icon,
                'sort_order' => $index + 1,
                'is_visible' => true,
            ]);
        }

        foreach ([
            'site_title' => 'Portofolio - Backend Developer',
            'site_description' => 'Portofolio Marcellina Septya Safira, Backend Developer & Business Enthusiast.',
            'footer_text' => '© 2025 Portfolio Marcellina Septya Safira.',
        ] as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
