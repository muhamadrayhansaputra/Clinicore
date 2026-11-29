# Clinicore — Peta dan Blueprint Proyek

Dokumen ini menggambarkan arsitektur dan alur yang tersedia di repository saat ini. Ini adalah peta implementasi, bukan spesifikasi fitur yang belum dibuat.

## 1. Ringkasan sistem

Clinicore adalah aplikasi belajar anatomi dengan halaman publik, modul anatomi 3D, permainan evaluasi, akun pemain, papan peringkat, dan panel administrasi.

| Lapisan | Teknologi / tanggung jawab |
| --- | --- |
| Backend | PHP 8.3, Laravel 13, Eloquent |
| Panel admin | Filament 3 pada `/admin` |
| Frontend | Inertia.js 2, Vue 3, Tailwind CSS 3 |
| Build frontend | Vite |
| Penyimpanan | Laravel Storage disk `public` untuk foto dan aset anatomi |
| Pengujian | PHPUnit melalui `php artisan test` |

## 2. Peta arsitektur

```mermaid
flowchart LR
    Browser["Browser"]
    Vue["Vue pages & components<br/>Inertia 2"]
    WebRoutes["routes/web.php<br/>routes/auth.php"]
    Controllers["Laravel controllers"]
    Models["Eloquent models"]
    DB[("Database")]
    Storage["Public storage"]
    Filament["Filament admin<br/>/admin"]
    Resources["Filament resources<br/>widgets"]

    Browser --> Vue
    Browser --> WebRoutes
    WebRoutes --> Controllers
    Controllers --> Models
    Models --> DB
    Controllers --> Vue
    Controllers --> Storage
    Browser --> Filament
    Filament --> Resources
    Resources --> Models
    Resources --> Storage
```

### Request dan rendering

1. Route web menggunakan guard `web` untuk sesi pengunjung/pemain dan menerapkan `auth:web` pada aksi yang memerlukan akun.
2. Controller memvalidasi input, menjalankan aturan permainan atau profil, dan membaca/menulis model Eloquent.
3. Halaman pengguna dirender melalui `Inertia::render()` ke komponen di `resources/js/Pages`.
4. Filament memakai guard sesi `admin` terpisah, tetapi tetap menggunakan provider dan tabel akun `users`; resources berada di `app/Filament`.

## 3. Peta folder

```text
app/
├── Filament/
│   ├── Resources/       # CRUD dan halaman admin
│   └── Widgets/         # Ringkasan dan grafik trafik
├── Http/
│   ├── Controllers/     # Auth, game, profil, modul
│   ├── Middleware/      # Props bersama Inertia
│   └── Requests/        # Validasi request
├── Models/              # User, game, dan konten anatomi
└── Support/             # Logika domain yang dapat dipakai ulang
database/
├── factories/
├── migrations/
└── seeders/
resources/js/
├── Components/          # Komponen Vue bersama, termasuk scene anatomi
├── Layouts/             # Layout publik dan autentikasi
└── Pages/               # Halaman Inertia
routes/
├── auth.php
└── web.php
tests/Feature/           # Pengujian alur HTTP dan Livewire
```

## 4. Peta halaman dan route

