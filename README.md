# Untung Rugi Kopi

**Untung Rugi Kopi** merupakan aplikasi berbasis web yang dikembangkan untuk membantu pemilik kedai kopi dalam mengelola bahan baku, mencatat pembelian, mengelola proses pengolahan bahan, serta menghitung modal produksi dan keuntungan atau kerugian setiap menu.

Aplikasi ini dibuat berdasarkan studi kasus Kasus B – Untung Rugi per Gelas Kopi, dengan tujuan membantu pemilik kedai mengetahui biaya produksi sebenarnya sehingga dapat menentukan harga jual yang sesuai dan menghindari penjualan menu yang merugikan.

---

# 1. Cara Menjalankan

## Tech Stack dan Versi

| Teknologi          | Keterangan     |
| ------------------ | -------------- |
| Backend Framework  | Laravel 12     |
| Bahasa Pemrograman | PHP 8.2+       |
| Frontend           | Blade Template |
| Styling            | CSS            |
| Database           | SQLite         |
| Dependency Manager | Composer       |
| Version Control    | Git            |

## Prasyarat yang Harus Terinstall

Sebelum menjalankan aplikasi, pastikan perangkat sudah memiliki:

- PHP versi 8.2 atau lebih baru.
- Composer.
- Git.
- Web Browser (Google Chrome atau browser lainnya).
- Ekstensi PHP PDO SQLite untuk penggunaan database SQLite.

## Cara Instalasi Project

Clone repository dari GitHub:

```bash
git clone https://github.com/adindakyla/untung-rugi-kopi.git
```

Masuk ke direktori project:

```bash
cd untung-rugi-kopi
```

Install dependency Laravel:

```bash
composer install
```

## Cara Mengisi Konfigurasi (.env)

Salin file `.env.example` menjadi `.env`.

Untuk Windows Command Prompt:

```cmd
copy .env.example .env
```

Untuk Linux atau macOS:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Sesuaikan konfigurasi pada file `.env`:

```env
APP_NAME="Untung Kopi"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

APP_LOCALE=id
DB_CONNECTION=sqlite

KOPI_HITUNG_DARI=1
```

### Keterangan Konfigurasi KOPI_HITUNG_DARI

`KOPI_HITUNG_DARI` merupakan konfigurasi untuk menentukan jumlah pembelian terakhir yang digunakan sebagai dasar perhitungan biaya bahan baku.

Pengaturan ini dibuat agar aplikasi dapat menggunakan harga pembelian terakhir maupun rata-rata dari beberapa pembelian terakhir.

| Nilai | Metode Perhitungan                                             |
| ----- | -------------------------------------------------------------- |
| `1`   | Menggunakan satu pembelian terakhir.                           |
| `2`   | Menggunakan rata-rata tertimbang dari dua pembelian terakhir.  |
| `3`   | Menggunakan rata-rata tertimbang dari tiga pembelian terakhir. |

Contoh:

Mas Dimas melakukan tiga kali pembelian biji kopi dengan rincian:

| Pembelian |     Jumlah | Total Harga |
| --------- | ---------: | ----------: |
| Pertama   | 1.000 gram |   Rp200.000 |
| Kedua     | 1.000 gram |   Rp250.000 |
| Ketiga    | 1.000 gram |   Rp300.000 |

Hasil perhitungan:

- `KOPI_HITUNG_DARI=1`: Rp300/gram.
- `KOPI_HITUNG_DARI=2`: Rp275/gram.
- `KOPI_HITUNG_DARI=3`: Rp250/gram.

Perhitungan rata-rata menggunakan total harga seluruh pembelian yang dipilih dibagi total jumlah bahan dari pembelian tersebut.

**Konfigurasi default yang digunakan adalah:**

```env
KOPI_HITUNG_DARI=1
```

Pengaturan tersebut mengikuti ketentuan utama studi kasus, yaitu menggunakan harga pembelian terakhir. Jika ingin menggunakan rata-rata beberapa pembelian, nilai konfigurasi dapat diubah menjadi `2` atau `3`.

## Cara Menyiapkan Database

Aplikasi menggunakan SQLite sebagai database.

Buat file database apabila belum tersedia:

```text
database/database.sqlite
```

Jalankan migration untuk membuat seluruh tabel database sekaligus memasukkan data awal melalui seeder:

```bash
php artisan migrate --seed
```

Seeder akan membuat akun pemilik dan data contoh bahan, pembelian, bahan olahan, serta menu.

## Cara Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Buka browser dan akses:

```text
http://127.0.0.1:8000
```

## Cara Menjalankan Pengujian

Untuk menjalankan pengujian aplikasi, gunakan perintah:

```bash
php artisan test
```

Pengujian mencakup:

- Memastikan perhitungan modal menggunakan berat hasil pengolahan bahan.
- Memastikan pembelian baru memperbarui modal menu.
- Memastikan transaksi yang dikirim menggunakan token yang sama tidak tersimpan dua kali.

---

# 2. Akun Uji Coba

Aplikasi menyediakan satu akun pemilik kedai yang dapat digunakan untuk mengakses seluruh fitur.

| Role    | Email                                      | Password | Yang Bisa Dilakukan                                                                                                         |
| ------- | ------------------------------------------ | -------- | --------------------------------------------------------------------------------------------------------------------------- |
| Pemilik | [dimas@kopi.test](mailto\:dimas@kopi.test) | 123456   | Mengelola bahan, pembelian, bahan olahan, menu, resep, harga jual, penjualan, dan melihat laporan keuntungan atau kerugian. |

