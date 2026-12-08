---
title: Ovara PCOS Screening
emoji: 🌸
colorFrom: pink
colorTo: red
sdk: docker
app_port: 7860
---

# Ovara — Website Edukasi & Skrining Awal PCOS Berbasis Machine Learning

Platform web edukasi dan skrining mandiri awal **Polycystic Ovary Syndrome (PCOS)** tanpa hasil laboratorium, dikembangkan menggunakan **Laravel 12**, **Tailwind CSS**, **Alpine.js**, **Three.js**, **Python FastAPI**, dan **Google Gemini API**.

Proyek penelitian Machine Learning oleh **Sri Astutik N.A**.

> **Peringatan Medis:** Ovara adalah alat edukasi dan skrining awal berbasis gejala mandiri, **bukan alat diagnosis medis**. Diagnosis klinis PCOS (mengacu pada Kriteria Rotterdam) hanya dapat ditegakkan oleh dokter melalui wawancara medis, pemeriksaan hormon, dan USG.

---

## Arsitektur Singkat & Struktur Direktori

```text
Ovara/
├── app/
│   ├── Http/
│   │   ├── Controllers/ (PageController, PredictController, ChatController, LocaleController)
│   │   ├── Middleware/SetLocale.php
│   │   └── Requests/PredictRequest.php
│   └── Services/ (MlService.php, GeminiService.php)
├── config/
│   ├── app.php                 <- Nama situs terpusat (APP_NAME) & daftar bahasa (id, en)
│   ├── chatbot.php             <- System prompt asisten edukasi PCOS (ID & EN)
│   └── services.php            <- Konfigurasi ML_SERVICE_URL & GEMINI_*
├── resources/
│   ├── lang/id/ , lang/en/     <- Seluruh teks UI, edukasi, form, hasil, metodologi, biodata
│   │   ├── about.php           <- Teks biodata "Tentang Saya" (Bahasa Indonesia & Inggris)
│   │   └── ...
│   ├── views/
│   │   ├── layouts/app.blade.php
│   │   ├── partials/           <- header, hero (3D), learn-pcos, screening-form, about-author, dll.
│   │   └── pages/              <- home.blade.php & methodology.blade.php
│   ├── css/app.css             <- Sistem desain "Siklus" (palet terang/gelap + aksesibilitas)
│   └── js/
│       ├── app.js              <- State Alpine.js (header, stepper form, hasil, chatbot)
│       ├── molecules.js        <- Partikel molekul hormon bergerak (2D Canvas)
│       └── ovary-viewer.js     <- Model 3D anatomi rahim & ovarium normal vs PCOS (Three.js)
├── public/
│   ├── downloads/Prediksi_PCOS_Final.ipynb
│   ├── images/sri.jpg          <- Foto profil "Tentang Saya" (ganti dengan foto asli Anda)
│   └── models3d/               <- Opsional: letakkan ovary.glb di sini bila memakai file 3D eksternal
├── ml-service/                 <- Layanan inferensi Python FastAPI
│   ├── app.py
│   ├── requirements.txt
│   ├── README.md
│   └── model/
│       ├── model_pcos_final.pkl
│       └── metadata_pcos.json
├── docs/notebook/Prediksi_PCOS_Final.ipynb
└── tests/Feature/OvaraPlatformTest.php
```

---

## 1. Persyaratan Sistem

- **PHP** `>= 8.2` (beserta ekstensi standar Laravel: `mbstring`, `openssl`, `curl`, `fileinfo`)
- **Composer** `>= 2.6`
- **Node.js** `>= 18` & **npm**
- **Python** `>= 3.10` (untuk layanan inferensi FastAPI `ml-service`)

Database (MySQL/PostgreSQL/SQLite) **tidak diwajibkan**: aplikasi dikonfigurasi menggunakan `SESSION_DRIVER=file` dan `CACHE_STORE=file`, serta **tidak pernah menyimpan jawaban kesehatan maupun hasil prediksi pengguna**.

---

## 2. Instalasi

### A. Aplikasi Utama (Laravel + Frontend)

Jalankan di direktori root proyek (`Ovara/`):

```powershell
# 1. Instal dependensi PHP
composer install

# 2. Salin konfigurasi environment & buat APP_KEY
Copy-Item .env.example .env
php artisan key:generate

# 3. Instal paket frontend (Tailwind CSS, Alpine.js, Three.js)
npm install

# 4. Build aset frontend
npm run build
```

### B. Layanan Machine Learning (`ml-service/`)

