<?php

return [
    'meta_title' => 'Metodologi Penelitian — :name',
    'eyebrow' => 'Transparansi Ilmiah & Alur Model',
    'title' => 'Metodologi Machine Learning di Balik :name',
    'lead' => 'Halaman ini mendokumentasikan bagaimana data diproses, bagaimana 7 algoritma diadu secara adil menggunakan validasi silang berulang, hingga dipilih satu model final berzona risiko untuk skrining awal non-lab.',
    'back_home' => 'Kembali ke Beranda',
    'download_cta' => 'Unduh Notebook Penelitian (.ipynb)',
    'download_sub' => 'Seluruh eksperimen, grafik evaluasi, dan ekspor model tersedia lengkap di dalam notebook Google Colab.',

    'pipeline_title' => 'Enam Tahap Alur Penelitian',
    'pipeline_subtitle' => 'Dirancang untuk mencegah kebocoran data (data leakage) dan menghilangkan hasil ganda yang saling bertentangan.',
    'stages' => [
        [
            'step' => '01',
            'title' => 'Dataset & Ruang Lingkup Variabel',
            'desc' => 'Menggunakan dataset survei klinis-gejala PCOS (Kaggle: mdabdulkaium/pcos-dataset). Variabel hasil laboratorium dan USG dipisahkan hanya sebagai pembanding batas atas di notebook dan tidak digunakan pada form pengguna.',
        ],
        [
            'step' => '02',
            'title' => 'Pembersihan Data (Before–After)',
            'desc' => 'Penghapusan baris duplikat sebelum dan sesudah standarisasi kapitalisasi teks, perbaikan nilai noise kategori dengan modus, serta koreksi anomali tinggi badan (< 1,0 m) diikuti perhitungan ulang BMI yang akurat.',
        ],
        [
            'step' => '03',
            'title' => 'Pembagian Data & Seleksi Fitur Objektif',
            'desc' => 'Pembagian data latih-uji berstrata (80:20 sebagai skenario utama, 70:30 sebagai uji kestabilan) dilakukan SEBELUM seleksi fitur. Lima kandidat himpunan fitur non-lab diuji di data latih dengan Mutual Information & Repeated Stratified CV (maksimal 12 fitur).',
        ],
        [
            'step' => '04',
            'title' => 'Perbandingan 7 Algoritma + Hyperparameter Tuning',
            'desc' => 'Tujuh algoritma—Logistic Regression, SVM (RBF), Random Forest, Extra Trees, XGBoost, LightGBM, dan CatBoost—dituning memakai RandomizedSearchCV (5-fold) pada data latih lalu dievaluasi dengan Repeated Stratified CV (5×3).',
        ],
        [
            'step' => '05',
            'title' => 'Satu Model Ensemble Final & Tiga Zona Risiko',
            'desc' => 'Untuk mengatasi masalah versi lama (dua model berjalan terpisah dan memberi jawaban berbeda), tiga model terbaik digabung lewat Soft Voting & Stacking. Ambang zona risiko (rendah, perlu pemeriksaan, tinggi) dikalibrasi dari probabilitas out-of-fold data latih.',
        ],
        [
            'step' => '06',
            'title' => 'Evaluasi Data Uji & Interpretasi Fitur',
            'desc' => 'Data uji hanya digunakan satu kali di akhir untuk mengukur ROC-AUC, Akurasi, Precision, Recall, F1, kurva kalibrasi Brier, serta Permutation Importance.',
        ],
    ],

    'metrics_title' => 'Metrik Performa Model Aktif',
    'metrics_subtitle' => 'Seluruh angka di bawah ini dibaca langsung secara dinamis dari endpoint /schema milik layanan model.',
    'metrics_unavailable' => 'Layanan ML belum aktif sehingga metrik langsung belum dapat ditampilkan.',
    'model_card' => [
        'model_name' => 'Model Final Terpilih',
        'feature_set' => 'Himpunan Fitur Terpilih',
        'trained_date' => 'Tanggal Pelatihan',
        'dataset_size' => 'Ukuran Data Bersih',
        'dataset_unit' => 'baris responden',
        'thresholds' => 'Ambang Zona Risiko (OOF)',
        'low_zone' => 'Rendah ≤ :val',
        'uncertain_zone' => 'Perlu periksa :low – :high',
        'high_zone' => 'Tinggi ≥ :val',
    ],
    'test_metrics_heading' => 'Evaluasi Data Uji (Split 80:20)',
    'cv_metrics_heading' => 'Validasi Silang Berulang (Repeated CV 5×3)',
    'metric_labels' => [
        'Akurasi (%)' => 'Akurasi',
        'Precision (%)' => 'Presisi (Precision)',
        'Recall (%)' => 'Sensitivitas (Recall)',
        'F1 (%)' => 'Skor F1',
        'ROC-AUC (%)' => 'ROC-AUC',
        'ROC-AUC' => 'ROC-AUC (Rata-rata)',
        'AUC std' => 'Simpangan Baku AUC (±)',
        'Akurasi' => 'Akurasi CV',
        'Recall' => 'Recall CV',
        'F1' => 'Skor F1 CV',
    ],

    'features_title' => 'Daftar Fitur yang Dipakai Model (:count Variabel)',
    'features_subtitle' => 'Urutan fitur di bawah ini sama persis dengan urutan kolom saat inferensi model dan semuanya dapat dijawab mandiri tanpa tes laboratorium.',
    'feature_col_order' => 'Urutan',
    'feature_col_code' => 'Nama Variabel',
    'feature_col_question' => 'Pertanyaan pada Form',
    'feature_col_type' => 'Tipe & Nilai Asli',
    'feature_type_numeric' => 'Numerik (dihitung otomatis dari berat & tinggi badan)',

    'algorithms_title' => 'Tujuh Algoritma yang Dibandingkan',
    'algorithms' => [
        ['name' => 'Logistic Regression', 'role' => 'Baseline linear dengan regularisasi; stabil dan tahan overfitting pada fitur biner/ordinal berukuran sedang.'],
        ['name' => 'SVM (RBF)', 'role' => 'Menangkap batas keputusan non-linear halus pada ruang fitur terstandarisasi.'],
        ['name' => 'Random Forest', 'role' => 'Ensemble pohon keputusan berbasis bagging yang tangguh terhadap variasi data.'],
        ['name' => 'Extra Trees', 'role' => 'Pemisahan acak ekstra untuk menurunkan varians prediksi lebih jauh.'],
        ['name' => 'XGBoost', 'role' => 'Gradient boosting terregularisasi untuk interaksi fitur tabular.'],
        ['name' => 'LightGBM', 'role' => 'Boosting berbasis daun (leaf-wise) yang efisien dengan kontrol kompleksitas pohon.'],
        ['name' => 'CatBoost', 'role' => 'Ordered boosting yang dirancang meminimalkan pergeseran target pada dataset kecil.'],
    ],

    'limitations_title' => 'Keterbatasan Penelitian & Kehati-hatian Ilmiah',
    'limitations' => [
        [
            'title' => 'Ukuran Sampel Terbatas',
            'desc' => 'Dataset bersih berukuran sekitar ±675–680 baris, sehingga selisih metrik kecil (1–2%) masih berada dalam rentang variasi sampel; oleh sebab itu evaluasi CV dan data uji harus dibaca berdampingan.',
        ],
        [
            'title' => 'Satu Sumber Data Survei',
            'desc' => 'Data berasal dari satu repositori publik luar negeri sehingga distribusi demografis, pola makan, dan pelaporan mandiri belum tentu mewakili populasi perempuan Indonesia.',
        ],
        [
            'title' => 'Kebutuhan Validasi Data Klinis Lokal',
            'desc' => 'Sebelum diterapkan pada layanan klinis nyata, model wajib divalidasi ulang bersama dokter menggunakan data rekam medis lokal yang terverifikasi Kriteria Rotterdam.',
        ],
        [
            'title' => 'Skrining Awal Non-Lab Bukan Pengganti USG/Hormon',
            'desc' => 'Ketiadaan variabel hormon darah dan USG membuat aplikasi mudah diakses siapa saja, namun konsekuensinya hasil hanya bersifat penapisan awal untuk mendorong konsultasi medis.',
        ],
    ],

    'privacy_title' => 'Kebijakan Privasi & Keamanan Data Singkat',
    'privacy_points' => [
        'Tanpa Penyimpanan Data Kesehatan: Jawaban form pemeriksaan maupun angka hasil prediksi hanya diproses sesaat di memori untuk menampilkan hasil dan TIDAK pernah disimpan ke database maupun file log server.',
        'Konteks Chatbot Aman: Bila Anda menekan "Tanya AI tentang hasil ini", hanya label zona dan persentase estimasi yang diteruskan ke asisten AI—tanpa rincian jawaban gejala pribadi Anda.',
        'Kunci API Terlindungi di Server: Panggilan ke layanan ML dan Gemini API dilakukan sepenuhnya dari sisi server Laravel disertai pembatasan laju permintaan (rate limiting) dan perlindungan CSRF.',
    ],

    'libs_title' => 'Versi Pustaka Lingkungan Pelatihan',
];
