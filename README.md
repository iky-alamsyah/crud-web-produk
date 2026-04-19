# CRUD Data Produk (Laravel)

## Deskripsi

Project ini adalah aplikasi web sederhana yang dibuat menggunakan Laravel. Aplikasi ini digunakan untuk mengelola data parfum dengan fitur CRUD (Create, Read, Update, Delete).

Melalui aplikasi ini, pengguna bisa menambahkan data produk toko Mega Vape, melihat data yang sudah tersimpan, mengubah data, dan juga menghapus data yang tidak diperlukan.

Aplikasi ini dibuat sebagai tugas pembelajaran untuk memahami dasar penggunaan Laravel, PHP, dan MySQL.

---

## Tujuan

Tujuan dari pembuatan project ini adalah:

* Memahami cara kerja CRUD pada aplikasi web  
* Belajar menggunakan framework Laravel  
* Mengetahui cara menghubungkan aplikasi dengan database  
* Melatih pembuatan tampilan sederhana  

---

## Fitur

Fitur yang tersedia dalam aplikasi ini:

* Menampilkan data produk  
* Menambahkan data produk  
* Mengedit data produk
* Menghapus data produk  

---

## Teknologi yang Digunakan

Beberapa teknologi yang digunakan dalam project ini:

* PHP  
* Laravel  
* MySQL  
* XAMPP  

---

## Struktur Database

Database yang digunakan adalah **crud_produk**.

Tabel yang dipakai yaitu `products`, dengan field:

* id  
* nama_produk 
* harga  
* stok
* created_at  
* updated_at  

---

## Cara Menjalankan Project (XAMPP)

Langkah-langkah menjalankan project:

1. Jalankan **XAMPP**, lalu aktifkan Apache dan MySQL

2. Buka terminal / CMD, lalu masuk ke folder project:
   cd C:\xampp3\htdocs\crud-web

3. Install dependency:
   composer install

4. Copy file environment:
   cp .env.example .env
   php artisan key:generate

5. Buat database di phpMyAdmin dengan nama:
   db_parfum

6. Atur database di file .env:
   DB_DATABASE=crud_produk
   DB_USERNAME=root
   DB_PASSWORD=

7. Jalankan migrasi:
   php artisan migrate

8. Jalankan server:
   php artisan serve

9. Buka browser dan akses:
    http://127.0.0.1:8000/products

---

## Cara Penggunaan

* Klik tombol **Tambah Data** untuk menambahkan data produk
* Isi form yang tersedia lalu klik **Simpan**  
* Gunakan tombol **Edit** untuk mengubah data  
* Gunakan tombol **Hapus** untuk menghapus data  

---

## Catatan

Project ini masih sederhana dan bisa dikembangkan lagi, misalnya dengan menambahkan fitur upload gambar atau memperbaiki tampilan agar lebih menarik.

---

## Pembuat

Nama  : Mhd. Ripky Alamsyah Hsb
Kelas : A3