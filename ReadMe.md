# 🍮 Caramel Framework

> **Sweeten Your PHP Development.**

Caramel is a lightweight, elegant, and developer-friendly PHP framework designed to help you build modern web applications with clean architecture and minimal configuration.

Whether you're building a simple website, REST API, or a scalable web application, Caramel provides the essentials without unnecessary complexity.

---

## ✨ Features

- 🚀 Lightweight and fast
- 🧩 MVC architecture
- 🛣️ Simple and flexible routing
- 📦 Composer support
- 🔧 Environment configuration
- 🗄️ Database abstraction
- 🛡️ Middleware support
- 📄 Blade-like template engine *(coming soon)*
- 🔐 Authentication *(planned)*
- 🧪 Testing support *(planned)*

---

## 📦 Requirements

- PHP 8.2 or higher
- Composer

---

## 🚀 Installation

```bash
composer create-project caramel/framework my-app
```

Or clone the repository:

```bash
git clone https://github.com/your-username/caramel.git
cd caramel
composer install
```

---

## ▶️ Running the Development Server

```bash
php caramel serve
```

Or using PHP's built-in server:

```bash
php -S localhost:8000 -t public
```

Visit:

```
http://localhost:8000
```

---

## 📁 Project Structure

```
app/
 ├── Controllers/
 ├── Models/
 ├── Middleware/
 ├── Services/

bootstrap/

config/

public/
 └── index.php

routes/
 └── web.php

storage/

vendor/
```

---

## 🛣️ Routing

```php
use Caramel\Routing\Route;

Route::get('/', function () {
    return 'Hello Caramel!';
});

Route::get('/about', [AboutController::class, 'index']);
```

---

## 🎮 Controller

```php
namespace App\Controllers;

class HomeController
{
    public function index()
    {
        return view('home');
    }
}
```

---

## 🎨 View

```php
<h1>Welcome to Caramel Framework</h1>
```

---

## ⚙️ Configuration

Configuration files are stored in the `config` directory.

Example:

```php
return [
    'app_name' => 'Caramel',
    'debug' => true,
];
```

---

## 🌱 Philosophy

Caramel embraces a simple philosophy:

- Keep things lightweight.
- Write clean and readable code.
- Avoid unnecessary magic.
- Stay flexible.
- Make development enjoyable.

Like caramel transforms simple sugar into something richer, Caramel transforms plain PHP into clean and maintainable applications.

---

## 📖 Documentation

Documentation is currently under development.

Stay tuned!

---

## 🤝 Contributing

Contributions are welcome!

1. Fork this repository
2. Create your feature branch

```bash
git checkout -b feature/amazing-feature
```

3. Commit your changes

```bash
git commit -m "Add amazing feature"
```

4. Push to your branch

```bash
git push origin feature/amazing-feature
```

5. Open a Pull Request

---

## 🗺️ Roadmap

- [ ] Dependency Injection Container
- [ ] ORM
- [ ] Queue System
- [ ] Event Dispatcher
- [ ] Scheduler
- [ ] Authentication
- [ ] Authorization
- [ ] Mail
- [ ] Cache
- [ ] Session
- [ ] Validation
- [ ] CLI Commands
- [ ] Testing Utilities
- [ ] API Resources
- [ ] WebSocket Support

---

## 📄 License

Caramel Framework is open-sourced software licensed under the **MIT License**.

---

<div align="center">

### 🍮 Caramel Framework

**Sweeten Your PHP Development.**

Built with ❤️ by the Caramel Community.

</div>