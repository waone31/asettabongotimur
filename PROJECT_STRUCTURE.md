# Dokumentasi Struktur Proyek (Detail)

Dokumen ini menguraikan struktur proyek Laravel secara rinci, termasuk deskripsi untuk setiap folder dan file inti yang relevan.

---
### `app/` - Folder Inti Aplikasi

Folder ini berisi semua logika utama dari aplikasi Anda.

-   **`Console/`**: Mendefinisikan perintah `artisan` kustom.
    -   `Kernel.php`: Mendaftarkan *schedule* (jadwal) untuk tugas otomatis dan mendaftarkan perintah `artisan` kustom.

-   **`Exceptions/`**: Menangani `exception` (pengecualian/error) yang terjadi di aplikasi.
    -   `Handler.php`: Mengkonfigurasi bagaimana `exception` dicatat (log) dan ditampilkan kepada pengguna.

-   **`Http/`**: Menangani semua logika yang berkaitan dengan permintaan HTTP yang masuk ke aplikasi.
    -   **`Controllers/`**: Controller bertindak sebagai perantara antara `model` (data) dan `view` (tampilan).
        -   **`Admin/`**: Berisi semua controller yang khusus untuk fungsionalitas panel admin.
            -   **`Homepage/`**: (Hasil Refactor) Berisi Single Action Controller. Setiap controller di sini hanya memiliki satu tugas, yaitu menyimpan satu jenis data dari form manajemen beranda.
                -   `StoreAssetSummarySettingsController.php`: Menyimpan pengaturan ringkasan statistik aset.
                -   `StoreHeroController.php`: Menyimpan pengaturan untuk *hero section* (judul, gambar background, dll).
                -   `StoreIdentityController.php`: Menyimpan pengaturan identitas desa.
                -   `StoreLogoController.php`: Menyimpan pengaturan logo desa.
                -   `StoreVisionMissionController.php`: Menyimpan pengaturan visi & misi.
            -   **`Page/`**: Controller yang menangani logika untuk halaman admin yang lebih kompleks (yang menampilkan data dan form).
                -   `HomepageManagerController.php`: (Telah di-refactor menjadi 'thin controller') Hanya bertugas menampilkan halaman manajemen beranda dengan data yang sudah disiapkan oleh `HomepageService`.
                -   `MenuManagerController.php`: Mengelola menu navigasi publik.
                -   `VillageOfficialController.php`: Mengelola data aparat desa (tambah, lihat, edit, hapus).
            -   **`Utility/`**: Controller untuk fungsionalitas pendukung.
                -   `ImageManagerController.php`: Mengelola unggah dan hapus gambar.
                -   `LabelGeneratorController.php`: Untuk membuat label (fungsionalitas belum diimplementasikan sepenuhnya).
            -   `AttributeController.php`: Mengelola atribut-atribut yang dapat digunakan ulang (seperti kondisi barang, satuan, dll).
            -   `AuthController.php`: Menangani proses otentikasi admin (halaman login, proses login, dan logout).
            -   `BarangController.php`: Mengelola data aset internal (CRUD - Create, Read, Update, Delete).
            -   `BarangPublikController.php`: Mengelola data aset yang ditampilkan untuk publik (saat ini hanya lihat dan hapus).
            -   `DashboardController.php`: Menampilkan halaman dashboard utama admin.
        -   `Controller.php`: Controller dasar dari Laravel yang di-extend oleh semua controller lain.
        -   `PublicController.php`: Menangani logika untuk halaman-halaman yang diakses oleh publik, seperti beranda.
    -   **`Middleware/`**: Berisi kelas-kelas yang menyaring permintaan HTTP yang masuk. Misalnya, memastikan pengguna sudah login sebelum mengakses halaman tertentu.
    -   **`Requests/`**: (Hasil Refactor) Berisi kelas-kelas Form Request. Setiap kelas di sini bertanggung jawab atas logika validasi untuk sebuah form, memisahkan validasi dari controller.
        -   `StoreAssetSummarySettingsRequest.php`: Aturan validasi untuk form ringkasan aset.
        -   `StoreHeroRequest.php`: Aturan validasi untuk form *hero section*.
        -   `StoreIdentityRequest.php`: Aturan validasi untuk form identitas desa.
        -   `StoreLogoRequest.php`: Aturan validasi untuk form logo desa.
        -   `StoreVisionMissionRequest.php`: Aturan validasi untuk form visi & misi.

-   **`Models/`**: Berisi kelas-kelas Model Eloquent. Setiap model merepresentasikan sebuah tabel di database dan menyediakan antarmuka untuk berinteraksi dengan tabel tersebut.
    -   `AppConfig.php`, `Barang.php`, `HomepageContent.php`, `Peminjaman.php`, `User.php`, dll.

