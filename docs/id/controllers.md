# 🎮 Controller

Controller di Caramel adalah bagian sentral dari arsitektur MVC. Controller menangani request yang masuk, memproses logika bisnis, dan mengembalikan response (biasanya berupa view yang di-render).

---

## 📍 Lokasi Controller

Semua file controller disimpan di direktori [`controllers/`](../../controllers/):

```
controllers/
├── web.php        # WebController — halaman umum
├── blog.php       # BlogController — halaman blog
└── contact.php    # ContactController — halaman kontak
```

---

## 📝 Membuat Controller

Controller adalah kelas PHP sederhana dengan method yang menangani route tertentu. Ikuti konvensi berikut:

| Konvensi | Aturan | Contoh |
|----------|--------|--------|
| Nama file | Huruf kecil | `web.php`, `blog.php`, `product.php` |
| Nama kelas | PascalCase + akhiran `Controller` | `WebController`, `BlogController`, `ProductController` |
| Nama method | camelCase | `index()`, `show()`, `store()` |

### Controller Dasar

```php
<?php

class WebController
{
    public function index()
    {
        return View::render('index');
    }

    public function about()
    {
        return View::render('about');
    }

    public function services()
    {
        return View::render('services');
    }
}
```

Controller ini menangani tiga route, masing-masing mengembalikan view yang di-render.

---

## 🔗 Menghubungkan Controller ke Route

Controller dihubungkan ke route melalui string handler di [`routers/web.php`](../../routers/web.php):

```php
// Format: route::method($path, [$name, 'controller:method']);

route::get('/',         ['homepage', 'web:index']);
route::get('/about',    ['about',    'web:about']);
route::get('/services', ['services', 'web:services']);
```

String handler `'web:index'` memberitahu router untuk:
1. Memuat file `controllers/web.php`
2. Membuat instance `WebController`
3. Memanggil method `index()`

---

## 📦 Menerima Parameter Route

Ketika route memiliki parameter dinamis (misalnya, `{slug}`), parameter tersebut secara otomatis diteruskan sebagai argumen ke method controller:

### Definisi Route

```php
route::get('/blog/{slug}', ['blog.show', 'blog:show']);
```

### Method Controller

```php
<?php

class BlogController
{
    public function index()
    {
        return View::render('blog');
    }

    public function show($slug)
    {
        // $slug berisi nilai dari URL
        // misalnya, untuk /blog/getting-started, $slug = 'getting-started'

        // Anda bisa mengambil post dari database:
        // $post = Blog::where('slug', $slug)->first();

        return View::render('blog-show');
    }
}
```

### Parameter Ganda

Untuk route dengan beberapa parameter:

```php
route::get('/blog/{category}/{slug}', ['blog.show', 'blog:show']);
```

```php
public function show($category, $slug)
{
    // $category = parameter pertama
    // $slug = parameter kedua
    // Parameter diteruskan sesuai urutan kemunculannya di URL
}
```

---

## 📬 Menangani Pengiriman Form

Gunakan method terpisah untuk menampilkan form (GET) dan memproses pengiriman (POST):

### Definisi Route

```php
route::get('/contact',  ['contact',       'contact:index']);
route::post('/contact', ['contact.store', 'contact:store']);
```

### Controller

```php
<?php

class ContactController
{
    public function index()
    {
        return View::render('contact');
    }

    public function store()
    {
        // Akses data form melalui $_POST
        $name    = $_POST['name'] ?? '';
        $email   = $_POST['email'] ?? '';
        $message = $_POST['message'] ?? '';

        // Validasi input
        // Simpan ke database
        // Kirim notifikasi email

        return View::render('contact');
    }
}
```

---

## 🎨 Mengembalikan View

Controller biasanya mengembalikan view yang di-render menggunakan method `View::render()`:

```php
// Render halaman sederhana
return View::render('index');

// Render dengan data (diteruskan ke view)
return View::render('blog-show', [
    'title' => 'Postingan Blog Saya',
    'content' => 'Ini adalah konten postingan...',
]);
```

Nama view sesuai dengan file di `views/pages/`:

| Nama View | Path File |
|-----------|-----------|
| `'index'` | `views/pages/index.php` |
| `'about'` | `views/pages/about.php` |
| `'blog'` | `views/pages/blog.php` |
| `'blog-show'` | `views/pages/blog-show.php` |
| `'contact'` | `views/pages/contact.php` |

---

## 🔍 Mengembalikan Response String

Controller juga bisa mengembalikan string biasa, yang akan langsung di-output:

```php
public function healthCheck()
{
    return 'OK';
}

public function apiData()
{
    header('Content-Type: application/json');
    return json_encode(['status' => 'success', 'data' => []]);
}
```

---

## 📋 Contoh Controller Lengkap

Berikut contoh controller dengan fitur lengkap:

```php
<?php

class ProductController
{
    /**
     * Tampilkan semua produk
     */
    public function index()
    {
        return View::render('products');
    }

    /**
     * Tampilkan satu produk
     */
    public function show($id)
    {
        // Ambil produk berdasarkan ID
        return View::render('product-show');
    }

    /**
     * Tampilkan form buat produk
     */
    public function create()
    {
        return View::render('product-create');
    }

    /**
     * Simpan produk baru
     */
    public function store()
    {
        $name  = $_POST['name'] ?? '';
        $price = $_POST['price'] ?? 0;

        // Validasi dan simpan...

        return View::render('product-create');
    }
}
```

Dengan route yang sesuai:

```php
route::get('/products',          ['products',        'product:index']);
route::get('/products/create',   ['products.create', 'product:create']);
route::post('/products',         ['products.store',  'product:store']);
route::get('/products/{id}',     ['products.show',   'product:show']);
```

---

## ⚠️ Error Umum

| Error | Penyebab | Solusi |
|-------|----------|--------|
| Controller file not found | File tidak ada di `controllers/` | Buat file dengan nama yang benar |
| Controller class not found | Nama kelas tidak sesuai konvensi | Gunakan format `{Nama}Controller` (PascalCase) |
| Method not found | Method tidak ada di kelas | Tambahkan method ke kelas controller |

---

## 📖 Dokumentasi Terkait

- [Routing](routing.md)
- [View & Templating](views.md)
- [Struktur Direktori](directory-structure.md)
- [Pengenalan](introduction.md)
