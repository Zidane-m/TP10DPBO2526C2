# TP10DPBO2526C2 - Sistem Manajemen Kedai Kopi (MVVM)

## Janji

> Saya Muhammad Zidan Mirza Fedrieka dengan NIM 2507692 mengerjakan Tugas Praktikum 10 dalam mata kuliah Desain Pemrograman Berorientasi Objek untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

---

## Desain Program

Aplikasi ini adalah **Sistem Manajemen Kedai Kopi** yang dibangun menggunakan PHP Native dengan arsitektur **Model-View-ViewModel (MVVM)** dan **Pure HTML View**.

### Pembagian Lapisan MVVM

1. **Model (`project/Models/`)**
   - Bertanggung jawab atas seluruh akses ke database MySQL menggunakan PDO dan *prepared statement*.
   - Terdiri atas 4 kelas: `KategoriModel`, `MenuModel`, `PelangganModel`, dan `PesananModel`.
   - Setiap kelas menyediakan operasi `getAll()`, `getById()`, `create()`, `update()`, dan `delete()`.

2. **ViewModel (`project/ViewModels/`)**
   - Menjadi penghubung antara Model dan View.
   - Mengambil data dari Model, menyusun baris tabel HTML dan opsi `<select>`, memformat angka harga ke rupiah, menghitung total harga pesanan, membersihkan teks dengan `htmlspecialchars()`, lalu melakukan *data binding* ke template HTML menggunakan `file_get_contents()` dan `str_replace()`.
   - Terdiri atas 4 kelas: `KategoriViewModel`, `MenuViewModel`, `PelangganViewModel`, dan `PesananViewModel`.

3. **View (`project/Views/`)**
   - Menggunakan berkas `.html` murni tanpa tag `<?php ... ?>`.
   - Hanya berisi struktur antarmuka dan *placeholder* berbentuk `{{...}}` yang akan diisi oleh ViewModel.
   - Terdiri atas `layout.html` serta pasangan `*_list.html` dan `*_form.html` untuk keempat entitas.

4. **Entry Point (`project/index.php`) & Konfigurasi (`project/config/database.php`)**
   - `config/database.php` menyediakan objek koneksi `$pdo`.
   - `index.php` membaca parameter `?entity=...&action=...` (`list`, `add`, `edit`, `save`, `update`, `delete`) lalu memanggil ViewModel yang sesuai.

---

## Skema Database

Database `kedai_kopi_db` (berkas SQL: `project/database/kedai_kopi.sql`) memiliki **4 tabel** dan **3 relasi *Primary Key - Foreign Key***:

1. **`kategori`**
   - `id` (`INT`, PK, `AUTO_INCREMENT`)
   - `nama_kategori` (`VARCHAR(100)`)
   - `deskripsi` (`VARCHAR(200)`)

2. **`menu`**
   - `id` (`INT`, PK, `AUTO_INCREMENT`)
   - `id_kategori` (`INT`, FK -> `kategori.id`, `ON DELETE CASCADE`)
   - `nama_menu` (`VARCHAR(100)`)
   - `harga` (`INT`)

3. **`pelanggan`**
   - `id` (`INT`, PK, `AUTO_INCREMENT`)
   - `nama_pelanggan` (`VARCHAR(100)`)
   - `no_hp` (`VARCHAR(30)`)

4. **`pesanan`**
   - `id` (`INT`, PK, `AUTO_INCREMENT`)
   - `id_menu` (`INT`, FK -> `menu.id`, `ON DELETE CASCADE`)
   - `id_pelanggan` (`INT`, FK -> `pelanggan.id`, `ON DELETE CASCADE`)
   - `jumlah` (`INT`)
   - `tanggal_pesan` (`DATE`)

```mermaid
erDiagram
    KATEGORI ||--o{ MENU : "memiliki"
    MENU ||--o{ PESANAN : "dipesan pada"
    PELANGGAN ||--o{ PESANAN : "membuat"

    KATEGORI {
        int id PK
        varchar nama_kategori
        varchar deskripsi
    }
    MENU {
        int id PK
        int id_kategori FK
        varchar nama_menu
        int harga
    }
    PELANGGAN {
        int id PK
        varchar nama_pelanggan
        varchar no_hp
    }
    PESANAN {
        int id PK
        int id_menu FK
        int id_pelanggan FK
        int jumlah
        date tanggal_pesan
    }
```

---

## Alur Program

1. Pengguna membuka `index.php` (secara default diarahkan ke `entity=kategori&action=list`).
2. `index.php` menginisialisasi Model dan ViewModel sesuai parameter `entity`.
3. Untuk tampilan (`list`, `add`, `edit`), ViewModel mengambil data dari Model, menyiapkan HTML yang sudah disanitasi, mengganti *placeholder* `{{...}}` pada berkas di `Views/`, dan menampilkan hasilnya ke browser.
4. Untuk perubahan data (`save`, `update`, `delete`), `index.php` meneruskan input ke metode ViewModel, ViewModel memanggil metode Model untuk mengeksekusi kueri PDO, lalu browser diarahkan kembali (`header('Location: ...')`) ke halaman daftar entitas terkait.

---

## Struktur Direktori

```
TP10DPBO2526C2/
├── project/
│   ├── assets/
│   │   └── style.css
│   ├── config/
│   │   └── database.php
│   ├── database/
│   │   └── kedai_kopi.sql
│   ├── Models/
│   │   ├── KategoriModel.php
│   │   ├── MenuModel.php
│   │   ├── PelangganModel.php
│   │   └── PesananModel.php
│   ├── ViewModels/
│   │   ├── KategoriViewModel.php
│   │   ├── MenuViewModel.php
│   │   ├── PelangganViewModel.php
│   │   └── PesananViewModel.php
│   ├── Views/
│   │   ├── layout.html
│   │   ├── kategori_list.html
│   │   ├── kategori_form.html
│   │   ├── menu_list.html
│   │   ├── menu_form.html
│   │   ├── pelanggan_list.html
│   │   ├── pelanggan_form.html
│   │   ├── pesanan_list.html
│   │   └── pesanan_form.html
│   └── index.php
├── dokumentasi/
│   └── Screenrecord_TP10.mp4
└── README.md
```

---

## Cara Menjalankan

1. Nyalakan layanan MySQL (misalnya melalui Laragon atau XAMPP).
2. Impor berkas `project/database/kedai_kopi.sql` ke MySQL.
3. Sesuaikan kredensial pada `project/config/database.php` jika diperlukan (default: `localhost`, user `root`, password kosong).
4. Jalankan server lokal dari direktori `project/`:
   ```bash
   php -S localhost:8000
   ```
5. Buka `http://localhost:8000/index.php` di browser.

---

## Dokumentasi

Rekaman layar (*screen record*) pengujian seluruh fitur CRUD (Kategori, Menu, Pelanggan, dan Pesanan) tersedia pada tautan berikut:

- [Screenrecord_TP10.mp4](dokumentasi/Screenrecord_TP10.mp4)
