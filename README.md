# Sistem Data Mahasiswa (PHP MVC Sederhana)

Aplikasi web CRUD **Sistem Data Mahasiswa** berbasis **PHP native** dan **MySQL (`mysqli`)** yang menerapkan pemisahan pola **Model–View–Controller (MVC)** sederhana dalam tiga file utama (`model.php`, `controller.php`, dan `view.php`). Aplikasi ini mendukung pengelolaan data **NIM, Nama, Kelas, Program Studi**, serta **unggah, ganti, dan hapus otomatis file foto** di folder `uploads/`.

### Fitur Utama
- **Pemisahan MVC ringan:** seluruh query database ditangani oleh kelas `Model` (`model.php`), alur aksi oleh `controller.php`, dan tampilan HTML/CSS oleh `view.php`.
- **Proteksi akses langsung ke *view*:** membuka `view.php` secara langsung otomatis ditolak — aplikasi diakses terpusat melalui `controller.php`.
- **CRUD data mahasiswa dengan *prepared statements*:** mendukung lihat daftar (urut terbaru berdasarkan `ID DESC`), tambah data, ubah data, dan hapus data dengan konfirmasi JavaScript.
- **Unggah & manajemen file foto:** nama file foto diawali *timestamp* (`time() . "_" . basename(...)`) agar tidak saling menimpa di `uploads/`; foto lama otomatis dihapus saat diganti atau ketika data mahasiswa dihapus.
- **Perlindungan output XSS dasar:** menampilkan nilai data di tabel dan formulir menggunakan `htmlspecialchars()`.

---

## Alur Aksi (`controller.php`)

| Query Action | Method | Fungsi |
| :--- | :---: | :--- |
| `?action=tampil` *(default)* | `GET` | Menampilkan seluruh data mahasiswa dalam bentuk tabel |
| `?action=tambah` | `GET` | Membuka formulir tambah data mahasiswa |
| `?action=simpan` | `POST` | Mengunggah foto (opsional) dan menyimpan data baru ke MySQL |
| `?action=edit&id={id}` | `GET` | Membuka formulir ubah beserta pratinjau foto saat ini |
| `?action=ubah&id={id}` | `POST` | Memperbarui data dan mengganti file foto lama jika ada unggahan baru |
| `?action=hapus&id={id}` | `GET` | Menghapus file foto terkait di `uploads/` dan baris data di database |

---

## Struktur Folder

```text
.
├── controller.php    # Entry point & pengatur routing berdasarkan parameter ?action
├── model.php         # Koneksi MySQLi (database: akademik) & query CRUD tabel mahasiswa
├── view.php          # Template tampilan daftar tabel & formulir tambah/ubah data
├── uploads/          # Direktori penyimpanan foto mahasiswa hasil unggahan
└── README.md
```

---

## Cara Menjalankan di Lokal

Pastikan server lokal PHP & MySQL (seperti **Laragon** atau **XAMPP**) sudah terpasang dan aktif.

1. **Clone repositori ke direktori web server** (misalnya `www/Week6` di Laragon atau `htdocs/Week6` di XAMPP):
   ```bash
   git clone https://github.com/alvinhibatullah/Week6.git
   ```
2. **Buat database `akademik` dan tabel `mahasiswa` di MySQL:**
   ```sql
   CREATE DATABASE IF NOT EXISTS akademik;
   USE akademik;

   CREATE TABLE mahasiswa (
       ID INT AUTO_INCREMENT PRIMARY KEY,
       NIM VARCHAR(15) NOT NULL,
       Nama VARCHAR(100) NOT NULL,
       Kelas VARCHAR(50),
       Program_Studi VARCHAR(100),
       Foto VARCHAR(255)
   );
   ```
3. **Sesuaikan kredensial database** di konstruktor kelas `Model` pada `model.php` bila berbeda dari default (`localhost`, user `root`, password kosong, database `akademik`).
4. **Buka aplikasi melalui `controller.php`** di browser:
   ```text
   http://localhost/Week6/controller.php
   ```
   *(Atau jalankan `php -S localhost:8000` di dalam folder proyek lalu buka `http://localhost:8000/controller.php`.)*
