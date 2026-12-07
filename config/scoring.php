<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Versi skoring
    |--------------------------------------------------------------------------
    |
    | Seluruh kunci, norma, dan teks interpretasi di bawah ini adalah data
    | DUMMY untuk pengembangan. Jangan dipakai sebagai dasar keputusan seleksi.
    |
    */

    'version' => 'DUMMY-1',
    'norm_group' => 'sma_ipa',
    'disclaimer' => 'DATA DUMMY, bukan hasil asesmen',
    'completed_label' => 'Tes selesai',

    'disc' => [
        'traits' => [
            'D' => 'Dominance',
            'I' => 'Influence',
            'S' => 'Steadiness',
            'C' => 'Compliance',
        ],
        'scale' => [
            'min' => -8,
            'max' => 8,
        ],
        'interpretation' => 'Posisi Most, Least, dan Change dihitung linear dari frekuensi pilihan dengan konversi DUMMY-1. Rentang posisi -8 sampai 8. Belum memakai tabel norma grafik resmi.',
    ],

    'papi' => [
        'role' => [
            'G' => 'Pekerja keras',
            'L' => 'Peran pemimpin',
            'I' => 'Membuat keputusan',
            'T' => 'Sibuk',
            'V' => 'Semangat',
            'S' => 'Hubungan sosial',
            'R' => 'Teoritis',
            'D' => 'Detail',
            'C' => 'Teratur',
            'E' => 'Kendali emosi',
        ],
        'need' => [
            'N' => 'Menyelesaikan tugas',
            'A' => 'Berprestasi',
            'P' => 'Mengatur orang',
            'X' => 'Diperhatikan',
            'B' => 'Diterima kelompok',
            'O' => 'Kedekatan',
            'Z' => 'Perubahan',
            'K' => 'Agresif',
            'F' => 'Mendukung atasan',
            'W' => 'Aturan dan pengawasan',
        ],
        'role_total' => 45,
        'need_total' => 45,
        'max_aspect' => 9,
        'interpretation' => 'Skor mentah 20 aspek PAPI Kostick dihitung dari kunci DUMMY-1. Setiap aspek 0-9, total Role 45 dan total Need 45 bila seluruh 90 soal terjawab. Pemetaan aspek pada seeder bersifat dummy dan belum mengikuti kunci resmi.',
    ],

    'msdt' => [
        'correction' => [1, 2, 1, 0, 3, -1, 0, -4],
        'letters' => ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'],
        'conversion' => [
            ['max' => 29, 'score' => 0.0],
            ['min' => 30, 'max' => 31, 'score' => 0.6],
            ['min' => 32, 'max' => 32, 'score' => 1.2],
            ['min' => 33, 'max' => 33, 'score' => 1.8],
            ['min' => 34, 'max' => 34, 'score' => 2.4],
            ['min' => 35, 'max' => 35, 'score' => 3.0],
            ['min' => 36, 'max' => 37, 'score' => 3.6],
            ['min' => 38, 'max' => null, 'score' => 4.0],
        ],
        'high_threshold' => 2.0,
        'styles' => [
            'R-R-R' => 'Deserter',
            'R-R-T' => 'Bureaucrat',
            'R-T-R' => 'Missionary',
            'R-T-T' => 'Developer',
            'T-R-R' => 'Autocrat',
            'T-R-T' => 'Benevolent Autocrat',
            'T-T-R' => 'Compromiser',
            'T-T-T' => 'Executive',
        ],
        'interpretation' => 'TO, RO, dan E dihitung dari skor mentah A-H memakai koreksi dan tabel konversi DUMMY-1. Gaya kepemimpinan ditentukan dari ambang skor di atas 2. Belum diverifikasi terhadap manual MSDT.',
    ],

    'kraeplin' => [
        'components' => [
            'panker' => [
                'label' => 'Panker',
                'description' => 'Rata-rata jawaban benar per lajur (skala aplikasi 0-1).',
                'higher_is_better' => true,
                'thresholds' => [
                    ['min' => 0.80, 'category' => 'Baik Sekali'],
                    ['min' => 0.64, 'category' => 'Baik'],
                    ['min' => 0.48, 'category' => 'Sedang'],
                    ['min' => 0.32, 'category' => 'Kurang'],
                    ['min' => null, 'category' => 'Kurang Sekali'],
                ],
            ],
            'tianker' => [
                'label' => 'Tianker',
                'description' => 'Jumlah jawaban salah ditambah soal terlewat.',
                'higher_is_better' => false,
                'thresholds' => [
                    ['max' => 10, 'category' => 'Baik Sekali'],
                    ['max' => 18, 'category' => 'Baik'],
                    ['max' => 26, 'category' => 'Sedang'],
                    ['max' => 34, 'category' => 'Kurang'],
                    ['max' => null, 'category' => 'Kurang Sekali'],
                ],
            ],
            'janker' => [
                'label' => 'Janker',
                'description' => 'Average deviation jawaban benar per lajur.',
                'higher_is_better' => false,
                'thresholds' => [
                    ['max' => 0.20, 'category' => 'Baik Sekali'],
                    ['max' => 0.28, 'category' => 'Baik'],
                    ['max' => 0.36, 'category' => 'Sedang'],
                    ['max' => 0.44, 'category' => 'Kurang'],
                    ['max' => null, 'category' => 'Kurang Sekali'],
                ],
            ],
            'hanker' => [
                'label' => 'Hanker',
                'description' => 'Kemiringan tren jawaban benar (50 x slope).',
                'higher_is_better' => true,
                'thresholds' => [
                    ['min' => 0.20, 'category' => 'Baik Sekali'],
                    ['min' => 0.10, 'category' => 'Baik'],
                    ['min' => 0.00, 'category' => 'Sedang'],
                    ['min' => -0.10, 'category' => 'Kurang'],
                    ['min' => null, 'category' => 'Kurang Sekali'],
                ],
            ],
        ],
        'interpretation' => 'Empat komponen Kraepelin dihitung terpisah memakai rumus DUMMY-1 pada skala aplikasi (satu jawaban benar/salah per lajur). Ambang kategori disusun khusus untuk skala ini dan tidak sama dengan norma Kraepelin resmi. Tidak ada nilai gabungan.',
    ],

];
