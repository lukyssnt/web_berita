# Website Portal PC IPNU IPPNU

Sistem Informasi dan Portal Berita Resmi Pimpinan Cabang IPNU IPPNU. Aplikasi ini dibangun menggunakan PHP Native yang ringan dan cepat, dengan antarmuka modern menggunakan Tailwind CSS.

## 🚀 Fitur Utama

### 👥 Portal Publik (Frontend)
- **Berita Terkini**: Menampilkan artikel berita terbaru dengan desain grid yang responsif.
- **Opini Pelajar**: Kolom khusus untuk tulisan opini dari anggota.
- **Agenda Kegiatan**: Jadwal kegiatan organisasi mendatang.
- **Galeri Foto**: Dokumentasi kegiatan.
- **Profil Organisasi**: Halaman statis (Sejarah, Visi Misi, Struktur).
- **Desain Modern**: Interaktif dan *mobile-friendly*.

### 🛠 Panel Admin (Dashboard)
- **Dashboard Statistik**: Ringkasan jumlah berita, kegiatan, dan opini.
- **Manajemen Konten**: 
    - Full CRUD untuk Berita/Artikel (dengan text editor WYSIWYG).
    - Manajemen Kategori Berita.
    - Manajemen Kegiatan, Galeri, dan Halaman Statis.
- **Role-Based Access Control (RBAC)**:
    - **Admin**: Akses penuh (Pengaturan, User, Approve Berita).
    - **Editor**: Bisa mengedit dan mempublikasikan berita.
    - **Penulis**: Hanya bisa menulis berita dengan status *Pending Review* (Moderasi).
- **Pengaturan Website**: Ganti Logo, Nama Situs, dan Kontak Organisasi langsung dari admin.
- **Notifikasi Pintar**: Notifikasi untuk Admin jika ada tulisan masuk dari Penulis.

## 🛠 Teknologi

- **Backend**: PHP Native (versi 8.0+)
- **Database**: MySQL
- **Frontend**: HTML5, Tailwind CSS (CDN)
- **Icons**: Bootstrap Icons
- **Editor**: CKEditor 5 (CDN)

## 📦 Panduan Instalasi

1.  **Persiapan Server**:
    - Pastikan XAMPP/Laragon sudah terinstall (PHP 8.0+ recommended).
    - Pastikan module `mysqli` aktif.

2.  **Setup Database**:
    - Buat database baru di phpMyAdmin, misal: `db_ipnu_ippnu`.
    - Import file `database.sql` yang ada di root folder proyek ini.

3.  **Konfigurasi Koneksi**:
    - Buka file `includes/db.php`.
    - Sesuaikan konfigurasi database:
      ```php
      $host = "localhost";
      $user = "root";
      $pass = "";
      $db_name = "db_ipnu_ippnu";
      ```

4.  **Akses Website**:
    - Halaman Publik: `http://localhost/folder_proyek/`
    - Halaman Admin: `http://localhost/folder_proyek/admin/`

## 🔑 Akun Default

Gunakan akun berikut untuk login pertama kali:

| Role | Username | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | `admin123` | Akses Penuh |

> **PENTING**: Segera ganti password default setelah login melalui menu **Profile Saya > Ganti Password**.

## 📂 Struktur Folder

- `/admin` : Halaman panel admin (backend).
- `/includes` : File konfigurasi DB dan layout umum (header/footer).
- `/uploads` : Direktori penyimpanan gambar user, berita, dan logo.
- `index.php` : Halaman utama (Landing Page).
- `detail.php` : Halaman baca berita.

## 📝 Catatan Pengembang

Jika ingin menambahkan fitur baru, pastikan untuk:
1.  Menambahkan kolom database yang diperlukan di `database.sql`.
2.  Menggunakan fungsi `mysqli_real_escape_string()` untuk keamanan input.
3.  Memastikan *File Permissions* folder `/uploads` adalah Writeable.

---
*Dikembangkan dengan ❤️ untuk IPNU IPPNU.*
