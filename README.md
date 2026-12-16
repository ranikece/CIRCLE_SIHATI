<p align="center">
  <img src="assets/Image/logo.png" alt="Logo SI-HATI" width="110">
</p>

<h1 align="center">SI-HATI</h1>
<p align="center"><strong>Sistem Informasi Kesehatan Mental Terintegrasi</strong></p>
<p align="center">Project UAP Praktikum Cloud Computing — Universitas Lampung</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white" alt="MySQL 8.0">
  <img src="https://img.shields.io/badge/Apache-Web_Server-D22128?logo=apache&logoColor=white" alt="Apache">
  <img src="https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?logo=javascript&logoColor=black" alt="JavaScript">
  <img src="https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white" alt="Docker Compose">
</p>

## Tentang Project

SI-HATI merupakan sistem informasi berbasis web yang menyediakan edukasi kesehatan mental, relaksasi mandiri, jurnal harian digital, informasi kegiatan, dan kontak bantuan. Aplikasi dikembangkan untuk membantu mahasiswa dan remaja memperoleh informasi serta mencatat kondisi emosional secara mandiri.

Project ini menerapkan *Dockerization* dengan memisahkan web server dan database ke dalam dua container. Docker Compose digunakan untuk mengelola proses build image, startup container, komunikasi antarlayanan, dan penyimpanan data secara persisten. Aplikasi dapat dijalankan tanpa bergantung pada web server maupun MySQL lokal Laragon atau XAMPP.

## Fitur Aplikasi

| Fitur | Deskripsi |
| --- | --- |
| Autentikasi | Registrasi, login, logout, dan pengelolaan sesi pengguna. |
| Edukasi kesehatan mental | Informasi mengenai kesehatan mental dan pentingnya mencari bantuan profesional. |
| Relaksasi mandiri | Latihan pernapasan, grounding, dan afirmasi positif interaktif. |
| E-Diary | Menambahkan, melihat, memfilter, dan menghapus catatan jurnal pribadi berdasarkan tanggal dan suasana hati. |
| Info kegiatan | Menampilkan informasi kegiatan kesehatan mental dari database. |
| Kontak darurat | Direktori kontak dan informasi bantuan kesehatan mental. |
| Dashboard admin | Pengelolaan kegiatan, termasuk tambah, edit, hapus, dan status publikasi. Lihat catatan skema database di bawah. |

## Teknologi

| Komponen | Teknologi |
| --- | --- |
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP Native 8.3 |
| Web server | Apache |
| Database | MySQL 8.0 |
| Koneksi database | PDO dan pdo_mysql |
| Containerization | Docker dan Docker Compose |
| Autentikasi | PHP Session dan password hashing |

## Arsitektur Docker

```mermaid
flowchart TD
    U[Browser: localhost:5500] -->|HTTP 5500:80| W
    H[HeidiSQL / MySQL Client] -->|TCP 3307:3306| D
    subgraph Docker[Docker Compose - sihati_default]
        W[sihati_web - Apache + PHP 8.3]
        D[(sihati_db - MySQL 8.0)]
        W -->|PDO - db:3306| D
        D --> V[(mysql_data)]
    end
```

Browser mengirim permintaan HTTP ke container `sihati_web`. PHP menangani autentikasi, jurnal, dan data kegiatan melalui controller dan model. PHP terhubung ke service `db` melalui jaringan internal Docker menggunakan PDO. Data disimpan oleh MySQL dalam named volume `mysql_data`.

### Layanan Docker

| Service | Container | Image | Port host:container |
| --- | --- | --- | --- |
| `web` | `sihati_web` | Build dari `php:8.3-apache` | `5500:80` |
| `db` | `sihati_db` | `mysql:8.0` | `3307:3306` |

### Implementasi Docker

| Komponen | Implementasi |
| --- | --- |
| Dockerfile | Membangun image web berbasis PHP 8.3 dan Apache. |
| Docker Compose | Mendefinisikan service web dan database. |
| Network | Jaringan default Compose (`sihati_default` jika nama project `sihati`). |
| Port mapping | Menghubungkan port host dengan port layanan di dalam container. |
| Named volume | `mysql_data` untuk mempertahankan data MySQL. |
| Bind mount | Direktori project dipasang ke `/var/www/html` pada container web. |
| Environment variable | Mengatur nama database, host, port, username, dan password. |
| Healthcheck | Memeriksa kesiapan MySQL sebelum service web dijalankan melalui `depends_on`. |
| SQL initialization | Mengimpor `si_hati.sql` melalui `/docker-entrypoint-initdb.d/` saat volume database pertama kali diinisialisasi. |

