<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Fiksi',
                'description' => 'Buku cerita rekaan seperti novel, cerpen, fantasi, dan fiksi ilmiah.',
            ],
            [
                'name' => 'Non-Fiksi',
                'description' => 'Buku berdasarkan fakta, kejadian nyata, dan informasi edukatif.',
            ],
            [
                'name' => 'Sains & Teknologi',
                'description' => 'Buku mengenai ilmu pengetahuan alam, komputer, pemrograman, dan inovasi teknologi.',
            ],
            [
                'name' => 'Sejarah',
                'description' => 'Buku yang membahas peristiwa masa lalu, peradaban, dan tokoh bersejarah.',
            ],
            [
                'name' => 'Biografi',
                'description' => 'Kisah perjalanan hidup tokoh-tokoh inspiratif dari berbagai bidang.',
            ],
            [
                'name' => 'Bisnis & Ekonomi',
                'description' => 'Buku seputar manajemen, keuangan, investasi, dan kewirausahaan.',
            ],
            [
                'name' => 'Pendidikan',
                'description' => 'Buku pelajaran, referensi akademik, dan materi penunjang belajar.',
            ],
            [
                'name' => 'Pengembangan Diri',
                'description' => 'Buku motivasi, produktivitas, psikologi populer, dan peningkatan keterampilan diri.',
            ],
            [
                'name' => 'Komik & Novel Grafis',
                'description' => 'Cerita bergambar mulai dari komik lokal, manga, hingga novel grafis.',
            ],
            [
                'name' => 'Agama',
                'description' => 'Buku kajian keagamaan, spiritualitas, dan pedoman ibadah.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