Jalankan di dalam folder `ml-service/`:

```powershell
cd ml-service

# 1. Buat & aktifkan virtual environment Python
python -m venv .venv
.\.venv\Scripts\Activate.ps1
# (Di Linux/macOS: source .venv/bin/activate)

# 2. Instal pustaka sesuai versi persis metadata_pcos.json
pip install -r requirements.txt
```

---

## 3. Konfigurasi `.env`

Buka file `.env` di root proyek Laravel dan sesuaikan variabel berikut:

```dotenv
APP_NAME=Ovara
APP_LOCALE=id
APP_FALLBACK_LOCALE=id

SESSION_DRIVER=file
CACHE_STORE=file

# URL layanan Python FastAPI
ML_SERVICE_URL=http://127.0.0.1:8001
ML_SERVICE_TIMEOUT=10

# Kunci Google AI Studio (tetap di sisi server, JANGAN taruh di VITE_*)
GEMINI_API_KEY=isi_api_key_gemini_anda_di_sini
GEMINI_MODEL=gemini-3.8-flash
GEMINI_TIMEOUT=20
```

> **Catatan `GEMINI_MODEL`:** Cukup tulis nama modelnya saja (contoh: `gemini-3.8-flash` atau `gemini-flash-latest`), tanpa akhiran `:generateContent`.
> **Mengganti nama situs:** cukup ubah nilai `APP_NAME` di `.env` (atau `config/app.php` dan `resources/lang/*/brand.php`).

---

## 4. Cara Menjalankan (3 Proses)

Saat pengembangan lokal, buka **tiga terminal terpisah**:

1. **Terminal 1 — Layanan ML FastAPI (Port 8001)**
   ```powershell
   cd ml-service
   .\.venv\Scripts\Activate.ps1
   uvicorn app:app --port 8001
   ```

2. **Terminal 2 — Vite Dev Server (HMR Aset Frontend)**
   ```powershell
   npm run dev
   ```
   *(Catatan: jika Anda mengedit kode JS/CSS lalu menutup `npm run dev`, jalankan `npm run build` sekali agar file bundel di `public/build/` selalu terbarui).*

3. **Terminal 3 — Server Web Laravel (Port 8000)**
   ```powershell
   php artisan serve
   ```

Buka browser ke **`http://127.0.0.1:8000`** (atau `http://localhost:8000`).

---

## 5. Panduan Mengubah Foto & Mengisi Biodata ("Tentang Saya")

Bagian **"Tentang Saya"** di halaman utama saat ini memakai foto *placeholder* dan penanda `[ISI DI SINI]` agar tidak ada data pribadi yang dikarang. Ikuti langkah-langkah berikut untuk menggantinya dengan foto dan biodata asli Anda:

### Langkah 1 — Mengganti Foto Profil (`public/images/sri.jpg`)

1. Siapkan foto profil terbaik Anda dengan orientasi **potret tegak (rasio sekitar 4:5)**, misalnya berukuran `720 x 900 px` atau `800 x 1000 px`, dalam format **`.jpg`**.
2. Ubah nama file foto Anda menjadi **`sri.jpg`**.
3. Salin dan **timpa (replace)** file lama di lokasi berikut:
   ```text
   public/images/sri.jpg
   ```
4. Buka kembali website di browser lalu tekan **`Ctrl + F5`** (*hard refresh*) agar browser langsung memuat foto baru Anda tanpa menyimpan cache gambar lama.
   *(Opsional: jika foto Anda berformat `.png`, misalnya `sri.png`, simpan di `public/images/sri.png` lalu ubah `asset('images/sri.jpg')` menjadi `asset('images/sri.png')` pada file `resources/views/partials/about-author.blade.php` baris ke-10).*

### Langkah 2 — Mengisi Biodata Bahasa Indonesia (`resources/lang/id/about.php`)

1. Buka file **`resources/lang/id/about.php`** di editor (VS Code).
2. Ganti setiap teks yang bertanda `[ISI DI SINI ...]` sesuai data asli Anda:

