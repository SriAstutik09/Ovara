<?php

return [
    'button_label' => 'Tanya AI',
    'title' => 'Asisten Edukasi :brand',
    'subtitle' => 'Ruang tanya jawab ramah seputar PCOS & pola hidup sehat',
    'online_badge' => 'Didukung Gemini AI',
    'welcome' => 'Halo! Saya asisten edukasi :brand. Anda bisa bertanya seputar gejala PCOS, kriteria pemeriksaan dokter, pola makan, atau arti hasil skrining awal Anda.',
    'context_attached' => 'Konteks hasil aktif: :zone (:pct%) — tanpa data jawaban pribadi',
    'clear_context' => 'Lepas konteks hasil',
    'placeholder' => 'Tulis pertanyaan seputar PCOS...',
    'send' => 'Kirim',
    'clear_history' => 'Hapus percakapan',
    'clear_confirm' => 'Percakapan telah dibersihkan.',
    'typing' => 'Sedang menyusun jawaban...',
    'disclaimer' => 'Informasi edukasi awal, bukan diagnosis atau resep dokter. Untuk keluhan darurat (nyeri hebat mendadak/perdarahan berat), segera ke IGD.',
    'suggestions_label' => 'Pertanyaan cepat:',
    'suggestions' => [
        'Apa saja gejala umum PCOS yang sering tidak disadari?',
        'Bagaimana pola makan dan olahraga yang baik untuk PCOS?',
        'Apa itu kriteria Rotterdam saat periksa ke dokter?',
        'Apa arti zona hasil skrining saya?',
    ],
    'validation_empty' => 'Silakan tulis pertanyaan terlebih dahulu.',
    'validation_too_long' => 'Pesan terlalu panjang (maksimal :max karakter).',
    'error_unconfigured' => 'Asisten AI belum diaktifkan pada server (kunci API Gemini belum diisi di .env).',
    'error_throttled' => 'Anda mengirim cukup banyak pesan dalam satu menit terakhir. Istirahat sejenak lalu coba lagi ya.',
    'error_unavailable' => 'Maaf, asisten AI sedang sibuk atau tidak terjangkau saat ini. Silakan coba sesaat lagi.',
];
