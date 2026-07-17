# 🎨 Views & Templating

Caramel features a unique and intuitive template engine with sweet-themed directives. It supports layout inheritance, content sections, and reusable components — all without complex syntax.

---

## 📍 View File Locations

Views are organized into three directories:

```
views/
├── pages/         # Individual page views
├── templates/     # Layout templates
└── components/    # Reusable UI components
```

| Directory | Purpose | Example |
|-----------|---------|---------|
| `pages/` | Page content rendered by controllers | `index.php`, `about.php`, `blog.php` |
| `templates/` | Layout wrappers (HTML skeleton) | `client.php` |
| `components/` | Reusable partials | `header.php`, `footer.php` |

---

## 📝 Rendering Views

Views are rendered from controllers using the `View::render()` method:

```php
// Basic rendering
return View::render('index');

// Rendering with data
return View::render('blog-show', [
    'title' => 'My Post',
    'content' => 'Post content here...',
]);
```

The view name maps to a file in `views/pages/`:

- `'index'` → `views/pages/index.php`
- `'blog-show'` → `views/pages/blog-show.php`

---

## 🍮 Caramel Template Directives

Caramel uses four special directives for its template system:

| Directive | Purpose | Used In |
|-----------|---------|---------|
| `@template('name')` | Extend a layout template | Page views |
| `@recipe('name')` ... `@endrecipe` | Define a content section | Page views |
| `@taste('name')` | Output a section's content | Templates |
| `@include('name')` | Include a component | Anywhere |

---

### 🏗️ `@template('name')` — Extend a Layout

Declares that a page view should be wrapped inside a layout template. Place this at the **top** of your view file.

```php
@template('client')
```

This tells the engine to load `views/templates/client.php` as the layout.

---

### 📦 `@recipe('name')` ... `@endrecipe` — Define Content Sections

Defines a named content block that will be injected into the template layout. You can define multiple recipes in a single view.

```php
@recipe('content')

<h1>Welcome to Caramel</h1>
<p>This is the page content.</p>

@endrecipe
```

You can have multiple sections:

```php
@recipe('title')
My Page Title
@endrecipe

@recipe('content')
<h1>Page Content</h1>
<p>This is the main content area.</p>
@endrecipe

@recipe('sidebar')
<ul>
    <li>Link 1</li>
    <li>Link 2</li>
</ul>
@endrecipe
```

---

### 🍽️ `@taste('name')` — Output a Section

Used inside layout templates to output the content defined by `@recipe` in the page view. Think of it as "tasting" the recipe — consuming and displaying the content.

```html
<html>
<head>
    <title>@taste('title')</title>
</head>
<body>
    <header>
        @include('header')
    </header>

    <main>
        @taste('content')
    </main>

    <aside>
        @taste('sidebar')
    </aside>

    <footer>
        @include('footer')
    </footer>
</body>
</html>
```

If a `@taste('name')` doesn't have a matching `@recipe('name')`, it outputs an empty string.

---

### 📎 `@include('name')` — Include a Component

Includes a reusable component file from `views/components/`. Useful for headers, footers, navigation, and other shared UI elements.

```php
@include('header')
@include('footer')
```

This loads:
- `views/components/header.php`
- `views/components/footer.php`

If the component file is not found, a hidden HTML comment is rendered:
```html
<!-- Component not found: name -->
```

---

## 📋 Complete Example

### Template Layout — `views/templates/client.php`

```html
<html>
<head>
    <title>Caramel Framework</title>
</head>
<body>

    @taste('content')

</body>
</html>
```

### Page View — `views/pages/index.php`

```php
@template('client')

@recipe('content')

<h1>Welcome to Caramel</h1>

<p>This page is rendered using Caramel templates.</p>

@endrecipe
```

### Rendered Output

```html
<html>
<head>
    <title>Caramel Framework</title>
</head>
<body>

<h1>Welcome to Caramel</h1>

<p>This page is rendered using Caramel templates.</p>

</body>
</html>
```

---

## 🔄 Template Rendering Flow

```
1. Controller calls View::render('index')
2. Engine reads views/pages/index.php
3. Detects @template('client') → loads views/templates/client.php
4. Extracts @recipe('content') block from the page view
5. Replaces @taste('content') in the template with the recipe content
6. Processes any @include() directives
7. Returns the final HTML string
```

---

## 📄 Views Without Templates

If a view file does **not** use `@template()`, it is rendered directly without any layout wrapping:

```php
<!-- views/pages/simple.php -->
<h1>Simple Page</h1>
<p>This page has no layout template.</p>
```

Any `@include()` directives inside it will still be processed.

---

## 🧩 Components

Components are small, reusable view files stored in `views/components/`. They are ideal for:

- Navigation bars
- Headers and footers
- Sidebars
- Alert messages
- Any repeated UI element

### Creating a Component

Create a file in `views/components/`:

```html
<!-- views/components/header.php -->
<header>
    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/blog">Blog</a>
        <a href="/contact">Contact</a>
    </nav>
</header>
```

### Using a Component

Include it anywhere using `@include()`:

```php
@template('client')

@recipe('content')

@include('header')

<h1>Page Title</h1>
<p>Page content goes here.</p>

@include('footer')

@endrecipe
```

---

## 🔍 View Helper Methods

The `View` class provides these static methods:

| Method | Description |
|--------|-------------|
| `View::render($name, $data)` | Render a page view with optional data |
| `View::renderComponent($name)` | Render a component file |
| `View::exists($name)` | Check if a view file exists |

### Check if a View Exists

```php
if (View::exists('blog-show')) {
    return View::render('blog-show');
} else {
    return '<h1>Page not found</h1>';
}
```

---

## ⚠️ Common Errors

| Error | Cause | Solution |
|-------|-------|----------|
| View not found (500) | File doesn't exist in `views/pages/` | Create the view file |
| Template not found (500) | Template file doesn't exist in `views/templates/` | Create the template file |
| Component not found | Component file missing in `views/components/` | Create the component file (renders HTML comment) |
| Empty section | `@taste('name')` has no matching `@recipe('name')` | Add the corresponding `@recipe` block in the page view |

---

## 📖 Related Documentation

- [Controllers](controllers.md)
- [Routing](routing.md)
- [Directory Structure](directory-structure.md)
- [Introduction](introduction.md)
