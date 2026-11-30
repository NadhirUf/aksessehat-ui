<?php

namespace Database\Seeders;

use App\Models\PhraseTemplate;
use Illuminate\Database\Seeder;

class PhraseTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $phrases = [
            'keluhan' => [
                'Saya merasa nyeri di bagian ini.',
                'Rasa sakitnya sangat berat.',
                'Saya merasa pusing.',
                'Saya sulit bernapas.',
                'Saya mual dan ingin muntah.',
            ],
            'alergi' => [
                'Saya punya alergi obat.',
                'Saya punya alergi makanan.',
            ],
            'obat' => [
                'Obat ini untuk apa?',
                'Berapa kali sehari saya harus minum obat ini?',
                'Apakah obat ini diminum sebelum atau sesudah makan?',
            ],
            'pemahaman' => [
                'Saya belum mengerti, tolong jelaskan dengan tulisan.',
                'Tolong bicara lebih pelan.',
                'Tolong ulangi.',
            ],
            'bantuan' => [
                'Saya membutuhkan juru bahasa isyarat.',
                'Saya membutuhkan pendamping.',
            ],
        ];

        foreach ($phrases as $category => $texts) {
            foreach ($texts as $text) {
                PhraseTemplate::firstOrCreate(
                    ['category' => $category, 'text' => $text],
                    ['is_active' => true]
                );
            }
        }
    }
}