<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Versi skoring
    |--------------------------------------------------------------------------
    */

    'version' => 'V1.0',
    'norm_group' => 'standar',
    'disclaimer' => '',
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
        'profiles' => [
            'D' => [
                'title' => 'Dominance (D) — Tegas & Berorientasi Target',
                'summary' => 'Cenderung tegas, cepat mengambil keputusan, suka tantangan, dan fokus pada hasil akhir.',
                'strengths' => 'Berani mengambil inisiatif, lugas, mampu memimpin dalam situasi mendesak.',
                'attention' => 'Perlu memperhatikan komunikasi agar tidak terkesan terlalu mendominasi atau terburu-buru.',
            ],
            'I' => [
                'title' => 'Influence (I) — Komunikatif & Persuasif',
                'summary' => 'Antusias, mudah bergaul, ekspresif, dan mampu membangun energi positif di dalam tim.',
                'strengths' => 'Membangun relasi dengan cepat, komunikatif, mampu memotivasi orang lain.',
                'attention' => 'Perlu menjaga fokus pada detail administratif dan tindak lanjut hingga tuntas.',
            ],
            'S' => [
                'title' => 'Steadiness (S) — Stabil, Sabar & Kooperatif',
                'summary' => 'Konsisten, tenang, dapat diandalkan, dan nyaman bekerja dalam lingkungan yang harmonis serta teratur.',
                'strengths' => 'Pendengar yang baik, tekun, loyal terhadap tim, dan menjaga kestabilan kerja.',
                'attention' => 'Perlu dukungan saat menghadapi perubahan mendadak atau situasi konflik terbuka.',
            ],
            'C' => [
                'title' => 'Compliance (C) — Teliti, Analitis & Terstruktur',
                'summary' => 'Mengutamakan ketepatan, standar kualitas, data objektif, serta kepatuhan pada prosedur.',
                'strengths' => 'Sangat cermat, sistematis, menjaga kualitas kerja, dan berpikir analitis.',
                'attention' => 'Perlu menjaga kecepatan keputusan agar tidak terjebak terlalu lama pada detail.',
            ],
        ],
        'interpretation' => 'Posisi Most, Least, dan Change dihitung dari frekuensi pilihan pada rentang skala -8 sampai 8.',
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
        'interpretation' => 'Skor 20 aspek PAPI Kostick (rentang 0-9 per aspek) dengan total Role 45 dan Need 45 bila seluruh 90 soal terjawab.',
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
        'style_descriptions' => [
            'Deserter' => [
                'summary' => 'Cenderung menarik diri dari keterlibatan aktif dan kurang menunjukkan dorongan pada tugas maupun relasi tim.',
                'strengths' => 'Tidak memaksakan kehendak dan menjaga jarak dari konflik.',
                'attention' => 'Memerlukan arahan, target, serta pendampingan agar lebih terlibat dan proaktif.',
            ],
            'Bureaucrat' => [
                'summary' => 'Mengutamakan prosedur, aturan kerja, dan ketertiban sistem dalam menjalankan tanggung jawab.',
                'strengths' => 'Konsisten menjaga kepatuhan SOP, rapi, dan objektif.',
                'attention' => 'Perlu fleksibilitas lebih saat menghadapi situasi yang menuntut adaptasi cepat.',
            ],
            'Missionary' => [
                'summary' => 'Mengutamakan keharmonisan hubungan dan kenyamanan suasana kerja antaranggota tim.',
                'strengths' => 'Ramah, mudah diterima tim, dan peka terhadap kebutuhan rekan kerja.',
                'attention' => 'Perlu ketegasan lebih dalam menegakkan target dan tenggat waktu.',
            ],
            'Developer' => [
                'summary' => 'Berfokus pada pembinaan, kepercayaan, dan pengembangan potensi anggota tim secara efektif.',
                'strengths' => 'Mampu memotivasi, melatih anggota tim, dan menjaga keterlibatan kerja.',
                'attention' => 'Tetap seimbangkan pembinaan tim dengan kecepatan eksekusi tugas mendesak.',
            ],
            'Autocrat' => [
                'summary' => 'Berorientasi kuat pada penyelesaian tugas secara langsung dengan kontrol yang ketat.',
                'strengths' => 'Tegas dalam instruksi dan cepat menggerakkan pekerjaan.',
                'attention' => 'Perlu membangun komunikasi dua arah agar tim tidak merasa tertekan.',
            ],
            'Benevolent Autocrat' => [
                'summary' => 'Tegas dan terarah pada target kerja namun tetap memperhatikan cara penyampaian kepada tim.',
                'strengths' => 'Efektif mencapai target operasional dengan arahan yang jelas.',
                'attention' => 'Dapat memberi ruang delegasi lebih luas agar kemandirian tim berkembang.',
            ],
            'Compromiser' => [
                'summary' => 'Berusaha menyeimbangkan tuntutan target dan hubungan kerja sesuai tekanan situasi.',
                'strengths' => 'Fleksibel dan mampu menjembatani perbedaan di dalam kelompok.',
                'attention' => 'Perlu keteguhan sikap dalam keputusan strategis jangka panjang.',
            ],
            'Executive' => [
                'summary' => 'Memadukan standar kerja tinggi, kepedulian terhadap tim, dan efektivitas pengambilan keputusan.',
                'strengths' => 'Mampu menyelaraskan target organisasi dengan pengembangan orang secara seimbang.',
                'attention' => 'Tetap jaga pendelegasian agar beban koordinasi tidak menumpuk pada diri sendiri.',
            ],
        ],
        'interpretation' => 'Dimensi TO, RO, dan E dihitung dari skor mentah A-H dengan faktor koreksi dan tabel konversi standar; gaya kepemimpinan ditentukan dari ambang skor di atas 2,0.',
    ],

    'kraeplin' => [
        'components' => [
            'panker' => [
                'label' => 'Panker',
                'description' => 'Rata-rata jawaban benar per lajur (skala 0-1).',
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
        'column_components' => [
            'panker' => [
                'label' => 'Panker',
                'description' => 'Rata-rata jawaban benar per kolom (standar 30 detik/kolom, 40 kolom).',
                'higher_is_better' => true,
                'thresholds' => [
                    ['min' => 32.0, 'category' => 'Baik Sekali'],
                    ['min' => 24.0, 'category' => 'Baik'],
                    ['min' => 16.0, 'category' => 'Sedang'],
                    ['min' => 10.0, 'category' => 'Kurang'],
                    ['min' => null, 'category' => 'Kurang Sekali'],
                ],
            ],
            'tianker' => [
                'label' => 'Tianker',
                'description' => 'Total jawaban salah dan terlewat di dalam kolom.',
                'higher_is_better' => false,
                'thresholds' => [
                    ['max' => 12, 'category' => 'Baik Sekali'],
                    ['max' => 28, 'category' => 'Baik'],
                    ['max' => 45, 'category' => 'Sedang'],
                    ['max' => 70, 'category' => 'Kurang'],
                    ['max' => null, 'category' => 'Kurang Sekali'],
                ],
            ],
            'janker' => [
                'label' => 'Janker',
                'description' => 'Deviasi rata-rata jumlah benar antar kolom.',
                'higher_is_better' => false,
                'thresholds' => [
                    ['max' => 2.0, 'category' => 'Baik Sekali'],
                    ['max' => 3.2, 'category' => 'Baik'],
                    ['max' => 4.5, 'category' => 'Sedang'],
                    ['max' => 6.5, 'category' => 'Kurang'],
                    ['max' => null, 'category' => 'Kurang Sekali'],
                ],
            ],
            'hanker' => [
                'label' => 'Hanker',
                'description' => 'Arah tren kurva kerja dari kolom awal ke akhir.',
                'higher_is_better' => true,
                'thresholds' => [
                    ['min' => 3.0, 'category' => 'Baik Sekali'],
                    ['min' => 0.8, 'category' => 'Baik'],
                    ['min' => -1.5, 'category' => 'Sedang'],
                    ['min' => -4.0, 'category' => 'Kurang'],
                    ['min' => null, 'category' => 'Kurang Sekali'],
                ],
            ],
        ],
        'column_components_15s' => [
            'panker' => [
                'label' => 'Panker',
                'description' => 'Rata-rata jawaban benar per kolom (format 15 detik/kolom).',
                'higher_is_better' => true,
                'thresholds' => [
                    ['min' => 16.0, 'category' => 'Baik Sekali'],
                    ['min' => 12.0, 'category' => 'Baik'],
                    ['min' => 8.0, 'category' => 'Sedang'],
                    ['min' => 5.0, 'category' => 'Kurang'],
                    ['min' => null, 'category' => 'Kurang Sekali'],
                ],
            ],
            'tianker' => [
                'label' => 'Tianker',
                'description' => 'Total jawaban salah dan terlewat di dalam kolom.',
                'higher_is_better' => false,
                'thresholds' => [
                    ['max' => 10, 'category' => 'Baik Sekali'],
                    ['max' => 22, 'category' => 'Baik'],
                    ['max' => 36, 'category' => 'Sedang'],
                    ['max' => 55, 'category' => 'Kurang'],
                    ['max' => null, 'category' => 'Kurang Sekali'],
                ],
            ],
            'janker' => [
                'label' => 'Janker',
                'description' => 'Deviasi rata-rata jumlah benar antar kolom.',
                'higher_is_better' => false,
                'thresholds' => [
                    ['max' => 1.5, 'category' => 'Baik Sekali'],
                    ['max' => 2.5, 'category' => 'Baik'],
                    ['max' => 3.5, 'category' => 'Sedang'],
                    ['max' => 5.0, 'category' => 'Kurang'],
                    ['max' => null, 'category' => 'Kurang Sekali'],
                ],
            ],
            'hanker' => [
                'label' => 'Hanker',
                'description' => 'Arah tren kurva kerja dari kolom awal ke akhir.',
                'higher_is_better' => true,
                'thresholds' => [
                    ['min' => 2.0, 'category' => 'Baik Sekali'],
                    ['min' => 0.5, 'category' => 'Baik'],
                    ['min' => -1.0, 'category' => 'Sedang'],
                    ['min' => -3.0, 'category' => 'Kurang'],
                    ['min' => null, 'category' => 'Kurang Sekali'],
                ],
            ],
        ],
        'interpretation' => 'Empat komponen Kraepelin (Panker, Tianker, Janker, dan Hanker) dihitung secara terpisah pada masing-masing dimensi.',
    ],

];