```php
<?php

return [
    'eyebrow' => 'Peneliti & Pengembang',
    'title' => 'Tentang Saya',
    'name' => 'Sri Astutik N.A',
    'role' => 'Mahasiswa S1 Teknik Informatika',              // <- Ganti program studi / peran Anda
    'institution' => 'Universitas Contoh Indonesia',          // <- Ganti nama kampus / institusi Anda
    'photo_alt' => 'Foto profil Sri Astutik N.A',
    'bio_p1' => 'Proyek ini lahir dari keinginan menghadirkan jembatan antara penelitian machine learning dan edukasi kesehatan reproduksi perempuan yang hangat, jernih, serta mudah diakses tanpa harus menunggu hasil laboratorium.',
    'bio_p2' => 'Melalui pemilihan fitur gejala harian yang cermat dan penyatuan model ensemble berzona risiko, penelitian pada :brand dirancang agar perempuan dapat mengenali sinyal tubuhnya lebih dini sebelum berkonsultasi ke dokter.', // <- Sesuaikan motivasi penelitian Anda
    'focus_label' => 'Fokus Penelitian',
    'focus_value' => 'Machine Learning Terapan untuk Skrining Awal PCOS Non-Invasif',
    'links' => [
        'email_label' => 'Email',
        'email_value' => 'sri.astutik@kampus.ac.id',          // <- Ganti alamat email Anda
        'linkedin_label' => 'LinkedIn',
        'linkedin_value' => 'linkedin.com/in/sri-astutik',    // <- Ganti username / URL LinkedIn
        'github_label' => 'GitHub / Google Scholar',
        'github_value' => 'github.com/sriastutik',            // <- Ganti profil GitHub / Google Scholar
    ],
];
```
*(Tips: biarkan kata `:brand` di dalam `bio_p2` jika ingin nama situs "Ovara" terisi otomatis, atau tulis langsung kalimat Anda sendiri).*

### Langkah 3 — Mengisi Biodata Bahasa Inggris (`resources/lang/en/about.php`)

Karena website mendukung **dua bahasa (`ID` dan `EN`)**, pastikan Anda **juga mengisi versi Bahasa Inggris** agar saat pengunjung menekan tombol **`EN`** di header, biodata Anda tetap tampil lengkap:

1. Buka file **`resources/lang/en/about.php`**.
2. Ganti bagian `[ISI DI SINI ...]` dengan terjemahan data Anda:

```php
    'name' => 'Sri Astutik N.A',
    'role' => 'Undergraduate Informatics Student',            // <- Peran / jurusan dalam Bahasa Inggris
    'institution' => 'Example University of Indonesia',       // <- Nama universitas
    // ...
    'links' => [
        'email_label' => 'Email',
        'email_value' => 'sri.astutik@kampus.ac.id',
        'linkedin_label' => 'LinkedIn',
        'linkedin_value' => 'linkedin.com/in/sri-astutik',
        'github_label' => 'GitHub / Google Scholar',
        'github_value' => 'github.com/sriastutik',
    ],
```

3. Simpan kedua file (`Ctrl + S`), lalu muat ulang halaman browser. Perubahan teks langsung tampil tanpa perlu *build* ulang!

### Langkah 4 — (Opsional) Mengubah Tampilan Kartu Biodata

Jika Anda ingin menambahkan kotak kontak baru atau mengubah kartu kontak menjadi tautan yang bisa diklik (`<a href="mailto:...">` atau `<a href="https://...">`), Anda dapat menyunting tampilan HTML-nya secara langsung di file:
```text
resources/views/partials/about-author.blade.php
```

---

## 6. Cara Memperbarui Model dari Google Colab

1. Jalankan ulang notebook `docs/notebook/Prediksi_PCOS_Final.ipynb` di Google Colab hingga tahap ekspor menghasilkan dua file baru:
   - `model_pcos_final.pkl`
   - `metadata_pcos.json`
2. Salin dan timpa kedua file tersebut ke dalam folder `ml-service/model/`.
3. Periksa bagian `"versi_library"` di dalam `metadata_pcos.json`. Jika versi library di Google Colab berubah, sesuaikan `ml-service/requirements.txt` lalu jalankan `pip install -r requirements.txt`.
4. **Restart** proses `uvicorn app:app --port 8001`.
   Form pada website dan tabel fitur/metrik di halaman `/metodologi` akan otomatis menyesuaikan isi `metadata_pcos.json` terbaru melalui endpoint `/schema` (selama jumlah langkah fitur tidak melebihi 12 dan tanpa variabel lab).

---

## 7. Panduan Deploy Gratis (URL dengan Nama `nuralami`)

Proyek ini sudah dilengkapi **`Dockerfile` terpadu** (menjalankan Nginx + PHP 8.3 Laravel + Python FastAPI ML sekaligus di dalam satu kontainer) serta **`render.yaml`**, sehingga Anda tidak perlu menyewa VPS berbayar.

Berikut **2 pilihan hosting 100% GRATIS tanpa kartu kredit** yang keduanya dapat mencantumkan nama **`nuralami`** pada link URL:

