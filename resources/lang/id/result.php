<?php

return [
    'eyebrow' => 'Ringkasan Skrining Awal',
    'heading' => 'Gambaran Pola Gejala Anda',
    'probability_label' => 'Estimasi Probabilitas Model',
    'zone_prefix' => 'Zona Indikasi',
    'ask_ai_cta' => 'Tanya AI tentang hasil ini',
    'retake_cta' => 'Ulangi Pemeriksaan',
    'privacy_badge' => 'Hasil ini hanya tampil di layar Anda dan tidak disimpan.',
    'disclaimer_title' => 'Penting untuk Diketahui',
    'disclaimer' => 'Hasil ini berasal dari model skrining awal berbasis gejala mandiri, BUKAN diagnosis medis. Hanya dokter yang dapat menegakkan diagnosis PCOS melalui wawancara klinis, pemeriksaan hormon, dan USG.',

    'zones' => [
        'low' => [
            'badge' => 'Risiko Rendah',
            'title' => 'Indikasi Risiko Rendah',
            'summary' => 'Berdasarkan pola gejala yang Anda sampaikan, profil Anda saat ini berada pada zona risiko rendah terhadap pola PCOS di dalam model. Ini kabar yang menenangkan, namun tubuh tetap perlu dirawat dengan penuh perhatian.',
            'steps' => [
                'Pertahankan pola tidur cukup, gizi seimbang rendah gula tambahan, dan gerak tubuh teratur.',
                'Terus catat tanggal siklus haid Anda setiap bulan agar perubahan pola mudah dikenali.',
                'Bila di kemudian hari siklus berubah tidak teratur atau muncul keluhan baru, jangan ragu berkonsultasi ke dokter.',
            ],
        ],
        'uncertain' => [
            'badge' => 'Perlu Pemeriksaan Lebih Lanjut',
            'title' => 'Hasil Belum Pasti — Disarankan Periksa ke Dokter',
            'summary' => 'Sebagian gejala yang Anda rasakan memiliki irisan dengan pola PCOS, namun belum cukup tegas untuk ditarik ke satu sisi. Zona tengah ini sengaja dirancang agar kondisi yang meragukan tidak dipaksa menjadi sekadar "ya" atau "tidak".',
            'steps' => [
                'Jadwalkan konsultasi santai dengan dokter kandungan (Sp.OG) atau dokter umum untuk evaluasi menyeluruh.',
                'Bawa catatan siklus haid 3–6 bulan terakhir serta daftar gejala yang paling sering Anda rasakan.',
                'Mulai langkah kecil hidup sehat dari sekarang tanpa mengonsumsi obat atau suplemen hormon tanpa anjuran dokter.',
            ],
        ],
        'high' => [
            'badge' => 'Risiko Tinggi',
            'title' => 'Indikasi Risiko Tinggi — Segera Konsultasi ke Dokter',
            'summary' => 'Pola gejala yang Anda alami menunjukkan kemiripan kuat dengan profil responden PCOS pada data penelitian. Hasil ini bukan vonis dan PCOS sangat bisa dikelola dengan baik bersama tenaga medis yang tepat.',
            'steps' => [
                'Sebaiknya segera buat janji konsultasi dengan dokter spesialis kandungan (Sp.OG) atau endokrinologi.',
                'Dokter dapat melakukan pemeriksaan lanjutan yang akurat (seperti USG dan profil hormon sesuai kriteria Rotterdam).',
                'Tetap tenang: penanganan dini lewat pendampingan medis dan penyesuaian gaya hidup sangat membantu menjaga kualitas hidup.',
            ],
        ],
    ],
];
