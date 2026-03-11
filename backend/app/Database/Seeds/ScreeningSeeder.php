<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ScreeningSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // Results Categories
        $results = [
            [
                'category' => 'Rendah',
                'min_score' => 0,
                'max_score' => 5,
                'description' => 'Tingkat kecanduan Anda berada pada kategori rendah. Hal ini menunjukkan bahwa penggunaan pornografi Anda masih dalam batas yang terkontrol atau Anda jarang terpapar.',
                'recommendation' => 'Pertahankan kebiasaan positif Anda. Tetap waspada terhadap pemicu dan habiskan waktu dengan aktivitas yang lebih produktif dan bermanfaat.'
            ],
            [
                'category' => 'Sedang',
                'min_score' => 6,
                'max_score' => 10,
                'description' => 'Tingkat kecanduan Anda berada pada kategori sedang. Anda mulai menunjukkan tanda-tanda ketergantungan yang dapat berdampak pada kesehatan mental dan produktivitas Anda.',
                'recommendation' => 'Mulailah untuk mengurangi frekuensi menonton pornografi. Cari dukungan dari teman dekat atau konselor jika merasa sulit. Ganti kebiasaan ini dengan hobi baru yang menyehatkan.'
            ],
            [
                'category' => 'Tinggi',
                'min_score' => 11,
                'max_score' => 20,
                'description' => 'Tingkat kecanduan Anda berada pada kategori tinggi. Kondisi ini kemungkinan besar sudah mengganggu fungsi kehidupan sehari-hari, hubungan sosial, dan persepsi Anda terhadap realitas.',
                'recommendation' => 'Sangat disarankan untuk mencari bantuan profesional (psikolog atau psikiater). Jangan menunda untuk mendapatkan bimbingan agar dapat pulih dari ketergantungan ini.'
            ]
        ];
        $db->table('results')->insertBatch($results);

        // Questions and Options
        $questionsData = [
            [
                'question_text' => 'Seberapa sering Anda mengakses konten pornografi dalam seminggu terakhir?',
                'options' => [
                    ['option_text' => 'Tidak pernah', 'weight' => 0],
                    ['option_text' => '1 - 2 kali', 'weight' => 1],
                    ['option_text' => '3 - 5 kali', 'weight' => 2],
                    ['option_text' => 'Hampir setiap hari', 'weight' => 3],
                ]
            ],
            [
                'question_text' => 'Apakah Anda merasa sulit untuk berhenti menonton pornografi meskipun sudah berniat?',
                'options' => [
                    ['option_text' => 'Tidak pernah merasa sulit', 'weight' => 0],
                    ['option_text' => 'Kadang-kadang merasa sulit', 'weight' => 1],
                    ['option_text' => 'Sering merasa sulit', 'weight' => 2],
                    ['option_text' => 'Sangat sulit terkendali', 'weight' => 3],
                ]
            ],
            [
                'question_text' => 'Apakah menonton pornografi mulai mengganggu aktivitas harian atau produktivitas Anda?',
                'options' => [
                    ['option_text' => 'Tidak mengganggu sama sekali', 'weight' => 0],
                    ['option_text' => 'Sedikit mengganggu', 'weight' => 1],
                    ['option_text' => 'Cukup mengganggu fokus', 'weight' => 2],
                    ['option_text' => 'Sangat mengganggu tanggung jawab saya', 'weight' => 3],
                ]
            ],
            [
                'question_text' => 'Apakah Anda merasa perlu menonton materi yang "lebih ekstrem" atau durasi lebih lama untuk merasa puas?',
                'options' => [
                    ['option_text' => 'Tidak sama sekali', 'weight' => 0],
                    ['option_text' => 'Kadang-kadang merasa perlu durasi lebih lama', 'weight' => 1],
                    ['option_text' => 'Ya, saya rasa standar saya meningkat', 'weight' => 2],
                    ['option_text' => 'Ya, sangat signifikan peningkatannya', 'weight' => 3],
                ]
            ],
            [
                'question_text' => 'Apakah Anda merasa cemas, gelisah, atau marah ketika Anda tidak bisa mengakses pornografi?',
                'options' => [
                    ['option_text' => 'Tidak pernah', 'weight' => 0],
                    ['option_text' => 'Sedikit gelisah', 'weight' => 1],
                    ['option_text' => 'Cukup terganggu emosinya', 'weight' => 2],
                    ['option_text' => 'Sangat cemas dan emosional', 'weight' => 3],
                ]
            ]
        ];

        foreach ($questionsData as $q) {
            $questionId = $db->table('questions')->insert(['question_text' => $q['question_text'], 'created_at' => date('Y-m-d H:i:s')]);
            $questionId = $db->insertID();
            
            $options = array_map(function($opt) use ($questionId) {
                $opt['question_id'] = $questionId;
                return $opt;
            }, $q['options']);
            
            $db->table('options')->insertBatch($options);
        }
    }
}