### Opsi A (Paling Direkomendasikan) — Hugging Face Spaces (Gratis Selamanya, RAM 16 GB)

- **Hasil Link URL Website:**
  - **`https://nuralami-ovara.hf.space`** *(bila username akun dibuat `nuralami` dan nama Space `ovara`)*, atau
  - **`https://<username>-ovara-nuralami.hf.space`** *(bila nama Space dibuat `ovara-nuralami`)*.
- **Langkah-langkah (3 menit):**
  1. Buka **https://huggingface.co/join** dan daftar akun gratis (gunakan username **`nuralami`** bila tersedia).
  2. Klik **New Space** (`https://huggingface.co/new-space`):
     - **Space name:** `ovara` (atau `ovara-nuralami`)
     - **Select the Space SDK:** pilih **Docker** → pilih template **Blank**
     - **Space hardware:** `CPU basic · 2 vCPU · 16 GB · FREE`
     - **Visibility:** `Public` → klik **Create Space**.
  3. Masuk ke tab **Settings** pada Space Anda → gulir ke bagian **Variables and secrets** → klik **New secret**:
     - Name: `GEMINI_API_KEY` | Value: *(isi API key Gemini Anda dari file `.env` lokal)*
  4. Buat **Access Token** dengan izin **Write** di `https://huggingface.co/settings/tokens`, lalu jalankan perintah ini di terminal folder proyek `Ovara`:
     ```powershell
     git remote add space https://huggingface.co/spaces/<USERNAME_HF_ANDA>/<NAMA_SPACE>
     git push -u space main --force
     ```
     *(Saat diminta password Git, tempelkan **Access Token** Hugging Face Anda).*
  5. Tunggu proses *Building* (±3–5 menit). Setelah berstatus **Running**, klik menu **⋮ (tiga titik) → Embed this Space → Direct URL** untuk mendapatkan link bersih **`https://nuralami-ovara.hf.space`**.

### Opsi B — Render.com Free Docker Web Service (Login dengan GitHub)

- **Hasil Link URL Website:** **`https://ovara-nuralami.onrender.com`**
- **Langkah-langkah:**
  1. Buat repositori baru (misalnya `ovara`) di akun GitHub Anda (`https://github.com/new`, tanpa centang *Add README*), lalu *push* kode lokal yang sudah di-*commit*:
     ```powershell
     git remote add origin https://github.com/Sriastutik09/ovara.git
     git push -u origin main
     ```
  2. Buka **https://dashboard.render.com** dan login gratis menggunakan akun **GitHub**.
  3. Klik **New +** → **Blueprint** (atau **Web Service**) → pilih repositori `ovara`:
     - File `render.yaml` di proyek ini otomatis menamai layanan **`ovara-nuralami`** pada paket **Free** dengan runtime **Docker**.
  4. Isi nilai environment secret **`GEMINI_API_KEY`** di dasbor Render, lalu klik **Deploy**. Website akan aktif di **`https://ovara-nuralami.onrender.com`**.

---

## 8. Daftar Pengujian & Contoh Input Terverifikasi

Untuk menjalankan rangkaian tes fitur otomatis (pastikan `uvicorn` aktif di port `8001`):

```powershell
php artisan test
```

### A. Tiga Contoh Input Prediksi (Riil dari Model `Stacking (Top-3 + LogReg)`)

Ambang zona risiko terkalibrasi dari `metadata_pcos.json`:
- **Risiko rendah (`low`):** `p <= 0.42`
- **Perlu pemeriksaan lebih lanjut (`uncertain`):** `0.42 < p < 0.78`
- **Risiko tinggi (`high`):** `p >= 0.78`

| Variabel | Contoh 1 — Zona `low` | Contoh 2 — Zona `uncertain` | Contoh 3 — Zona `high` |
|---|---|---|---|
| Berat / Tinggi | `52 kg` / `160 cm` (`BMI 20.3`) | `48 kg` / `162 cm` (`BMI 18.3`) | `74 kg` / `156 cm` (`BMI 30.4`) |
| `Diagnosis_age` | `Young adult` (Dewasa muda) | `Young adult` (Dewasa muda) | `Young adult` (Dewasa muda) |
| `Period_type` | `Regular` (Teratur) | `Irregular` (Tidak teratur) | `Irregular` (Tidak teratur) |
| `Gain_weight` | `No` | `No` | `Yes` |
| `Excess_facial_hair` | `No` | `No` | `Yes` |
| `Excess_body_hair` | `No` | `No` | `Yes` |
| `Dark_area` | `No` | `No` | `Yes` |
| `Pimple_face` | `No` | `No` | `Yes` |
| `Hormonal_acne_face` | `No` | `No` | `Yes` |
| `Insomnia` | `No` | `No` | `Yes` |
| `Losing_hair` | `No` | `No` | `Yes` |
| `Slow_activity` | `No` | `No` | `Yes` |
| **Output Model** | **`probability: 0.094` (`low`)** | **`probability: 0.485` (`uncertain`)** | **`probability: 0.957` (`high`)** |