| Route | Akses | Tujuan / halaman |
| --- | --- | --- |
| `GET /` | Publik | Beranda (`Home.vue`) |
| `GET /modul` | Publik | Modul anatomi (`Modul.vue`); hanya konten terbit yang dikirim |
| `GET /games` | Publik | Pilih mode dan level (`Games.vue`); mulai permainan memerlukan login |
| `POST /games/attempts` | Login | Buat attempt dan buka halaman permainan |
| `GET /games/attempts/{attempt}` | Pemilik attempt | Permainan berjalan (`Games/Play.vue`) |
| `POST /games/attempts/{attempt}/answer` | Pemilik attempt | Periksa jawaban Kuis/TTS |
| `POST /games/attempts/{attempt}/finish` | Pemilik attempt | Hitung dan simpan hasil |
| `GET /games/attempts/{attempt}/result` | Pemilik attempt | Hasil dan tinjauan jawaban (`Games/Result.vue`) |
| `GET /peringkat` | Publik | Papan peringkat mingguan (`Leaderboard.vue`) |
| `GET/PATCH/DELETE /profile` | Login | Lihat/perbarui profil atau hapus akun |
| `/register`, `/login` | Publik | Daftar dan masuk dengan halaman Clinicore |
| `/forgot-password`, `/reset-password/{token}` | Publik | Pemulihan password |
| `/admin` | Admin terkonfigurasi | Dashboard dan administrasi Filament |
| `/dashboard` | Login | Redirect kompatibilitas ke profil; bukan dashboard Laravel Breeze |

### Alur akun dan permainan

```mermaid
flowchart TD
    Guest["Pengunjung"] --> Register["Daftar username, email,<br/>password, foto profil"]
    Register --> Login["Halaman login"]
    Login --> Profile["Profil pemain"]
    Profile --> Choose["Pilih mode dan level"]
    Choose --> Start["Buat game attempt"]
    Start --> Play["Mainkan dan jawab soal"]
    Play --> Finish["Simpan skor dan hasil"]
    Finish --> Result["Halaman hasil"]
    Result --> Board["Papan peringkat mingguan"]
```

- Registrasi berakhir di halaman login; pengguna tidak otomatis masuk.
- Session login dan verifikasi password menggunakan mekanisme Laravel, dengan controller dan halaman aplikasi yang disesuaikan.
- Attempt dibuat untuk pengguna yang sedang login. Endpoint attempt memeriksa kepemilikan dan menyamarkan attempt milik pengguna lain sebagai `404`.
- Data soal disalin ke `questions_snapshot` ketika attempt dibuat agar hasil lama tidak berubah saat soal admin diperbarui.
- Satu level baru terbuka setelah level sebelumnya pada mode yang sama selesai.
- Skor: jawaban benar `+10`, salah `-2`, kosong `0`. Peringkat mengurutkan skor tertinggi lalu durasi tercepat, untuk hasil mingguan.

## 5. Peta model data

```mermaid
erDiagram
    USER ||--o{ GAME_ATTEMPT : plays
    GAME_LEVEL ||--o{ GAME_QUESTION : contains
    GAME_LEVEL ||--o{ GAME_ATTEMPT : records
    ANATOMY_MODULE {
        bigint id
        string title
        string slug
        string model_path
        json hotspots
        json information_rows
        json extra_descriptions
        boolean is_published
    }
    USER {
        bigint id
        string username
        string email
        string profile_picture_path
    }
    GAME_LEVEL {
        bigint id
        string mode
        int level_number
        int time_limit_seconds
    }
    GAME_QUESTION {
        bigint id
        bigint game_level_id
        int position
        text prompt
        string answer
        string crossword_direction
        int crossword_row
        int crossword_column
    }
    GAME_ATTEMPT {
        bigint id
        bigint user_id
        bigint game_level_id
        json questions_snapshot
        json answers
        json results
        int points
        timestamp started_at
        timestamp completed_at
    }
```

### Tanggung jawab model

| Model | Tanggung jawab |
| --- | --- |
| `User` | Identitas login, username, foto profil, dan relasi attempt. Akses admin dibatasi oleh konfigurasi email Filament. |
| `AnatomyModule` | Konten anatomi, model 3D, hotspot, baris informasi, deskripsi tambahan, dan status publikasi. Data berulang disimpan sebagai JSON. |
| `GameLevel` | Mode, nomor level, batas waktu, serta relasi soal dan attempt. |
| `GameQuestion` | Prompt dan jawaban, pilihan kuis opsional, serta posisi huruf untuk TTS. |
| `GameAttempt` | Pemain, level, snapshot soal, jawaban, hasil, waktu, dan skor. `user_id` nullable untuk kompatibilitas data lama; permainan baru memerlukan akun. |

