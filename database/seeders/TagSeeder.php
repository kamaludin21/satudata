<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            'Ekonomi dan Industri',
            'Lingkungan dan Sumber Daya Alam',
            'Budaya dan Agama',
            'Perlindungan Sosial dan Kesehatan',
            'Pembangunan Daerah',
            'Pendidikan dan Tenaga Kerja',
            'Pemerintahan Umum',
            'Pendukung Umum',
            'Ketertiban Umum dan Keselamatan',
        ];

        foreach ($tags as $tag) {
            Tag::updateOrCreate(
                [
                    'slug' => Str::slug($tag),
                ],
                [
                    'name' => $tag,
                ]
            );
        }
    }
}