### B. Checklist Pengujian Manual UI & Keamanan

1. **Ganti Bahasa (`ID` / `EN`):** Klik tombol `ID` atau `EN` di header (`/locale/id` dan `/locale/en`); pilihan bahasa tersimpan di *session* dan *cookie* `ovara_locale`, sehingga atribut `<html lang="...">`, seluruh konten edukasi, form stepper, hasil prediksi, halaman `/metodologi`, dan bahasa respons chatbot langsung berganti sambil mempertahankan posisi gulir (*scroll*).
2. **Ganti Tema (Gelap / Terang):** Klik ikon bulan/matahari di header; palet CSS `--bg`, `--surface`, `--pink-soft`, `--pink-deep`, `--red`, partikel molekul 2D, serta pencahayaan dan pedestal objek 3D berganti mulus tanpa kedipan saat muat ulang (`localStorage`).
3. **Viewer 3D Anatomi Rahim & Ovarium Normal vs PCOS (360°):** Geser objek 3D rahim, tuba falopi, ovarium normal (kiri), dan ovarium polikistik/PCOS (kanan) ke segala arah (atas, bawah, depan, belakang), uji tombol *Reset tampilan*, *Layar penuh*, dan klik pin *hotspot* `1` (Ovarium Polikistik/PCOS), `2` (Rahim & Tuba Falopi), dan `3` (Pembanding Ovarium Normal).
4. **Penolakan Input Tidak Valid (`422`):** Coba isi berat `< 25 kg` atau `> 200 kg`, tinggi `< 120 cm` atau `> 220 cm`, atau kirim payload kategori tidak valid ke `POST /predict` — baik validasi klien maupun `PredictRequest` / FastAPI menolaknya dengan pesan jelas.
5. **Chatbot AI Gemini:** Isi `GEMINI_API_KEY` di `.env`, buka bubble *Tanya AI*, klik saran pertanyaan cepat atau tombol *"Tanya AI tentang hasil ini"* pada kartu hasil. Pastikan kunci API tidak pernah muncul di *View Source* maupun tab *Network* browser.
6. **Mode `prefers-reduced-motion`:** Aktifkan *Reduce motion* pada pengaturan aksesibilitas OS; putaran cincin orbit, *auto-rotate* 3D, dan gerak molekul otomatis berhenti/tenang.

---

## Catatan Keputusan Teknis

- **Model 3D Prosedural Anatomi Perbandingan (Three.js):** Objek 3D pada hero merekonstruksi anatomi rahim (*uterus* dengan penampang rongga endometrium dan kanal), tuba falopi beserta fimbria, ligamen ovarium, serta perbandingan langsung antara ovarium normal berpermukaan halus (sisi kiri) dan ovarium polikistik yang membesar dengan banyak folikel kecil menonjol (sisi kanan) secara prosedural tanpa file aset berat. Bila file `public/models3d/ovary.glb` disediakan, viewer otomatis memuat file `.glb` tersebut.
- **Pergantian Bahasa Tahan-Cache & Lintas-Host:** Menggunakan rute langsung `GET /locale/{locale}` (serta tetap mendukung `POST /locale`) yang menyimpan bahasa pilihan pada *session* dan *cookie* `ovara_locale` disertai *header* `Cache-Control: no-cache`, sehingga berfungsi konsisten baik di `127.0.0.1:8000`, `localhost:8000`, maupun *virtual host* Laragon.
- **Kompatibilitas Lintas-OS Model `.pkl`:** File `model_pcos_final.pkl` dilatih di Google Colab (Linux/CUDA) dan dimuat **apa adanya tanpa mengubah 1 byte pun** berkat pembacaan *buffer* UBJSON `XGBoost` lintas platform di `ml-service/app.py`.
- **Lazy-Loading Three.js:** Pustaka `three` dan `OrbitControls` dipisah ke *chunk* dinamis yang hanya dimuat saat *viewer* masuk layar (*IntersectionObserver*).
