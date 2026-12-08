<?php

return [
    'hero' => [
        'eyebrow' => 'Riset Machine Learning & Kesehatan Reproduksi',
        'title_before' => 'Memahami',
        'title_accent' => 'Siklus',
        'title_after' => 'dan Mengenali PCOS Lebih Dini lewat Data',
        'subtitle' => 'Pendekatan skrining awal non-invasif berbasis machine learning—cukup dari sinyal harian tubuh Anda, tanpa perlu menunggu hasil laboratorium.',
        'intro' => 'Polycystic Ovary Syndrome (PCOS) adalah kondisi ketidakseimbangan hormon yang memengaruhi sekitar 1 dari 10 perempuan usia reproduktif. Karena gejalanya beragam dan sering dianggap keluhan haid biasa, banyak kasus baru terdeteksi bertahun-tahun kemudian.',
        'cta_primary' => 'Mulai Periksa Sekarang',
        'cta_secondary' => 'Pelajari Metodologi',
        'stats_aria' => 'Ringkasan metrik model penelitian',
        'stat_rows_label' => 'Data Bersih Teranalisis',
        'stat_rows_unit' => 'responden',
        'stat_rows_fallback' => 'Tervalidasi',
        'stat_model_label' => 'Arsitektur Model Final',
        'stat_model_fallback' => 'Ensemble Terpadu',
        'stat_auc_label' => 'ROC-AUC / Akurasi Uji',
        'stat_auc_sub' => 'Akurasi uji :acc%',
        'stat_offline_note' => 'Menghubungkan ke layanan model...',
    ],

    'viewer3d' => [
        'placard_kicker' => 'Instalasi Visual Interaktif · 360°',
        'placard_title' => 'Anatomi Rahim: Ovarium Normal vs Ovarium Polikistik (PCOS)',
        'placard_caption' => 'Perbandingan 3D rahim (uterus), saluran tuba falopi, ovarium normal berpermukaan halus di sisi kiri, serta ovarium polikistik dengan banyak folikel kecil menonjol di sisi kanan.',
        'disclaimer' => 'Ilustrasi edukatif, bukan citra medis',
        'hint_drag' => 'Sentuh atau geser ke segala arah (360°) · Gulir untuk memperbesar',
        'reset_btn' => 'Reset tampilan',
        'fullscreen_btn' => 'Layar penuh',
        'exit_fullscreen_btn' => 'Keluar layar penuh',
        'fallback_alt' => 'Ilustrasi anatomi rahim dengan perbandingan ovarium normal dan ovarium polikistik',
        'fallback_note' => 'Perangkat Anda menampilkan mode ilustrasi statis (WebGL tidak aktif).',
        'hotspots' => [
            [
                'id' => 'follicles',
                'label' => 'Ovarium Polikistik / PCOS (Kanan)',
                'detail' => 'Ovarium tampak sedikit membesar dengan banyak folikel kecil menonjol di permukaan korteks karena pematangan sel telur terhenti akibat ketidakseimbangan sinyal hormon.',
            ],
            [
                'id' => 'stroma',
                'label' => 'Rahim (Uterus) & Tuba Falopi',
                'detail' => 'Penampang rongga endometrium rahim, leher rahim, serta saluran tuba falopi. Ovulasi yang tidak teratur pada PCOS memengaruhi jadwal peluruhan dinding rahim (haid).',
            ],
            [
                'id' => 'hormone_signal',
                'label' => 'Pembanding: Ovarium Normal (Kiri)',
                'detail' => 'Ovarium berukuran normal dengan permukaan korteks halus, tempat satu folikel dominan matang dan melepaskan sel telur secara teratur setiap siklus.',
            ],
        ],
    ],

    'learn' => [
        'eyebrow' => 'Kenali Sinyal Tubuh',
        'title' => 'Apa Itu PCOS & Bagaimana Mengenali Tandanya?',
        'lead' => 'PCOS bukan sekadar soal siklus bulanan, melainkan interaksi halus antara hormon reproduksi dan metabolisme tubuh. Gejala tiap perempuan bisa berbeda—ada yang ringan, ada pula yang terasa jelas dalam keseharian.',

        'symptoms_title' => 'Tanda & Gejala yang Perlu Diperhatikan',
        'symptoms_subtitle' => 'Tujuh sinyal umum yang kerap muncul pada usia reproduktif:',
        'symptoms' => [
            [
                'code' => '01',
                'title' => 'Siklus Haid Tidak Teratur atau Jarang',
                'desc' => 'Jarak antar haid memanjang (lebih dari 35 hari), datang kurang dari 8–9 kali setahun, atau berhenti beberapa bulan karena ovulasi tidak terjadi rutin.',
            ],
            [
                'code' => '02',
                'title' => 'Rambut Berlebih di Wajah & Tubuh',
                'desc' => 'Pertumbuhan rambut lebih tebal di area seperti atas bibir, dagu, dada, atau perut (hirsutisme) sebagai respons terhadap tingginya hormon androgen.',
            ],
            [
                'code' => '03',
                'title' => 'Jerawat Membandel & Kulit Berminyak',
                'desc' => 'Jerawat yang sering kambuh terutama di area rahang, dagu, atau menjelang siklus haid dan cenderung sulit reda dengan perawatan biasa.',
            ],
            [
                'code' => '04',
                'title' => 'Berat Badan Mudah Naik & Sulit Turun',
                'desc' => 'Kenaikan berat badan tanpa perubahan makan mencolok atau rasa sulit menurunkan berat badan yang sering berkaitan dengan sensitivitas insulin.',
            ],
            [
                'code' => '05',
                'title' => 'Penggelapan Kulit di Area Lipatan',
                'desc' => 'Bercak kulit tampak lebih gelap dan agak tebal seperti beludru di lipatan belakang leher, ketiak, atau sela paha (acanthosis nigricans).',
            ],
            [
                'code' => '06',
                'title' => 'Rambut Kepala Rontok atau Menipis',
                'desc' => 'Helaian rambut terasa lebih mudah rontok atau tampak menipis di bagian puncak kepala akibat pengaruh keseimbangan hormon.',
            ],
            [
                'code' => '07',
                'title' => 'Tantangan Kesuburan (Sulit Hamil)',
                'desc' => 'Karena pelepasan sel telur (ovulasi) jarang atau tidak terjadwal pasti, perencanaan kehamilan kadang memerlukan pendampingan dokter.',
            ],
        ],

        'rotterdam' => [
            'badge' => 'Standar Diagnosis Klinis',
            'title' => 'Mengenal Kriteria Rotterdam',
            'intro' => 'Dalam praktik medis, diagnosis PCOS TIDAK ditegakkan hanya dari kuesioner mandiri. Dokter umumnya mengacu pada Kriteria Rotterdam, yaitu ditemukannya minimal 2 dari 3 kondisi berikut setelah penyebab hormonal lain disingkirkan:',
            'pillars' => [
                [
                    'num' => 'I',
                    'title' => 'Gangguan Ovulasi / Siklus',
                    'desc' => 'Siklus menstruasi yang jarang (oligomenorea) atau tidak terjadi ovulasi secara teratur (anovulasi).',
                ],
                [
                    'num' => 'II',
                    'title' => 'Tanda Kelebihan Androgen',
                    'desc' => 'Terlihat secara fisik (rambut berlebih, jerawat hormonal) dan/atau terbukti lewat pemeriksaan darah laboratorium.',
                ],
                [
                    'num' => 'III',
                    'title' => 'Gambaran Ovarium Polikistik pada USG',
                    'desc' => 'Pemeriksaan USG oleh dokter menunjukkan banyak folikel kecil di tepi ovarium atau peningkatan volume ovarium.',
                ],
            ],
            'note' => 'Hanya dokter yang dapat menilai ketiga kriteria ini secara utuh dan memberikan diagnosis resmi.',
        ],

        'actions_title' => 'Langkah Bijak yang Sebaiknya Dilakukan',
        'actions_subtitle' => 'Hal nyata yang bisa Anda mulai untuk merawat keseimbangan hormon:',
        'actions' => [
            [
                'title' => 'Konsultasi ke Dokter Kandungan / Endokrin',
                'desc' => 'Temui dokter Sp.OG atau spesialis penyakit dalam konsultan endokrin untuk diskusi terarah sesuai kondisi tubuh Anda.',
            ],
            [
                'title' => 'Jalani Pemeriksaan Hormon & USG Bila Dianjurkan',
                'desc' => 'Pemeriksaan profil hormon, gula darah, dan USG membantu dokter memetakan akar keluhan secara objektif.',
            ],
            [
                'title' => 'Pola Makan Seimbang Rendah Gula Olahan',
                'desc' => 'Utamakan serat, sayur, protein utuh, serta karbohidrat kompleks untuk menjaga kestabilan gula darah dan kerja insulin.',
            ],
            [
                'title' => 'Olahraga Teratur yang Menyenangkan',
                'desc' => 'Kombinasi jalan cepat, senam, bersepeda, atau latihan kekuatan ringan 150 menit per minggu membantu sensitivitas insulin.',
            ],
            [
                'title' => 'Jaga Kualitas & Kecukupan Tidur',
                'desc' => 'Tidur teratur 7–8 jam setiap malam berperan besar menenangkan hormon stres (kortisol) dan ritme metabolisme.',
            ],
            [
                'title' => 'Kelola Stres secara Perlahan',
                'desc' => 'Luangkan jeda napas dalam, menulis jurnal, atau aktivitas menenangkan karena stres kronis dapat mengacaukan sinyal siklus haid.',
            ],
            [
                'title' => 'Hindari Obat / Suplemen Tanpa Anjuran Dokter',
                'desc' => 'Jangan mengonsumsi obat pelancar haid, terapi hormon, atau suplemen dosis tinggi sendiri tanpa pengawasan medis.',
            ],
            [
                'title' => 'Catat Siklus Haid secara Rutin',
                'desc' => 'Simpan tanggal mulai-selesai haid dan keluhan penyerta di buku atau ponsel sebagai bekal berharga saat berkunjung ke dokter.',
            ],
        ],
    ],

    'closing' => [
        'eyebrow' => 'Pesan Hidup Sehat',
        'quote' => '“Tubuh Anda tidak sedang melawan Anda—ia sedang berbicara lewat ritme kecilnya. Tidur yang cukup, sepiring makanan utuh, langkah kaki rutin, dan keberanian memeriksakan diri ke dokter adalah bentuk kasih sayang paling nyata bagi masa depan Anda.”',
        'pillars' => [
            [
                'title' => 'Tidur & Pulih',
                'text' => 'Beri tubuh jam istirahat yang konsisten agar regulasi hormon kembali selaras setiap malam.',
            ],
            [
                'title' => 'Gizi & Gerak',
                'text' => 'Kurangi minuman manis berlebih, pilih pangan bergizi seimbang, dan gerakkan tubuh dengan konsisten tanpa menyiksa diri.',
            ],
            [
                'title' => 'Tenang & Periksa Dini',
                'text' => 'Kelola beban pikiran dan jangan menunda ke dokter bila siklus atau tubuh memberi sinyal yang berbeda.',
            ],
        ],
        'encouragement' => 'Apa pun hasil skrining Anda hari ini, Anda tidak sendirian. Mengenali sinyal tubuh lebih awal adalah langkah berani yang patut Anda banggakan—selangkah demi selangkah, kesehatan Anda selalu layak diperjuangkan.',
    ],
];
