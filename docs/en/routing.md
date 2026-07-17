# 🛣️ Routing

Routing in Caramel is simple and expressive. Routes map incoming HTTP requests to specific controller methods, allowing you to define your application's URL structure cleanly.

---

## 📍 Where to Define Routes

All web routes are defined in [`routers/web.php`](../../routers/web.php). This file is automatically loaded by the framework's entry point ([`index.php`](../../index.php)).

---

## 📝 Basic Syntax

```php
route::get($path, [$name, $handler]);
```

| Parameter | Type | Description |
|-----------|------|-------------|
| `$path` | `string` | The URL pattern (e.g., `/`, `/about`, `/blog/{slug}`) |
| `$name` | `string` | A unique name for the route (e.g., `'homepage'`, `'blog.show'`) |
| `$handler` | `string` | Controller and method in format `'controller:method'` |

---

## 🔧 HTTP Methods

Caramel supports all common HTTP methods:

```php
route::get('/path',    ['name', 'controller:method']);   // GET request
route::post('/path',   ['name', 'controller:method']);   // POST request
route::put('/path',    ['name', 'controller:method']);   // PUT request
route::delete('/path', ['name', 'controller:method']);   // DELETE request
route::patch('/path',  ['name', 'controller:method']);   // PATCH request
```

---

## 📌 Route Examples

### Static Routes

Routes with fixed URL paths:

```php
// Homepage
route::get('/', ['homepage', 'web:index']);

// About page
route::get('/about', ['about', 'web:about']);

// Services page
route::get('/services', ['services', 'web:services']);
```

### Dynamic Routes (with Parameters)

Routes with dynamic segments using `{parameter}` placeholders:

```php
// Blog detail page — {slug} is a dynamic parameter
route::get('/blog/{slug}', ['blog.show', 'blog:show']);
```

The `{slug}` placeholder will match any value in the URL and pass it as an argument to the controller method:

- `/blog/getting-started` → `BlogController::show('getting-started')`
- `/blog/my-first-post` → `BlogController::show('my-first-post')`

### Multiple Parameters

You can define routes with multiple dynamic segments:

```php
route::get('/blog/{category}/{slug}', ['blog.show', 'blog:show']);
```

Parameters are passed to the controller method in order:

- `/blog/tutorial/getting-started` → `BlogController::show('tutorial', 'getting-started')`

### POST Routes (Form Handling)

Handle form submissions with POST routes:

```php
route::get('/contact', ['contact', 'contact:index']);        // Show form
route::post('/contact', ['contact.store', 'contact:store']); // Handle submission
```

---

## 🔍 How Handler Strings Work

The handler string follows the format `'controller:method'`:

| Handler | Controller File | Class Name | Method |
|---------|----------------|------------|--------|
| `'web:index'` | `controllers/web.php` | `WebController` | `index()` |
| `'web:about'` | `controllers/web.php` | `WebController` | `about()` |
| `'blog:index'` | `controllers/blog.php` | `BlogController` | `index()` |
| `'blog:show'` | `controllers/blog.php` | `BlogController` | `show($slug)` |
| `'contact:index'` | `controllers/contact.php` | `ContactController` | `index()` |
| `'contact:store'` | `controllers/contact.php` | `ContactController` | `store()` |

**Naming convention:**
- Controller file: `controllers/{name}.php` (lowercase)
- Class name: `{Name}Controller` (PascalCase + "Controller" suffix)

---

## 🔄 Route Dispatch Lifecycle

When a request comes in, `route::dispatch()` performs the following steps:

1. **Get request info** — Reads the HTTP method and URI from `$_SERVER`
2. **Clean the URI** — Removes query strings and normalizes slashes
3. **Match routes** — Iterates through registered routes to find a match
4. **Extract parameters** — If the route has `{param}` placeholders, extracts values from the URI
5. **Load controller** — Requires the controller file from `controllers/` directory
6. **Instantiate & call** — Creates a new controller instance and calls the matched method
7. **Output response** — If the method returns a string, it's echoed to the browser
8. **404 fallback** — If no route matches, a 404 error page is displayed

---

## ⚠️ Error Handling

Caramel provides clear error messages for common routing issues:

| Error | Status Code | Cause |
|-------|-------------|-------|
| Page Not Found | `404` | No route matched the request URI |
| Controller file not found | `500` | The controller file doesn't exist in `controllers/` |
| Controller class not found | `500` | The file exists but the class name doesn't match convention |
| Method not found | `500` | The controller class doesn't have the specified method |

---

## 📋 Complete Route File Example

Here's a complete example of a [`routers/web.php`](../../routers/web.php) file:

```php
<?php

// Homepage
route::get('/', ['homepage', 'web:index']);

// Static pages
route::get('/about', ['about', 'web:about']);
route::get('/services', ['services', 'web:services']);

// Contact (GET = show form, POST = handle submission)
route::get('/contact', ['contact', 'contact:index']);
route::post('/contact', ['contact.store', 'contact:store']);

// Blog
route::get('/blog', ['blog', 'blog:index']);
route::get('/blog/{slug}', ['blog.show', 'blog:show']);
```

---

## 📖 Related Documentation

- [Introduction](introduction.md)
- [Controllers](controllers.md)
- [Views & Templating](views.md)
- [Directory Structure](directory-structure.md)
