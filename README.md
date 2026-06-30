# 🎓 Sistem Akademik Kampus (SIAKAD)

## Deskripsi Aplikasi

Sistem Akademik Kampus (SIAKAD) merupakan aplikasi berbasis web yang dikembangkan menggunakan framework Laravel untuk membantu pengelolaan data akademik di lingkungan perguruan tinggi. Aplikasi ini menyediakan fitur pengelolaan data dosen, mahasiswa, mata kuliah, jadwal perkuliahan, dan Kartu Rencana Studi (KRS). Selain itu, aplikasi dilengkapi dengan fitur autentikasi pengguna, validasi data, serta export data ke format PDF dan Excel untuk memudahkan administrasi akademik.

---

## Demo Aplikasi

**Link Hosting:**

https://tubesnaurah.nfy.fyi

---

## Akun Demo

### Admin

- **Email:** admin@gmail.com
- **Password:** 12345678

### Mahasiswa

- **Email:** mahasiswa@gmail.com
- **Password:** 12345678

---

# Teknologi yang Digunakan

- Laravel
- PHP
- MySQL
- Bootstrap 5
- Laravel Breeze
- Laravel Excel
- DomPDF

---

# Fungsi Masing-Masing Halaman

## 1. Login

Halaman Login digunakan sebagai proses autentikasi pengguna sebelum dapat mengakses sistem. Pengguna harus memasukkan email dan password yang valid sesuai dengan hak akses yang dimiliki.

---

## 2. Dashboard

Dashboard merupakan halaman utama setelah pengguna berhasil login. Halaman ini menampilkan menu navigasi dan ringkasan informasi yang memudahkan pengguna dalam mengakses seluruh fitur Sistem Akademik.

---

## 3. Data Mahasiswa

Halaman Data Mahasiswa digunakan untuk mengelola informasi mahasiswa. Administrator dapat menambahkan, melihat, mengubah, menghapus, dan mencari data mahasiswa yang tersimpan di dalam sistem.

---

## 4. Data Dosen

Halaman Data Dosen digunakan untuk mengelola informasi dosen. Administrator dapat menambah, mengubah, menghapus, dan melihat seluruh data dosen.

---

## 5. Data Mata Kuliah

Halaman Mata Kuliah digunakan untuk mengelola data mata kuliah yang tersedia. Informasi yang dikelola meliputi kode mata kuliah, nama mata kuliah, dan jumlah SKS.

---

## 6. Jadwal Kuliah

Halaman Jadwal Kuliah digunakan untuk mengatur jadwal perkuliahan berdasarkan mata kuliah, dosen pengampu, kelas, hari, dan jam perkuliahan sehingga proses penyusunan jadwal menjadi lebih terstruktur.

---

## 7. Kartu Rencana Studi (KRS)

Halaman KRS digunakan untuk mengelola pengambilan mata kuliah oleh mahasiswa. Administrator dapat menambah, mengubah, menghapus, melihat data KRS, serta melakukan export data ke format PDF dan Excel.

---

## 8. Profil

Halaman Profil digunakan untuk mengelola informasi akun pengguna. Pengguna dapat memperbarui nama, alamat email, serta mengganti password akun.

---

# Cara Menjalankan Project

Clone repository.

```bash
git clone <repository-url>
```

Masuk ke folder project.

```bash
cd sistem-akademik
```

Install dependency.

```bash
composer install
```

Salin file environment.

```bash
cp .env.example .env
```

Generate application key.

```bash
php artisan key:generate
```

Sesuaikan konfigurasi database pada file `.env`, kemudian jalankan perintah berikut.

```bash
php artisan migrate --seed
php artisan serve
```

Aplikasi dapat diakses melalui browser pada alamat:

```
http://127.0.0.1:8000
```

atau melalui hosting:

```
https://tubesnaurah.nfy.fyi
```

---

# Pengembang

Project ini dibuat sebagai Tugas Besar Mata Kuliah Pemrograman Web menggunakan framework Laravel.