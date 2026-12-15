<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'category' => 'Fiksi',
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'isbn' => '9789793062792',
                'stock' => 10,
                'query' => 'isbn:9789793062792',
            ],
            [
                'category' => 'Fiksi',
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'isbn' => '9789799731234',
                'stock' => 7,
                'query' => 'isbn:9789799731234',
            ],
            [
                'category' => 'Sains & Teknologi',
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'stock' => 5,
                'query' => 'isbn:9780132350884',
            ],
            [
                'category' => 'Pengembangan Diri',
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'isbn' => '9780735211292',
                'stock' => 12,
                'query' => 'isbn:9780735211292',
            ],
            [
                'category' => 'Pengembangan Diri',
                'title' => 'Filosofi Teras',
                'author' => 'Henry Manampiring',
                'isbn' => '9786024125189',
                'stock' => 8,
                'query' => 'isbn:9786024125189',
            ],
            [
                'category' => 'Bisnis & Ekonomi',
                'title' => 'The Psychology of Money',
                'author' => 'Morgan Housel',
                'isbn' => '9780857197689',
                'stock' => 9,
                'query' => 'isbn:9780857197689',
            ],
            [
                'category' => 'Sejarah',
                'title' => 'Sapiens: Riwayat Singkat Umat Manusia',
                'author' => 'Yuval Noah Harari',
                'isbn' => '9786024244163',
                'stock' => 6,
                'query' => 'isbn:9786024244163',
            ],
            [
                'category' => 'Biografi',
                'title' => 'Catatan Seorang Demonstran',
                'author' => 'Soe Hok Gie',
                'isbn' => '9789793210483',
                'stock' => 4,
                'query' => 'isbn:9789793210483',
            ],
            [
                'category' => 'Pendidikan',
                'title' => 'Algoritma dan Pemrograman',
                'author' => 'Rinaldi Munir',
                'isbn' => '9786021514917',
                'stock' => 15,
                'query' => 'isbn:9786021514917',
            ],
            [
                'category' => 'Komik & Novel Grafis',
                'title' => 'Si Juki: Cari Kerja!',
                'author' => 'Faza Meonk',
                'isbn' => '9786022201373',
                'stock' => 11,
                'query' => 'isbn:9786022201373',
            ],
        ];

        foreach ($books as $item) {
            $category = Category::where('name', $item['category'])->first();

            if (!$category) {
                continue;
            }

            $coverUrl = $this->fetchRealCover(
                $item['query'],
                $item['title']
            );

            Book::updateOrCreate(
                ['isbn' => $item['isbn']],
                [
                    'category_id' => $category->id,
                    'title' => $item['title'],
                    'author' => $item['author'],
                    'stock' => $item['stock'],
                    'photo' => $coverUrl,
                ]
            );
        }
    }

    private function fetchRealCover(string $query, string $fallbackTitle): string
    {
        try {
            $response = Http::timeout(10)
                ->get('https://www.googleapis.com/books/v1/volumes', [
                    'q' => $query,
                    'maxResults' => 5,
                ]);

            if ($response->successful()) {
                $books = $response->json('items', []);

                foreach ($books as $book) {
                    $imageLinks = $book['volumeInfo']['imageLinks'] ?? [];

                    $thumbnail = $imageLinks['thumbnail']
                        ?? $imageLinks['smallThumbnail']
                        ?? null;

                    if ($thumbnail) {
                        return str_replace(
                            'http://',
                            'https://',
                            $thumbnail
                        );
                    }
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return 'https://placehold.co/300x450?text=' . urlencode($fallbackTitle);
    }
}
