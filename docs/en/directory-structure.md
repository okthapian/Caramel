# 📁 Directory Structure

Caramel follows a clean and intuitive directory structure. Each folder has a specific purpose, making it easy to navigate and maintain your project.

---

## 📂 Overview

```
Caramel/
├── assets/                  # Static assets (CSS, JS, images)
│   ├── css/                 # Stylesheets
│   ├── js/                  # JavaScript files
│   └── image/               # Image files
│
├── controllers/             # Controller classes
│   ├── web.php              # WebController (general pages)
│   ├── blog.php             # BlogController (blog pages)
│   └── contact.php          # ContactController (contact pages)
│
├── docs/                    # Documentation
│   ├── en/                  # English documentation
│   └── id/                  # Indonesian documentation
│
├── languages/               # Language/translation files
│
├── libraries/               # Third-party or custom libraries
│
├── logs/                    # Application log files
│
├── routers/                 # Route definitions
│   └── web.php              # Web routes
│
├── system/                  # Core framework files
│   ├── Route.php            # Routing engine
│   └── View.php             # View/template engine
│
├── views/                   # View files
│   ├── components/          # Reusable components (header, footer, etc.)
│   │   ├── header.php       # Header component
│   │   └── footer.php       # Footer component
│   ├── pages/               # Page view files
│   │   ├── index.php        # Homepage
│   │   ├── about.php        # About page
│   │   ├── blog.php         # Blog listing page
│   │   ├── blog-show.php    # Single blog post
│   │   ├── contact.php      # Contact page
│   │   └── services.php     # Services page
│   └── templates/           # Layout templates
│       └── client.php       # Main client layout
│
├── .env.example             # Environment configuration template
├── .gitignore               # Git ignore rules
├── .htaccess                # Apache URL rewrite rules
├── index.php                # Application entry point
└── ReadMe.md                # Project README
```

---

## 📄 Key Files Explained

### [`index.php`](../../index.php) — Entry Point

The single entry point for all HTTP requests. Apache's `.htaccess` rewrites all URLs to this file. It:

1. Defines the `BASE_PATH` constant
2. Loads the core system files (`View.php` and `Route.php`)
3. Loads route definitions from `routers/web.php`
4. Calls `route::dispatch()` to handle the request

### [`.htaccess`](../../.htaccess) — URL Rewriting

Configures Apache `mod_rewrite` to redirect all requests (except existing files and directories) to `index.php`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
</IfModule>
```

### [`system/Route.php`](../../system/Route.php) — Routing Engine

The core routing class that registers routes and dispatches requests to the appropriate controller method.

### [`system/View.php`](../../system/View.php) — Template Engine

The view rendering engine with Caramel's unique template directives (`@template`, `@recipe`, `@taste`, `@include`).

---

## 📂 Directory Details

### `controllers/`

Contains controller classes that handle the business logic for each route. Controller files are named in lowercase (e.g., `web.php`, `blog.php`) and contain classes following the `PascalCase` + `Controller` convention (e.g., `WebController`, `BlogController`).

### `routers/`

Contains route definition files. Currently supports `web.php` for web routes. Routes map URL patterns to controller methods.

### `views/`

Organized into three subdirectories:

| Subdirectory | Purpose |
|-------------|---------|
| `pages/` | Individual page views rendered by controllers |
| `templates/` | Layout templates that wrap page content |
| `components/` | Reusable UI components (header, footer, sidebar, etc.) |

### `assets/`

Static files served directly by the web server. Organized into `css/`, `js/`, and `image/` subdirectories.

### `languages/`

Reserved for translation/localization files for multi-language support.

### `libraries/`

Reserved for third-party libraries or custom utility classes.

### `logs/`

Reserved for application log files (errors, debug info, etc.).

---

## 📖 Related Documentation

- [Introduction](introduction.md)
- [Routing](routing.md)
- [Controllers](controllers.md)
- [Views & Templating](views.md)
