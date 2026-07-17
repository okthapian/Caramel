# 🎮 Controllers

Controllers in Caramel are the central part of the MVC architecture. They handle incoming requests, process business logic, and return responses (usually rendered views).

---

## 📍 Where Controllers Live

All controller files are stored in the [`controllers/`](../../controllers/) directory:

```
controllers/
├── web.php        # WebController — general pages
├── blog.php       # BlogController — blog pages
└── contact.php    # ContactController — contact pages
```

---

## 📝 Creating a Controller

A controller is a simple PHP class with methods that handle specific routes. Follow these conventions:

| Convention | Rule | Example |
|-----------|------|---------|
| File name | Lowercase | `web.php`, `blog.php`, `product.php` |
| Class name | PascalCase + `Controller` suffix | `WebController`, `BlogController`, `ProductController` |
| Method names | camelCase | `index()`, `show()`, `store()` |

### Basic Controller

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

This controller handles three routes, each returning a rendered view.

---

## 🔗 Connecting Controllers to Routes

Controllers are connected to routes via the handler string in [`routers/web.php`](../../routers/web.php):

```php
// Format: route::method($path, [$name, 'controller:method']);

route::get('/',         ['homepage', 'web:index']);
route::get('/about',    ['about',    'web:about']);
route::get('/services', ['services', 'web:services']);
```

The handler string `'web:index'` tells the router:
1. Load the file `controllers/web.php`
2. Instantiate `WebController`
3. Call the `index()` method

---

## 📦 Receiving Route Parameters

When a route contains dynamic parameters (e.g., `{slug}`), they are automatically passed as arguments to the controller method:

### Route Definition

```php
route::get('/blog/{slug}', ['blog.show', 'blog:show']);
```

### Controller Method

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
        // $slug contains the value from the URL
        // e.g., for /blog/getting-started, $slug = 'getting-started'

        // You could fetch a post from the database:
        // $post = Blog::where('slug', $slug)->first();

        return View::render('blog-show');
    }
}
```

### Multiple Parameters

For routes with multiple parameters:

```php
route::get('/blog/{category}/{slug}', ['blog.show', 'blog:show']);
```

```php
public function show($category, $slug)
{
    // $category = first parameter
    // $slug = second parameter
    // Parameters are passed in the order they appear in the URL
}
```

---

## 📬 Handling Form Submissions

Use separate methods for displaying forms (GET) and processing submissions (POST):

### Route Definition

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
        // Access form data via $_POST
        $name    = $_POST['name'] ?? '';
        $email   = $_POST['email'] ?? '';
        $message = $_POST['message'] ?? '';

        // Validate input
        // Save to database
        // Send email notification

        return View::render('contact');
    }
}
```

---

## 🎨 Returning Views

Controllers typically return rendered views using the `View::render()` method:

```php
// Render a simple page
return View::render('index');

// Render with data (passed to the view)
return View::render('blog-show', [
    'title' => 'My Blog Post',
    'content' => 'This is the post content...',
]);
```

The view name corresponds to a file in `views/pages/`:

| View Name | File Path |
|-----------|-----------|
| `'index'` | `views/pages/index.php` |
| `'about'` | `views/pages/about.php` |
| `'blog'` | `views/pages/blog.php` |
| `'blog-show'` | `views/pages/blog-show.php` |
| `'contact'` | `views/pages/contact.php` |

---

## 🔍 Returning String Responses

Controllers can also return plain strings, which will be output directly:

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

## 📋 Complete Controller Example

Here's a full-featured controller example:

```php
<?php

class ProductController
{
    /**
     * Display all products
     */
    public function index()
    {
        return View::render('products');
    }

    /**
     * Display a single product
     */
    public function show($id)
    {
        // Fetch product by ID
        return View::render('product-show');
    }

    /**
     * Show create product form
     */
    public function create()
    {
        return View::render('product-create');
    }

    /**
     * Store a new product
     */
    public function store()
    {
        $name  = $_POST['name'] ?? '';
        $price = $_POST['price'] ?? 0;

        // Validate and save...

        return View::render('product-create');
    }
}
```

With corresponding routes:

```php
route::get('/products',          ['products',        'product:index']);
route::get('/products/create',   ['products.create', 'product:create']);
route::post('/products',         ['products.store',  'product:store']);
route::get('/products/{id}',     ['products.show',   'product:show']);
```

---

## ⚠️ Common Errors

| Error | Cause | Solution |
|-------|-------|----------|
| Controller file not found | File missing in `controllers/` | Create the file with the correct name |
| Controller class not found | Class name doesn't follow convention | Use `{Name}Controller` format (PascalCase) |
| Method not found | Method doesn't exist in the class | Add the method to the controller class |

---

## 📖 Related Documentation

- [Routing](routing.md)
- [Views & Templating](views.md)
- [Directory Structure](directory-structure.md)
- [Introduction](introduction.md)