-   **`Providers/`**: Mendaftarkan dan melakukan *bootstrapping* (inisialisasi awal) untuk berbagai layanan aplikasi.
    -   `AppServiceProvider.php`: Tempat umum untuk mendaftarkan *service binding* atau dependensi lain.
    -   `RouteServiceProvider.php`: Mengkonfigurasi bagaimana file-file rute dimuat oleh aplikasi.

-   **`Services/`**: (Hasil Refactor) Berisi kelas-kelas Service yang memisahkan dan menyimpan logika bisnis. Ini membuat controller lebih "tipis" dan logika bisnis dapat digunakan kembali.
    -   `HomepageService.php`: Berisi semua logika untuk mengambil dan memperbarui semua pengaturan yang berkaitan dengan halaman beranda.

---
### `resources/` - Aset Mentah dan Tampilan

Folder ini berisi semua aset mentah (seperti CSS, JS) dan file `view` (tampilan) aplikasi.

-   **`css/`**: Berisi file CSS mentah sebelum diproses/dikompilasi.
-   **`js/`**: Berisi file JavaScript mentah sebelum diproses/dikompilasi.
-   **`views/`**: Berisi semua template Blade yang mendefinisikan antarmuka pengguna (UI) aplikasi.
    -   **`admin/`**: View yang spesifik untuk panel admin.
        -   **`pages/`**: View untuk halaman-halaman utama di panel admin.
            -   **`partials/`**: (Hasil Refactor) Berisi komponen-komponen Blade kecil yang dapat digunakan kembali untuk membangun sebuah halaman.
                -   `_asset-summary-form.blade.php`: Form untuk mengatur ringkasan aset.
                -   `_hero-section-form.blade.php`: Form untuk mengatur *hero section*.
                -   `_identity-form.blade.php`: Form untuk mengatur identitas desa.
                -   `_logo-form.blade.php`: Form untuk mengatur logo desa.
                -   `_officials-list.blade.php`: Daftar aparat desa.
                -   `_vision-mission-form.blade.php`: Form untuk mengatur visi & misi.
            -   `homepage-manager.blade.php`: (Telah di-refactor) Halaman utama manajemen beranda yang kini hanya me-load parsial-parsial di atas.
    -   **`layouts/`**: Berisi template layout utama (master layout).
        -   `admin.blade.php`: Layout utama untuk seluruh panel admin (termasuk sidebar, header, dll).
    -   **`public/`**: View untuk halaman yang bisa diakses publik.
        -   **`partials/`**: Komponen-komponen Blade untuk halaman publik.
            -   `hero.blade.php`: Partial untuk *hero section*.
            -   `navbar.blade.php`: Partial untuk navigasi utama.
            -   ... (dan parsial lainnya seperti `footer.blade.php`, dll).
        -   `index.blade.php`: View utama untuk halaman beranda publik.

---
### Folder Penting Lainnya

-   **`config/`**: Menyimpan semua file konfigurasi aplikasi (`app.php`, `database.php`, `filesystems.php`, dll).
-   **`database/`**: Berisi semua yang berkaitan dengan struktur dan data awal database.
    -   `migrations/`: Berisi file-file migrasi untuk membuat atau memodifikasi skema tabel database secara terstruktur.
    -   `seeders/`: Berisi kelas-kelas untuk mengisi database dengan data awal (data *default*).
-   **`public/`**: Merupakan *document root* untuk web server dan satu-satunya folder yang seharusnya bisa diakses langsung dari browser.
-   **`routes/`**: Berisi semua definisi rute (URL) aplikasi.
    -   `web.php`: Rute untuk halaman web utama yang menggunakan sesi, proteksi CSRF, dll.
    -   `api.php`: Rute untuk API yang bersifat *stateless*.
    -   `admin.php`: **(Kustom)** Rute yang spesifik untuk panel admin.
-   **`storage/`**: Berisi file-file yang dibuat oleh aplikasi selama berjalan.
    -   `app/public/`: Tempat file yang diunggah pengguna (seperti gambar logo) disimpan. Folder ini di-link ke `public/storage` agar bisa diakses publik.
    -   `framework/`: Berisi file cache, sesi, dan view yang telah dikompilasi.
    -   `logs/`: Berisi file-file log aplikasi (`laravel.log`).
-   **`artisan`**: File eksekusi untuk Antarmuka Baris Perintah (CLI) Laravel yang sangat berguna.
-   **`composer.json`**: File yang mendefinisikan dependensi PHP untuk proyek ini, dikelola oleh Composer.
-   **`package.json`**: File yang mendefinisikan dependensi JavaScript untuk proyek ini, dikelola oleh NPM/Yarn.
-   **`vite.config.js`**: File konfigurasi untuk Vite, sebagai *build tool* modern untuk frontend.