Mode game yang tersedia adalah `kuis`, `tts`, dan `memory`; migrasi membuat enam level per mode.

## 6. Peta panel admin

Panel Filament berada di `/admin` dan memakai guard `admin` terpisah dari sesi pemain `web`. Email yang diizinkan berasal dari `FILAMENT_ADMIN_EMAILS` (dipisahkan koma) dan `FILAMENT_ADMIN_EMAIL` lama (`config/clinicore.php`); setiap email harus sama dengan email akun Filament. `DatabaseSeeder` saat ini tidak membuat akun admin khusus, jadi email konfigurasi harus menunjuk ke akun yang memang sudah ada. Buat akun melalui `php artisan make:filament-user`; username otomatis dibentuk dari nama jika tidak disediakan. Jangan menghapus pembatasan ini untuk membuka panel ke seluruh pemain.

| Resource / widget | Fungsi |
| --- | --- |
| `AnatomyModuleResource` | Buat dan kelola modul 3D, upload GLB/gambar, susun informasi dan hotspot, terbitkan modul |
| `GameLevelResource` | Kelola batas waktu dan soal per mode/level |
| `UserResource` | Kelola akun pemain; lihat detail profil, ringkasan skor, dan progres per mode/level |
| `GameAttemptResource` | Tinjau hasil selesai dan hapus hasil dari papan peringkat |
| `TrafficOverview` | Total akun, permainan hari ini, dan pemain aktif 7 hari |
| `GameTrafficChart` | Grafik attempt yang dimulai per hari selama 7 hari |

## 7. Peta file penting

| Bagian | File |
| --- | --- |
| Route publik dan game | `routes/web.php` |
| Route autentikasi | `routes/auth.php` |
| Login dan registrasi | `app/Http/Controllers/Auth/` |
| Halaman auth | `resources/js/Pages/Auth/` |
| Identitas bersama untuk Inertia | `app/Http/Middleware/HandleInertiaRequests.php` |
| Profil dan foto pemain | `app/Http/Controllers/ProfileController.php`, `resources/js/Pages/Profile/` |
| Alur game dan leaderboard | `app/Http/Controllers/GameController.php` |
| Pembentuk crossword | `app/Support/CrosswordGenerator.php` |
| Scene anatomi | `resources/js/Components/skeletonModel.vue`, `modelHotspotScene.vue` |
| Konfigurasi panel | `app/Providers/Filament/AdminPanelProvider.php` |
| Konfigurasi email admin | `config/clinicore.php` dan `.env` (`FILAMENT_ADMIN_EMAIL`) |
| Skema database | `database/migrations/` |

## 8. Konfigurasi dan perintah pengembangan

Konfigurasi lokal berasal dari `.env`; `.env.example` adalah template. Nilai email admin, kunci aplikasi, dan kredensial database tidak seharusnya disimpan dalam blueprint ini.

```powershell
# Instal dependensi PHP dan JavaScript
composer install
npm install

# Siapkan aplikasi dan database
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
php artisan migrate --seed
php artisan storage:link

# Jalankan pengembangan
composer run dev

# Build frontend produksi
npm run build

# Jalankan tes
php artisan test
```

Sebelum migrasi pertama, pastikan konfigurasi `DB_*` di `.env` menunjuk ke database yang dimaksud. `storage:link` diperlukan agar foto profil dan aset pada disk `public` dapat diakses melalui web.

## 9. Pengujian

Tes fitur dikelompokkan di `tests/Feature`, termasuk autentikasi, profil, modul anatomi, pembatasan akses Filament, level game, attempt, dan leaderboard. Untuk perubahan, jalankan terlebih dahulu file tes yang terkait, kemudian perluas ke seluruh suite bila dibutuhkan.