### Konfigurasi Dockerfile

```dockerfile
FROM php:8.3-apache
RUN docker-php-ext-install pdo pdo_mysql
RUN a2enmod rewrite
WORKDIR /var/www/html
COPY . /var/www/html
RUN chown -R www-data:www-data /var/www/html
EXPOSE 80
```

Dockerfile menggunakan base image PHP dengan Apache, memasang ekstensi koneksi MySQL, mengaktifkan modul rewrite, menyalin source code, mengatur kepemilikan file, dan mendeklarasikan port HTTP internal 80.

## Struktur Project

```text
SIHATI/
├── assets/                 # CSS, JavaScript, dan gambar
├── controller/
│   ├── auth/               # Registrasi, login, logout, dan sesi
│   ├── diary/              # Pengelolaan jurnal
│   ├── kegiatan/           # Pengelolaan kegiatan
│   └── users/              # Endpoint pengelolaan pengguna
├── model/                  # Koneksi database, autentikasi, respons
├── views/
│   └── pages/              # Halaman aplikasi
├── .dockerignore
├── .gitignore
├── .env.example
├── database_update.sql
├── docker-compose.yml
├── Dockerfile
├── index.html
├── si_hati.sql
└── README.md
```

File `.env` dibuat secara lokal dan tidak disertakan dalam repository.

## Cara Menjalankan Aplikasi

### 1. Persiapan

