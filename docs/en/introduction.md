# 🍮 Introduction

> **Sweeten Your PHP Development.**

Caramel is a lightweight, elegant, and developer-friendly PHP framework designed to help you build modern web applications with clean architecture and minimal configuration.

Whether you're building a simple website, REST API, or a scalable web application, Caramel provides the essentials without unnecessary complexity.

---

## ✨ Features

- 🚀 **Lightweight and fast** — Minimal footprint, maximum performance
- 🧩 **MVC architecture** — Clean separation of concerns
- 🛣️ **Simple and flexible routing** — Define routes with ease, including dynamic parameters
- 🔧 **Environment configuration** — `.env` based configuration
- 🛡️ **Middleware support** — Filter and process requests
- 🎨 **Caramel Template Engine** — Unique directives: `@template`, `@recipe`, `@taste`, `@include`
- 📦 **Composer support** — Integrate third-party packages

---

## 📦 Requirements

- PHP 8.2 or higher
- Apache with `mod_rewrite` enabled (or equivalent)
- Composer (optional, for package management)

---

## 🚀 Installation

### Via Composer

```bash
composer create-project caramel/framework my-app
```

### Via Git Clone

```bash
git clone https://github.com/your-username/caramel.git
cd caramel
composer install
```

### Manual Download

1. Download the Caramel framework source code
2. Extract it into your web server's document root
3. Ensure `.htaccess` is properly configured

---

## ▶️ Running the Application

### Using Laragon / XAMPP / WAMP

Place the project folder inside your web server's document root (e.g., `www/` for Laragon) and access it via browser:

```
http://localhost/Caramel
```

### Using PHP Built-in Server

```bash
php -S localhost:8000
```

Then visit:

```
http://localhost:8000
```

---

## ⚙️ How It Works

Caramel follows a simple request lifecycle:

1. All requests are routed through [`index.php`](../../index.php) via [`.htaccess`](../../.htaccess)
2. Core system files ([`Route.php`](../../system/Route.php) and [`View.php`](../../system/View.php)) are loaded
3. Route definitions from [`routers/web.php`](../../routers/web.php) are registered
4. The `route::dispatch()` method matches the current request to a registered route
5. The corresponding controller method is called
6. The controller returns a rendered view to the browser

---

## 🌱 Philosophy

Caramel embraces a simple philosophy:

- **Keep things lightweight** — No bloat, just essentials
- **Write clean and readable code** — Code should be self-documenting
- **Avoid unnecessary magic** — Be explicit and transparent
- **Stay flexible** — Adapt to your needs, not the other way around
- **Make development enjoyable** — Like caramel transforms simple sugar into something richer

---

## 📖 Documentation Index

| Document | Description |
|----------|-------------|
| [Introduction](introduction.md) | Overview, installation, and philosophy |
| [Directory Structure](directory-structure.md) | Project folder organization |
| [Routing](routing.md) | Defining and managing routes |
| [Controllers](controllers.md) | Handling request logic |
| [Views & Templating](views.md) | Rendering pages with the Caramel template engine |

---

## 📄 License

Caramel Framework is open-sourced software licensed under the **MIT License**.
