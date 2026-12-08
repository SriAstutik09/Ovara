<?php

return [
    'eyebrow' => 'Skrining Awal Mandiri',
    'title' => 'Periksa Pola Gejala Anda',
    'subtitle' => 'Jawab pertanyaan singkat berikut berdasarkan kondisi keseharian Anda—tanpa perlu hasil tes darah atau USG. Seluruh variabel diambil langsung dari model penelitian.',
    'step_counter' => 'Langkah :current dari :total',
    'pearl_progress_aria' => 'Progres pengisian langkah skrining',
    'btn_next' => 'Lanjut',
    'btn_prev' => 'Kembali',
    'btn_submit' => 'Lihat Hasil Skrining',
    'btn_submitting' => 'Menghitung estimasi...',
    'keyboard_hint' => 'Tip: gunakan tombol angka atau panah & Enter untuk berpindah cepat.',
    'exceeds_limit_warning' => 'Perhatian: jumlah fitur pada metadata model melebihi batas 12 langkah form singkat. Model tidak dipangkas; mohon tinjau kembali metadata model.',
    'unavailable_title' => 'Layanan Model Belum Terhubung',
    'unavailable_desc' => 'Form skrining membutuhkan koneksi ke layanan FastAPI ML untuk memuat daftar fitur resmi model. Pastikan layanan Python berjalan di port 8001 lalu muat ulang halaman.',

    'groups' => [
        'body' => 'Tubuh Anda',
        'cycle' => 'Siklus Haid',
        'physical' => 'Tanda Fisik',
        'lifestyle' => 'Kebiasaan Harian',
    ],

    'body' => [
        'weight_label' => 'Berat badan (kg)',
        'weight_placeholder' => 'Contoh: 58',
        'weight_unit' => 'kg',
        'height_label' => 'Tinggi badan (cm)',
        'height_placeholder' => 'Contoh: 158',
        'height_unit' => 'cm',
        'bmi_preview_label' => 'Indeks Massa Tubuh (BMI) otomatis',
        'bmi_waiting' => 'Isi berat (25–200 kg) & tinggi (120–220 cm)',
        'bmi_categories' => [
            'underweight' => 'Berat badan kurang',
            'normal' => 'Rentang normal',
            'overweight' => 'Berat badan berlebih',
            'obese' => 'Obesitas',
        ],
    ],

    'common_options' => [
        'Yes' => 'Ya',
        'No' => 'Tidak',
        'May be' => 'Mungkin',
        'Sometimes' => 'Kadang',
    ],

    'fields' => [
        'BMI' => [
            'question' => 'Berapa berat dan tinggi badan Anda saat ini?',
            'help' => 'BMI akan dihitung otomatis dari berat (kg) dan tinggi badan (cm) Anda.',
        ],
        'Diagnosis_age' => [
            // TODO: Cek definisi rentang usia angka Youth / Young adult / Adult di halaman dataset Kaggle (mdabdulkaium/pcos-dataset) sebelum mencantumkan angka usia.
            'question' => 'Termasuk kelompok usia mana Anda saat ini?',
            'help' => 'Pilih tahap kelompok usia yang paling menggambarkan Anda saat ini.',
        ],
        'Period_type' => [
            'question' => 'Bagaimana keteraturan siklus haid Anda biasanya?',
            'help' => 'Siklus tidak teratur misalnya jarak antar haid sering berubah jauh, melompat bulan, atau sangat jarang datang.',
        ],
        'Gain_weight' => [
            'question' => 'Apakah berat badan Anda naik tanpa sebab jelas atau terasa sangat sulit turun?',
            'help' => 'Pilih "Mungkin" bila Anda merasa ada kecenderungan naik perlahan walau pola makan biasa saja.',
        ],
        'Overweight' => [
            'question' => 'Apakah Anda merasa memiliki berat badan berlebih?',
            'help' => 'Berdasarkan pengamatan pribadi terhadap proporsi tubuh Anda sehari-hari.',
        ],
        'Excess_facial_hair' => [
            'question' => 'Apakah tumbuh rambut yang tampak tebal/kasar di area wajah (seperti atas bibir atau dagu)?',
            'help' => 'Rambut halus tipis normal tidak termasuk; perhatikan bila helaian tampak lebih gelap dan tebal.',
        ],
        'Excess_body_hair' => [
            'question' => 'Apakah tumbuh rambut tebal berlebih di area tubuh (seperti dada, perut bawah, atau punggung)?',
            'help' => 'Pertumbuhan rambut berpola lebih lebat dari biasanya pada perempuan.',
        ],
        'Dark_area' => [
            'question' => 'Apakah ada area kulit yang tampak menggelap di lipatan (seperti belakang leher atau ketiak)?',
            'help' => 'Biasanya tampak seperti bayangan kecokelatan agak tebal yang tidak hilang walau dibersihkan.',
        ],
        'Pimple_face' => [
            'question' => 'Apakah Anda sering mengalami jerawat di wajah?',
            'help' => 'Jerawat yang muncul berulang, bukan hanya satu-dua bintik sesekali.',
        ],
        'Hormonal_acne_face' => [
            'question' => 'Apakah jerawat kerap muncul menjelang haid atau memusat di area dagu dan garis rahang?',
            'help' => 'Pola jerawat di sepertiga bawah wajah yang mengikuti siklus bulanan sering berkaitan dengan fluktuasi hormon.',
        ],
        'Losing_hair' => [
            'question' => 'Apakah rambut kepala Anda sering rontok berlebih atau tampak menipis?',
            'help' => 'Misalnya helaian rontok jauh lebih banyak saat menyisir/keramas atau belahan rambut tampak melebar.',
        ],
        'Fast_food' => [
            'question' => 'Pola makan: apakah Anda rutin mengonsumsi makanan cepat saji atau tinggi olahan?',
            'help' => 'Termasuk gorengan kemasan, makanan siap saji, atau camilan tinggi gula/tepung beberapa kali seminggu.',
        ],
        'Blood_pressure' => [
            'question' => 'Bagaimana tekanan darah Anda yang biasa bila pernah mengukur?',
            'help' => 'Bila jarang mengukur namun tidak pernah dinyatakan darah tinggi/rendah, Anda dapat memilih Normal.',
        ],
        'Ex_pain_abdominal' => [
            'question' => 'Apakah Anda mengalami nyeri perut bawah saat haid?',
            'help' => 'Perhatikan seberapa sering kram atau nyeri mengganggu aktivitas Anda ketika menstruasi.',
        ],
        'Mood_swing_period' => [
            'question' => 'Seberapa kuat perubahan suasana hati (mood) Anda menjelang atau saat haid?',
            'help' => 'Mulai dari perasaan stabil hingga perubahan emosi yang terasa sangat tajam.',
        ],
        'Mood_swing_normal' => [
            'question' => 'Seberapa kuat perubahan suasana hati (mood) Anda di hari-hari biasa di luar haid?',
            'help' => 'Gambaran kestabilan emosi Anda pada minggu biasa.',
        ],
        'Craving_PT' => [
            'question' => 'Seberapa kuat keinginan makan manis atau bertepung (craving) yang Anda rasakan?',
            'help' => 'Dorongan kuat mencari makanan manis sering berhubungan dengan respons gula darah.',
        ],
        'Depress' => [
            'question' => 'Apakah Anda sering merasa murung atau kehilangan semangat dalam waktu lama?',
            'help' => 'Perasaan sedih atau lelah emosional yang kerap berulang.',
        ],
        'Mental_stress' => [
            'question' => 'Apakah Anda sering merasa tertekan atau mengalami stres dalam keseharian?',
            'help' => 'Tekanan pikiran dari studi, pekerjaan, atau rutinitas yang terasa membebani.',
        ],
        'Insomnia' => [
            'question' => 'Apakah Anda sering mengalami sulit tidur di malam hari atau tidur terasa tidak nyenyak?',
            'help' => 'Termasuk sulit memejamkan mata, sering terbangun, atau bangun dalam keadaan masih lelah.',
        ],
        'Slow_activity' => [
            'question' => 'Apakah dalam keseharian Anda cenderung kurang aktif bergerak atau jarang berolahraga?',
            'help' => 'Pilih "Ya" bila sebagian besar hari dihabiskan duduk tanpa olahraga rutin, atau "Mungkin" bila hanya sesekali.',
        ],
    ],

    'options' => [
        'Diagnosis_age' => [
            'Youth' => 'Remaja',
            'Young adult' => 'Dewasa muda',
            'Adult' => 'Dewasa',
        ],
        'Period_type' => [
            'Regular' => 'Teratur',
            'Irregular' => 'Tidak teratur',
        ],
        'Gain_weight' => [
            'No' => 'Tidak',
            'May be' => 'Mungkin',
            'Yes' => 'Ya',
        ],
        'Overweight' => [
            'No' => 'Tidak',
            'Yes' => 'Ya',
        ],
        'Excess_facial_hair' => [
            'No' => 'Tidak',
            'Yes' => 'Ya',
        ],
        'Excess_body_hair' => [
            'No' => 'Tidak',
            'Yes' => 'Ya',
        ],
        'Dark_area' => [
            'No' => 'Tidak',
            'Yes' => 'Ya',
        ],
        'Pimple_face' => [
            'No' => 'Tidak',
            'Yes' => 'Ya',
        ],
        'Hormonal_acne_face' => [
            'No' => 'Tidak',
            'Yes' => 'Ya',
        ],
        'Losing_hair' => [
            'No' => 'Tidak',
            'Yes' => 'Ya',
        ],
        'Fast_food' => [
            'No' => 'Tidak',
            'Yes' => 'Ya',
        ],
        'Blood_pressure' => [
            'Low' => 'Rendah',
            'Normal' => 'Normal',
            'High' => 'Tinggi',
        ],
        'Ex_pain_abdominal' => [
            'No' => 'Tidak',
            'Sometimes' => 'Kadang',
            'Yes' => 'Ya',
        ],
        'Mood_swing_period' => [
            'Normal' => 'Normal',
            'Medium' => 'Sedang',
            'High' => 'Tinggi',
            'Extreme' => 'Sangat tinggi',
        ],
        'Mood_swing_normal' => [
            'Normal' => 'Normal',
            'Medium' => 'Sedang',
            'High' => 'Tinggi',
            'Extreme' => 'Sangat tinggi',
        ],
        'Craving_PT' => [
            'Normal' => 'Normal',
            'Medium' => 'Sedang',
            'High' => 'Tinggi',
            'Extreme' => 'Sangat tinggi',
        ],
        'Depress' => [
            'No' => 'Tidak',
            'Yes' => 'Ya',
        ],
        'Mental_stress' => [
            'No' => 'Tidak',
            'Yes' => 'Ya',
        ],
        'Insomnia' => [
            'No' => 'Tidak',
            'Yes' => 'Ya',
        ],
        'Slow_activity' => [
            'No' => 'Tidak',
            'May be' => 'Mungkin',
            'Yes' => 'Ya',
        ],
    ],

    'option_hints' => [
        'Period_type' => [
            'Regular' => 'Datang rutin setiap bulan dengan rentang hari yang relatif konsisten',
            'Irregular' => 'Jarak antar haid sering berubah jauh, terlambat lama, atau melompat bulan',
        ],
        'Diagnosis_age' => [
            'Youth' => 'Kelompok usia remaja',
            'Young adult' => 'Kelompok usia dewasa muda',
            'Adult' => 'Kelompok usia dewasa',
        ],
    ],

    'validation' => [
        'weight_required' => 'Mohon isi berat badan Anda terlebih dahulu.',
        'weight_numeric' => 'Berat badan harus berupa angka.',
        'weight_range' => 'Berat badan harus berada di antara 25 hingga 200 kg.',
        'height_required' => 'Mohon isi tinggi badan Anda terlebih dahulu.',
        'height_numeric' => 'Tinggi badan harus berupa angka.',
        'height_range' => 'Tinggi badan harus berada di antara 120 hingga 220 cm (1,20–2,20 m).',
        'field_required' => 'Pilih salah satu jawaban sebelum melanjutkan.',
        'field_invalid' => 'Pilihan jawaban tidak dikenali oleh model.',
    ],
];