- Instal [Docker Desktop](https://www.docker.com/products/docker-desktop/) (Windows/macOS) atau Docker Engine dengan Docker Compose (Linux).
- Untuk Windows, gunakan Linux containers dan aktifkan WSL 2 apabila diperlukan.
- Clone atau unduh repository ini melalui tombol **Code** di GitHub, kemudian buka folder yang berisi `docker-compose.yml` melalui VS Code.
- Pastikan Docker Engine sudah berjalan. Tidak perlu menjalankan Apache atau MySQL Laragon dan tidak perlu menggunakan ekstensi Live Server.

Cek instalasi Docker:

```bash
docker --version
docker compose version
```

### 2. Konfigurasi Environment

Salin `.env.example` menjadi `.env` apabila file `.env` belum tersedia.

Windows (PowerShell):

```powershell
Copy-Item .env.example .env
```

Linux/macOS/Git Bash:

```bash
cp .env.example .env
```

Isi `.env` dengan konfigurasi berikut untuk instalasi baru:

```env
APP_URL=http://localhost:5500
SIHATI_DB_HOST=db
SIHATI_DB_PORT=3306
SIHATI_DB_NAME=si_hati
SIHATI_DB_USER=root
SIHATI_DB_PASS=GANTI_DENGAN_PASSWORD_LOKAL
SESSION_TIMEOUT_SECONDS=300
```

Ganti `GANTI_DENGAN_PASSWORD_LOKAL` dengan password lokal pilihan sendiri. Jika database Docker sudah pernah dibuat, gunakan password yang sesuai dengan database tersebut. Mengubah `.env` saja tidak otomatis mengubah password MySQL pada volume yang sudah diinisialisasi.

### 3. Pastikan konfigurasi port

Pada `docker-compose.yml`, pastikan port service web dan database sesuai konfigurasi terbaru:

```yaml
# Pada service web
ports:
  - "5500:80"
```

```yaml
# Pada service db
ports:
  - "3307:3306"
```

Port `5500` digunakan untuk akses website dari browser. Port `3307` digunakan untuk akses MySQL dari komputer host. Koneksi PHP di dalam Docker tetap menggunakan `db:3306`.

### 4. Build Image dan Jalankan Container

Jalankan perintah berikut dari direktori utama project:

```bash
docker compose up -d --build
```

Perintah tersebut membangun image aplikasi, menyiapkan network dan volume, serta menjalankan kedua service. Pada inisialisasi database pertama, MySQL mengimpor file `si_hati.sql` secara otomatis. Gunakan dump SQL yang sudah dibersihkan dari data pribadi dan hanya berisi skema serta data contoh yang aman.

Periksa status container:

```bash
docker compose ps
```

Hasil yang diharapkan:

| Container | Status | Port |
| --- | --- | --- |
| `sihati_web` | Up | `5500->80/tcp` |
| `sihati_db` | Up (healthy) | `3307->3306/tcp` |

### 5. Akses Website

Buka **[http://localhost:5500](http://localhost:5500)** melalui browser.

| Halaman | URL |
| --- | --- |
| Beranda | http://localhost:5500/ |
| Registrasi | http://localhost:5500/views/pages/register.html |
| Login | http://localhost:5500/views/pages/login.html |
| E-Diary | http://localhost:5500/views/pages/ediary.html |
| Info kegiatan | http://localhost:5500/views/pages/info-kegiatan.html |
| Dashboard admin | http://localhost:5500/views/pages/admin-dashboard.html |

Beberapa halaman membutuhkan login, dan dashboard admin membutuhkan role `admin`.

> **Penting:** Port 5500 sekarang dilayani Apache di dalam Docker, bukan Live Server VS Code. Live Server tidak mengeksekusi backend PHP.

## Database

Nama database: `si_hati`.

| Tabel | Fungsi |
| --- | --- |
| `users` | Menyimpan akun, password hash, role, dan status pengguna. |
| `diaries` | Menyimpan catatan jurnal dan suasana hati pengguna. |
| `kegiatan` | Menyimpan data kegiatan dan status publikasinya. |
| `kegiatan_registrations` | Struktur data relasi pengguna dan kegiatan; pendaftaran melalui frontend belum terintegrasi. |

```mermaid
erDiagram
    USERS ||--o{ DIARIES : memiliki
    USERS ||--o{ KEGIATAN_REGISTRATIONS : mendaftar
    KEGIATAN ||--o{ KEGIATAN_REGISTRATIONS : memiliki
```

### Mengakses Database melalui HeidiSQL

Buat koneksi MySQL TCP/IP baru dengan konfigurasi berikut:

| Pengaturan | Nilai |
| --- | --- |
| Hostname / IP | `127.0.0.1` |
| Port | `3307` |
| Username | `root` |
| Password | Sesuai `SIHATI_DB_PASS` di `.env` |
| Database | `si_hati` |

Buka database `si_hati`, pilih tabel, lalu pilih tab **Data**. Tekan F5 untuk memperbarui tampilan setelah menambahkan data melalui website.

MySQL Docker terpisah dari MySQL lokal Laragon. Data dari kedua instance tidak otomatis tersinkronisasi.

### Mengakses Database melalui Terminal

```bash
docker compose exec db mysql -u root -p si_hati
```

Masukkan password database, lalu jalankan query berikut:

```sql
SHOW TABLES;
SELECT id, username, email FROM users ORDER BY id DESC;
SELECT id, user_id, title, diary_date FROM diaries ORDER BY id DESC;
SELECT id, title, category, status FROM kegiatan;
```

Gunakan `EXIT;` untuk keluar dari MySQL.

### Catatan Skema untuk Dashboard Admin

Pada dump SQL versi source yang diperiksa, tabel `kegiatan` belum memiliki kolom `image` yang digunakan oleh `controller/kegiatan/save.php`. Sebelum mendemonstrasikan tambah/edit kegiatan, periksa terlebih dahulu:

```sql
SHOW COLUMNS FROM kegiatan LIKE 'image';
```

Jika kolom tersebut belum ada, jalankan:

```sql
ALTER TABLE kegiatan ADD COLUMN image VARCHAR(255) NOT NULL DEFAULT '';
```

Sertakan kolom yang sama pada skema `si_hati.sql` agar instalasi baru tidak memerlukan perbaikan manual. Jika sudah ada, jangan menjalankan ALTER lagi. Endpoint daftar kegiatan pada versi ini juga belum mengembalikan kolom `image`.

Untuk membuat akun admin lokal, registrasikan akun percobaan melalui website, kemudian ubah role akun tersebut pada database:

```sql
UPDATE users SET role = 'admin'
WHERE email = 'admin-demo@example.com';
```

Ganti email contoh dengan email akun percobaan yang sudah terdaftar. Logout lalu login kembali agar sesi memperoleh role terbaru.

## Pengujian dan Demonstrasi UAP

1. Tampilkan konfigurasi `Dockerfile` dan `docker-compose.yml`.
2. Jalankan `docker compose up -d --build` untuk membangun image dan menjalankan container.
3. Tampilkan hasil `docker compose ps` serta kedua container pada Docker Desktop.
4. Buka website di `http://localhost:5500`.
5. Registrasikan akun percobaan, login, dan buat satu catatan E-Diary menggunakan data dummy.
6. Periksa data baru pada tabel `users` dan `diaries` menggunakan HeidiSQL atau terminal MySQL.
7. Jelaskan port mapping, jaringan internal, healthcheck, dan penyimpanan data melalui volume. Untuk membuktikan persistensi, jalankan `docker compose down` dan `docker compose up -d`, lalu cek kembali data yang telah dibuat.

## Perintah Docker

| Perintah | Fungsi |
| --- | --- |
| `docker compose up -d --build` | Build image dan jalankan container di background. |
| `docker compose ps` | Lihat status dan port container. |
| `docker compose images` | Lihat image yang digunakan. |
| `docker compose logs --tail 50 web` | Periksa log web/PHP. |
| `docker compose logs --tail 50 db` | Periksa log database. |
| `docker compose stop` | Hentikan service tanpa menghapus container. |
| `docker compose start` | Jalankan kembali container yang dihentikan. |
| `docker compose down` | Hapus container dan network Compose tanpa menghapus named volume. |
| `docker volume ls` | Lihat volume Docker. |
| `docker network ls` | Lihat jaringan Docker. |

Jangan gunakan `docker compose down -v` jika ingin mempertahankan data. Opsi `-v` dapat menghapus volume MySQL dan seluruh data di dalamnya.

## Troubleshooting

| Kendala | Solusi |
| --- | --- |
| Docker daemon tidak terhubung | Buka Docker Desktop dan pastikan engine berjalan. |
| Port 5500 sudah dipakai | Matikan Live Server atau aplikasi lain yang memakai port tersebut. |
| Port 3307 sudah dipakai | Hentikan layanan yang menggunakan port tersebut atau sesuaikan port host database dan koneksi HeidiSQL. |
| Website terbuka tetapi PHP tidak berjalan | Pastikan website diakses melalui Apache Docker, bukan Live Server. |
| Data baru tidak muncul di HeidiSQL | Pastikan koneksi menggunakan port 3307 dan refresh tab Data. |
| Login database gagal | Periksa password yang digunakan saat MySQL pertama kali diinisialisasi dan konfigurasi `.env`. |
| Database belum siap | Periksa `docker compose ps` dan log service `db`. |
| Perubahan SQL tidak diterapkan | SQL inisialisasi hanya otomatis berjalan saat volume database kosong. Terapkan perubahan skema yang diperlukan pada database yang sudah ada. |

## Catatan Keamanan dan Pengembangan

- Jangan commit `.env`, kredensial, akun asli, password hash, atau catatan jurnal pribadi. Gunakan `.gitignore`, `.env.example`, dan SQL yang telah disanitasi.
- Jika rahasia sudah pernah diunggah, ganti kredensial tersebut; `.gitignore` tidak menghapus riwayat commit. Jika `.env` sudah dilacak Git, gunakan `git rm --cached .env` sebelum commit berikutnya.
- Bind mount seluruh project menempatkan file lokal (termasuk `.env` dan SQL) di bawah document root Apache. `.gitignore` dan `.dockerignore` tidak melindungi file dari akses HTTP pada bind mount. Sebelum publikasi/deployment, pisahkan file internal dari document root atau blokir aksesnya melalui konfigurasi Apache, dan verifikasi bahwa file tersebut tidak bisa diunduh melalui browser. Gunakan hanya di lingkungan pengembangan yang terkontrol.
- Password akun menggunakan password hashing; hash SHA-256 jurnal bukan enkripsi isi jurnal.
- Pendaftaran kegiatan belum terhubung dengan tabel `kegiatan_registrations`. Endpoint manajemen pengguna sudah tersedia, tetapi belum memiliki antarmuka dashboard yang terintegrasi pada versi source yang diperiksa.
- Project ini ditujukan untuk pembelajaran, bukan deployment produksi. Informasi kontak bantuan perlu diverifikasi sebelum digunakan secara publik.

## Status Implementasi

Konfigurasi README ini mengikuti source SI-HATI dan perubahan port lokal terbaru. Berdasarkan output Docker Compose pada pengujian lokal, image web berhasil dibangun, `sihati_web` berjalan di port 5500, dan `sihati_db` berstatus healthy dengan port host 3307. Koneksi HeidiSQL ke database `si_hati` juga telah ditampilkan. Pengujian seluruh fitur dan instalasi ulang dari repository bersih perlu dilakukan sebelum pengumpulan UAP.

---

**SI-HATI — UAP Praktikum Cloud Computing, Universitas Lampung (2026).**

Aplikasi ini merupakan sarana edukasi dan dukungan mandiri, bukan alat diagnosis atau pengganti layanan tenaga kesehatan profesional.
