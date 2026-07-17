# 🍮 Pengenalan

> **Maniskan Pengembangan PHP Anda.**

Caramel adalah framework PHP yang ringan, elegan, dan ramah developer yang dirancang untuk membantu Anda membangun aplikasi web modern dengan arsitektur bersih dan konfigurasi minimal.

Baik Anda sedang membangun website sederhana, REST API, atau aplikasi web yang skalabel, Caramel menyediakan hal-hal esensial tanpa kompleksitas yang tidak perlu.

---

## ✨ Fitur

- 🚀 **Ringan dan cepat** — Footprint minimal, performa maksimal
- 🧩 **Arsitektur MVC** — Pemisahan tanggung jawab yang bersih
- 🛣️ **Routing sederhana dan fleksibel** — Definisikan route dengan mudah, termasuk parameter dinamis
- 🔧 **Konfigurasi environment** — Berbasis `.env`
- 🛡️ **Dukungan middleware** — Filter dan proses request
- 🎨 **Caramel Template Engine** — Direktif unik: `@template`, `@recipe`, `@taste`, `@include`
- 📦 **Dukungan Composer** — Integrasikan paket pihak ketiga

---

## 📦 Persyaratan

- PHP 8.2 atau lebih tinggi
- Apache dengan `mod_rewrite` aktif (atau yang setara)
- Composer (opsional, untuk manajemen paket)

---

## 🚀 Instalasi

### Melalui Composer

```bash
composer create-project caramel/framework my-app
```

### Melalui Git Clone

```bash
git clone https://github.com/your-username/caramel.git
cd caramel
composer install
```

### Download Manual

1. Download source code framework Caramel
2. Ekstrak ke document root web server Anda
3. Pastikan `.htaccess` terkonfigurasi dengan benar

---

## ▶️ Menjalankan Aplikasi

### Menggunakan Laragon / XAMPP / WAMP

Letakkan folder proyek di dalam document root web server Anda (misalnya, `www/` untuk Laragon) dan akses melalui browser:

```
http://localhost/Caramel
```

### Menggunakan PHP Built-in Server

```bash
php -S localhost:8000
```

Kemudian kunjungi:

```
http://localhost:8000
```

---

## ⚙️ Cara Kerja

Caramel mengikuti siklus request yang sederhana:

1. Semua request diarahkan melalui [`index.php`](../../index.php) via [`.htaccess`](../../.htaccess)
2. File inti sistem ([`Route.php`](../../system/Route.php) dan [`View.php`](../../system/View.php)) dimuat
3. Definisi route dari [`routers/web.php`](../../routers/web.php) didaftarkan
4. Method `route::dispatch()` mencocokkan request saat ini dengan route yang terdaftar
5. Method controller yang sesuai dipanggil
6. Controller mengembalikan view yang di-render ke browser

---

## 🌱 Filosofi

Caramel menganut filosofi sederhana:

- **Tetap ringan** — Tidak ada bloat, hanya hal esensial
- **Tulis kode yang bersih dan mudah dibaca** — Kode harus menjelaskan dirinya sendiri
- **Hindari magic yang tidak perlu** — Eksplisit dan transparan
- **Tetap fleksibel** — Beradaptasi dengan kebutuhan Anda, bukan sebaliknya
- **Buat pengembangan menyenangkan** — Seperti karamel mengubah gula sederhana menjadi sesuatu yang lebih kaya

---

## 📖 Indeks Dokumentasi

| Dokumen | Deskripsi |
|---------|-----------|
| [Pengenalan](introduction.md) | Gambaran umum, instalasi, dan filosofi |
| [Struktur Direktori](directory-structure.md) | Organisasi folder proyek |
| [Routing](routing.md) | Mendefinisikan dan mengelola route |
| [Controller](controllers.md) | Menangani logika request |
| [View & Templating](views.md) | Merender halaman dengan Caramel template engine |

---

## 📄 Lisensi

Caramel Framework adalah perangkat lunak open-source yang dilisensikan di bawah **MIT License**.
