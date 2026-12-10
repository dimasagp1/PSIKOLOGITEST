<?php

return [
    'kraeplin' => [
        'label' => 'Tes Kraepelin',
        'short' => 'Kraeplin',
        'description' => 'Tes penjumlahan berkolom dari bawah ke atas (40 kolom × 60 angka, 30 detik/kolom, batas 20 menit).',
        'duration_minutes' => 20,
        'question_count' => 2360,
        'column_count' => 40,
        'digits_per_column' => 60,
        'pairs_per_column' => 59,
        'seconds_per_column' => 30,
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
    ],

    'papi' => [
        'label' => 'PAPI Kostick',
        'short' => 'PAPI',
        'description' => 'Kuesioner kepribadian (90 pilihan A/B).',
        'duration_minutes' => 30,
        'question_count' => 90,
        'available' => true,
        'auto_assign' => false,
    ],

    'disc' => [
        'label' => 'DISC',
        'short' => 'DISC',
        'description' => 'Kuesioner profil perilaku (24 item).',
        'duration_minutes' => 15,
        'question_count' => 24,
        'available' => true,
        'auto_assign' => false,
    ],
];
