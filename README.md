# Praktikum 10: PHP OOP dan Framework Modular

| Identitas | Keterangan |
| :--- | :--- |
| **Nama** | `Bagas arya Ramadhan` |
| **NIM** | `312510328` |
| **Kelas** | `i251D` |
| **Dosen Pengampu** | `Agung Nugroho, S.Kom., M.Kom., S.Kom., M. Kom` |
| **Mata Kuliah** | Pemrograman Web |

---


## 4. Penjelasan Fitur dan Kode

### 4.1 Konsep Dasar OOP (`mobil.php`, `latihan1_mahasiswa.php`, `latihan_produk.php`)
- **`mobil.php`:** Class `Mobil` dengan property `private` (`$warna`, `$merk`, `$harga`), `__construct()`, `gantiWarna()`, dan `tampilkanInfo()`. Dua object (`$mobilA` dan `$mobilB`) bersifat independen.
- **`latihan1_mahasiswa.php`:** Class `Mahasiswa` dengan property `private` (`$nim`, `$nama`, `$programStudi`), `__construct()`, `ubahProgramStudi()`, dan `tampilkanData()` pada 3 object berbeda.
- **`latihan_produk.php`:** Class `Produk` (Bagian 11.A) dengan property `private` (`$kode`, `$nama`, `$harga`, `$stok`), `__construct()`, `ubahHarga()`, `tambahStok()`, dan `tampilkanInfo()`.

### 4.2 Class Library Form Dinamis (`class/Form.php`, `form_input.php`, `latihan2_form.php`)
- **`Form::addField($name, $label, $type = "text", $options = [], $required = false, $value = "")`:** Mendukung tipe `text`, `textarea`, `select`, `radio`, `checkbox`, `password`, dan `date`, atribut `required`, serta nilai default/terisi ulang (*value retention*).
- **`Form::e($value)`:** Melakukan escaping HTML via `htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8")`.
- **`form_input.php`:** Contoh form input mahasiswa dengan 7 jenis field.
- **`latihan2_form.php`:** Menambahkan input `date` (tanggal lahir), atribut `required`, nilai default `select` (`Kristen`) dan `textarea`, serta menampilkan ulang hasil `POST` (termasuk checkbox multi-nilai) dengan escaping HTML.

### 4.3 Class Library Database (`config.php`, `class/Database.php`, `database.sql`, `koneksi.php`, `latihan3_database.php`, `tambah_pengguna.php`)
- **`config.php`:** Menyimpan kredensial lokal database `latihan_oop`.
- **`class/Database.php`:** Membuka koneksi MySQLi (`utf8mb4`), menangani error koneksi, dan menyediakan operasi *prepared statement* (`bind_param`) untuk:
  - **Users:** `getAllUsers()`, `insertUser()`, `deleteUser()`
  - **Artikel:** `getAllArtikel()`, `getArtikelById()`, `insertArtikel()`, `updateArtikel()`, `deleteArtikel()`
  - **Kategori:** `getAllKategori()`, `getKategoriById()`, `insertKategori()`, `updateKategori()`, `deleteKategori()`
- **`koneksi.php`:** Menguji koneksi awal `new Database()`.
- **`tambah_pengguna.php` & `latihan3_database.php`:** Menguji form input + validasi + tambah/lihat/hapus user berbasis *prepared statement*.

### 4.4 Kerangka Modular, CRUD Artikel & Kategori, dan Routing (`.htaccess`, `index.php`, `template/`, `module/`)
- **`.htaccess`:** Menulis ulang URL dari `/lab10_php_oop/<modul>/<halaman>` ke `index.php/<modul>/<halaman>` dengan `[QSA,L]`.
- **`index.php`:** Memakai `ob_start()` agar redirect `header("Location: ...")` aman setelah header dicetak, memecah `PATH_INFO`, memvalidasi ke `$routes` (*whitelist*), memuat `template/header.php`, mengeksekusi modul, atau menampilkan HTTP 404 jika route tidak terdaftar.
- **`module/artikel/`:**
  - `index.php`: Menampilkan tabel daftar artikel dari MySQL beserta link `Ubah` dan `Hapus`.
  - `tambah.php`: Form dinamis (`judul`, `kategori`, `status`, `tag`, `isi`) dengan validasi server-side tanpa menghilangkan input saat gagal.
  - `ubah.php`: Mengisi form dengan data lama berdasarkan `?id=...` dan menyimpan perubahan via `updateArtikel()`.
  - `hapus.php`: Menghapus artikel berdasarkan `?id=...` via `deleteArtikel()`.
- **`module/kategori/`:** Modul CRUD lengkap (`index.php`, `tambah.php`, `ubah.php`, `hapus.php`) untuk manajemen kategori artikel dengan navigasi pada `template/sidebar.php`.

---

## 5. Instalasi dan Konfigurasi Database

1. Salin folder `lab10_php_oop/` ke *document root* web server lokal:
   - **XAMPP:** `C:\xampp\htdocs\lab10_php_oop\`
   - **Laragon:** `C:\laragon\www\lab10_php_oop\`
2. Pastikan service **Apache** dan **MySQL** berjalan, serta `mod_rewrite` dan `AllowOverride All` aktif pada Apache.
3. Impor atau jalankan file `database.sql` pada phpMyAdmin / MySQL CLI untuk membuat database `latihan_oop` beserta tabel `users`, `kategori`, dan `artikel`.
4. Sesuaikan kredensial pada `config.php` bila berbeda dari default (`root` tanpa password).

---

## 6. Daftar Route

| URL / Route | File Tujuan | Keterangan |
| :--- | :--- | :--- |
| `/lab10_php_oop/` | `module/artikel/index.php` | Route default aplikasi |
| `/lab10_php_oop/artikel/index` | `module/artikel/index.php` | Daftar artikel |
| `/lab10_php_oop/artikel/tambah` | `module/artikel/tambah.php` | Tambah artikel |
| `/lab10_php_oop/artikel/ubah?id=1` | `module/artikel/ubah.php` | Ubah artikel |
| `/lab10_php_oop/artikel/hapus?id=1` | `module/artikel/hapus.php` | Hapus artikel |
| `/lab10_php_oop/kategori/index` | `module/kategori/index.php` | Daftar kategori |
| `/lab10_php_oop/kategori/tambah` | `module/kategori/tambah.php` | Tambah kategori |
| `/lab10_php_oop/kategori/ubah?id=1` | `module/kategori/ubah.php` | Ubah kategori |
| `/lab10_php_oop/kategori/hapus?id=1` | `module/kategori/hapus.php` | Hapus kategori |
| `/lab10_php_oop/admin/rahasia` | *404 Handler di `index.php`* | Uji route tidak terdaftar (HTTP 404) |

File latihan & praktik langsung:
- `http://localhost/lab10_php_oop/mobil.php`
- `http://localhost/lab10_php_oop/latihan1_mahasiswa.php`
- `http://localhost/lab10_php_oop/form_input.php`
- `http://localhost/lab10_php_oop/latihan2_form.php`
- `http://localhost/lab10_php_oop/koneksi.php`
- `http://localhost/lab10_php_oop/latihan3_database.php`
- `http://localhost/lab10_php_oop/tambah_pengguna.php`
- `http://localhost/lab10_php_oop/latihan_produk.php`

---