**Catatan:** Akun tersebut merupakan akun demo yang dibuat melalui Database Seeder. Gunakan kredensial ini untuk mencoba aplikasi setelah proses seeding berhasil.

---

# 3. Keputusan dan Asumsi

## Alasan Memilih Kasus

Saya memilih Kasus B karena perhitungan modal dan keuntungan merupakan hal penting dalam menjalankan usaha kedai kopi.

Dalam kegiatan operasional, perubahan harga bahan baku dapat memengaruhi biaya produksi setiap menu. Oleh karena itu, aplikasi ini dibuat untuk membantu pemilik kedai mengetahui modal sebenarnya per gelas, menghitung keuntungan atau kerugian, serta memantau hasil penjualan harian.

## Keputusan dan Asumsi Pengembangan

| Hal yang Kurang Jelas           | Keputusan Saya                                                                                       | Alasannya                                                                                     |
| ------------------------------- | ---------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| Satuan bahan baku               | Menggunakan gram, ml, dan pcs.                                                                       | Menyesuaikan satuan bahan yang digunakan dalam pembuatan minuman.                             |
| Perhitungan biaya bahan         | Total harga pembelian dibagi jumlah bahan yang dibeli.                                               | Untuk mendapatkan biaya per satuan bahan.                                                     |
| Bahan olahan                    | Biaya bahan asal dihitung berdasarkan berat hasil pengolahan.                                        | Agar biaya bubuk kopi memperhitungkan penyusutan selama proses penggilingan.                  |
| Perubahan harga bahan           | Menggunakan harga pembelian terakhir sebagai metode default.                                         | Mengikuti ketentuan utama dalam studi kasus.                                                  |
| Perhitungan harga rata-rata     | Menggunakan konfigurasi `KOPI_HITUNG_DARI` untuk menentukan jumlah pembelian terakhir yang dihitung. | Mendukung pengembangan lanjutan berupa rata-rata beberapa pembelian.                          |
| Perhitungan modal menu          | Modal dihitung berdasarkan jumlah seluruh takaran bahan dikalikan biaya per satuannya.               | Agar modal produksi setiap gelas dapat diketahui secara otomatis.                             |
| Perhitungan keuntungan          | Harga jual dikurangi modal per gelas.                                                                | Untuk mengetahui keuntungan atau kerugian setiap menu.                                        |
| Persentase keuntungan           | Keuntungan atau kerugian dibagi harga jual kemudian dikalikan 100%.                                  | Mengikuti rumus yang ditentukan dalam studi kasus.                                            |
| Pencegahan data duplikat        | Menggunakan UUID pada setiap formulir transaksi dan unique constraint pada database.                 | Untuk mencegah transaksi yang sama tersimpan lebih dari satu kali.                            |
| Perubahan modal menu            | Modal menu dihitung kembali berdasarkan data bahan dan pembelian terbaru ketika halaman menu dibuka. | Agar perubahan harga bahan langsung memengaruhi perhitungan modal.                            |
| Pencatatan penjualan            | Menyimpan harga jual dan modal per gelas ketika transaksi dicatat.                                   | Agar laba penjualan yang sudah tercatat tidak berubah ketika harga bahan mengalami perubahan. |
| Penjualan dengan tanggal mundur | Menggunakan modal pada saat transaksi dicatat.                                                       | Untuk menjaga nilai modal transaksi yang sudah tersimpan.                                     |
| Kesalahan input                 | Data pembelian, pengolahan, dan penjualan dapat dihapus untuk dilakukan koreksi.                     | Memudahkan pemilik memperbaiki kesalahan pencatatan.                                          |
| Pengguna aplikasi               | Menggunakan satu akun pemilik kedai.                                                                 | Menyesuaikan batasan kasus yang diberikan.                                                    |
| Pengelolaan stok                | Tidak mencatat sisa stok bahan baku.                                                                 | Karena pencatatan stok tidak termasuk kebutuhan utama studi kasus.                            |



# 4. Yang Belum Selesai

Pengembangan aplikasi difokuskan pada kebutuhan utama dalam Kasus B, serta beberapa fitur tambahan yang mendukung kegiatan operasional kedai kopi.

Fitur yang menjadi fokus aplikasi:

1. Pengelolaan data bahan baku.
2. Pencatatan pembelian bahan berdasarkan tanggal, jumlah, dan total harga.
3. Pengelolaan bahan olahan seperti biji kopi menjadi bubuk kopi.
4. Pengelolaan menu dan resep minuman.
5. Perhitungan modal per gelas secara otomatis.
6. Perhitungan keuntungan atau kerugian dalam rupiah dan persentase.
7. Pembaruan modal menu berdasarkan perubahan biaya bahan.
8. Pencegahan transaksi ganda menggunakan token unik dan unique constraint.
9. Saran harga jual berdasarkan target persentase keuntungan.
10. Pencatatan penjualan harian dan laporan laba kotor.

Beberapa pengembangan yang masih dapat ditambahkan pada versi berikutnya:

- Pengelolaan stok bahan baku secara real-time.
- Riwayat perubahan harga bahan berdasarkan periode.
- Pengelolaan banyak kedai atau banyak pengguna dengan hak akses berbeda.
- Laporan keuangan yang lebih lengkap, seperti laba bersih dan biaya operasional.

---

## Informasi Repository

**Nama Aplikasi:** Untung Rugi Kopi

**Studi Kasus:** Kasus B – Untung Rugi per Gelas Kopi

**Framework:** Laravel 12

**Repository GitHub:**

[https://github.com/adindakyla/untung-rugi-kopi](https://github.com/adindakyla/untung-rugi-kopi)

**Pengembang:** Adinda Kayla
