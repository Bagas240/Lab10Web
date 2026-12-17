# Jawaban Pertanyaan Pemahaman (Bagian 13) & Latihan 3 No. 6

## Latihan 3 — Nomor 6
**Mengapa input pengguna tidak boleh langsung digabungkan ke string SQL?**  
Karena penggabungan string langsung membuka celah **SQL Injection**. Jika pengguna memasukkan karakter khusus seperti tanda kutip (`'`) atau ekspresi SQL (`' OR '1'='1`), struktur query bisa berubah dan mengeksekusi perintah yang tidak diinginkan (membaca, mengubah, atau menghapus data secara ilegal). Dengan *prepared statement*, perintah SQL dan nilai parameter dikirim terpisah sehingga input selalu diperlakukan sebagai data, bukan instruksi SQL.

---

## Bagian 13 — Pertanyaan Pemahaman

1. **Jelaskan perbedaan class dan object dengan contoh.**  
   `Class` adalah cetak biru (blueprint) yang mendefinisikan struktur data (*property*) dan perilaku (*method*), sedangkan `object` adalah wujud nyata (*instance*) yang dibuat dari class tersebut. Contoh: `class Mobil { ... }` adalah class, sedangkan `$mobilA = new Mobil();` adalah object-nya.

2. **Apa fungsi constructor dan kapan `__construct()` dijalankan?**  
   Constructor berfungsi menginisialisasi kondisi awal object (misalnya mengisi nilai default *property* atau membuka koneksi database). Method `__construct()` dijalankan secara otomatis tepat pada saat object dibuat menggunakan kata kunci `new`.

3. **Jelaskan perbedaan `public`, `private`, dan `protected`.**  
   - `public`: Dapat diakses dari luar class maupun dari dalam class itu sendiri.
   - `private`: Hanya dapat diakses dari dalam class yang mendeklarasikannya.
   - `protected`: Dapat diakses dari dalam class tersebut serta class turunannya (*inheritance*).

4. **Apa fungsi `$this` di dalam method class?**  
   `$this` merujuk pada object yang sedang aktif memanggil method tersebut, sehingga method dapat membaca atau mengubah *property* dan memanggil method milik object itu sendiri (contoh: `$this->warna = $warnaBaru;`).

5. **Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?**  
   Karena file *class library* (seperti `Form.php` dan `Database.php`) hanya berisi deklarasi class, property, dan method. Kode di dalamnya baru bekerja setelah file tersebut dimuat dengan `require_once` lalu diinstansiasi menjadi object (`new Form()`, `new Database()`) dan dipanggil method-nya.

6. **Jelaskan alur penggunaan class `Form` dari membuat object hingga menampilkan form.**  
   1. Muat file dengan `require_once __DIR__ . '/class/Form.php';`.
   2. Buat object dengan `new Form($action, $submit)`.
   3. Tambahkan field menggunakan `$form->addField($name, $label, $type, $options)`.
   4. Cetak elemen `<form>`, `<table>`, input, dan tombol submit ke halaman HTML dengan memanggil `$form->displayForm()`.

7. **Apa tanggung jawab class `Database`?**  
   Mengelola koneksi ke database MySQLi beserta charset-nya serta menyediakan method operasi data (membaca, menambah, memperbarui, dan menghapus data) secara terpusat dan aman.

8. **Mengapa konfigurasi koneksi dipisahkan dari class `Database`?**  
   Agar pengaturan host, username, password, dan nama database mudah disesuaikan per lingkungan (lokal/produksi) di satu file (`config.php`) tanpa perlu mengubah kode inti class `Database`, sekaligus memudahkan pengamanan kredensial agar tidak tersebar di banyak file.

9. **Apa perbedaan `module` dan `template`?**  
   - `template` menyimpan komponen tata letak bersama yang dipakai berulang di seluruh halaman (seperti `header.php`, `sidebar.php`, dan `footer.php`).
   - `module` menyimpan logika dan tampilan fitur spesifik berdasarkan kelompok halaman (seperti `module/artikel/index.php` atau `module/kategori/tambah.php`).

10. **Apa fungsi `index.php` sebagai front controller?**  
    Sebagai satu pintu masuk utama bagi semua permintaan aplikasi. `index.php` memuat *class library*, membaca path URL, menentukan route modul yang sesuai, membungkusnya dengan template, dan menampilkan halaman 404 jika route tidak ditemukan.

11. **Bagaimana `.htaccess` meneruskan URL ke `index.php`?**  
    Dengan mengaktifkan `mod_rewrite` (`RewriteEngine On`), memeriksa bahwa URL yang diminta bukan file fisik (`!-f`) atau folder fisik (`!-d`), lalu menerapkan `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` sehingga path URL diteruskan sebagai `PATH_INFO` ke `index.php` beserta query string-nya.

12. **Mengapa router perlu whitelist route?**  
    Untuk mencegah *Local File Inclusion (LFI)* atau pemanggilan file sembarangan dari input URL pengguna. Dengan *whitelist* `$routes`, hanya pasangan `modul/halaman` yang sudah terdaftar resmi yang boleh dimuat.

13. **Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?**  
    Risiko *SQL Injection* meliputi kebocoran data sensitif, manipulasi data, hingga penghapusan tabel akibat input berbahaya yang disisipkan ke string SQL. *Prepared statement* memisahkan kerangka query SQL (`?`) dari nilai input (`bind_param()`), sehingga karakter seperti tanda kutip tetap diperlakukan sebagai nilai teks biasa dan tidak mengubah logika query.

14. **Jelaskan alur request browser hingga konten modul ditampilkan.**  
    Browser mengirim request URL (misal `/lab10_php_oop/artikel/tambah`) → Apache menerapkan aturan `.htaccess` dan meneruskannya ke `index.php` → `index.php` memuat class library (`Database.php`, `Form.php`), memecah `PATH_INFO`, dan mencocokkan ke `$routes` → `index.php` menyertakan `template/header.php` (beserta `sidebar.php`), menjalankan `module/artikel/tambah.php` (yang dapat memakai `Form` dan `Database`), lalu menutup dengan `template/footer.php` dan mengirim hasil HTML ke browser.
