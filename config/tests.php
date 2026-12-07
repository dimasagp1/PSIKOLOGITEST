<?php

return [
    'kraeplin' => [
        'label' => 'Tes Kraepelin',
        'short' => 'Kraeplin',
        'description' => 'Tes penjumlahan 50 soal dengan batas waktu 12 menit.',
        'duration_minutes' => 12,
        'question_count' => 50,
        'available' => true,
        'auto_assign' => true,
    ],

    'msdt' => [
        'label' => 'MSDT',
        'short' => 'MSDT',
        'description' => 'Kuesioner gaya kepemimpinan (64 pilihan A/B).',
        'duration_minutes' => 30,
        'question_count' => 64,
        'available' => true,
        'auto_assign' => false,
        'note' => 'Jawaban disimpan mentah; kunci skoring belum tersedia.',
    ],

    'papi' => [
        'label' => 'PAPI Kostick',
        'short' => 'PAPI',
        'description' => 'Kuesioner kepribadian (90 pilihan A/B).',
        'duration_minutes' => 30,
        'question_count' => 90,
        'available' => true,
        'auto_assign' => false,
        'note' => 'Perhitungan mengikuti referensi; norma belum tervalidasi.',
    ],

    'disc' => [
        'label' => 'DISC',
        'short' => 'DISC',
        'description' => 'Kuesioner profil perilaku (24 item).',
        'duration_minutes' => 15,
        'question_count' => 24,
        'available' => true,
        'auto_assign' => false,
        'note' => 'Perhitungan mengikuti referensi; norma belum tervalidasi.',
    ],
];
