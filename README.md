# 🖥️ DevPulse — GitHub Dashboard Desktop App

> A cross-platform desktop application built with **Laravel 13** + **NativePHP** that gives developers a real-time view of their GitHub activity, repositories, commit history, and language stats — all in a native desktop window.

---

## 📸 Screenshot
<img width="1691" height="960" alt="Screenshot 2026-05-30 123001" src="https://github.com/user-attachments/assets/c8a1c8f3-52f2-46eb-825f-b5b7448e322a" />


---

## ✨ Features

| Feature | Description |
|---|---|
| 🔍 **Search & Filter** | Instantly search repos by name, filter by starred or forked |
| 📊 **Commit Activity Chart** | Bar chart of weekly commits over the last 12 weeks per repo |
| 💬 **Recent Commits** | View latest commits with author and date for any repo |
| 🗣️ **Language Breakdown** | Visual language bar showing your top languages across all repos |
| 📈 **Profile Stats** | Total repos, stars, forks, and followers at a glance |
| 🔔 **System Tray** | Runs in the system tray with quick-access menu |
| 💾 **API Caching** | GitHub API responses cached for 5 minutes to avoid rate limits |
| 🔄 **Refresh Control** | One-click cache clear and data reload |

---

## 🛠️ Tech Stack

- **[Laravel 13](https://laravel.com/)** — PHP framework (routing, HTTP client, caching, DI)
- **[NativePHP](https://nativephp.com/)** (`nativephp/desktop`) — Wraps Laravel as a native Electron desktop app
- **[Chart.js](https://www.chartjs.org/)** — Commit activity bar charts
- **[GitHub REST API v3](https://docs.github.com/en/rest)** — Data source for all repository and commit data
- **Blade Templates** — Server-side rendered views
- **Vanilla JS** — Search, filter, and dynamic data loading (no framework overhead)

---

## 🏗️ Architecture

```
devpulse/
├── app/
│   ├── Http/Controllers/
│   │   └── DashboardController.php   # Route handlers
│   ├── Providers/
│   │   └── NativeAppServiceProvider.php  # Window, tray, notifications
│   └── Services/
│       └── GitHubService.php         # GitHub API + caching layer
├── resources/views/
│   └── dashboard.blade.php           # Full UI (search, chart, commits)
├── routes/
│   └── web.php                       # App routes
└── config/
    └── services.php                  # GitHub token config
```

**Design Patterns used:**
- **Service Layer** — `GitHubService` abstracts all API calls away from controllers
- **Dependency Injection** — `GitHubService` injected into controller via constructor
- **Repository-style Caching** — All API calls are wrapped in `Cache::remember()`
- **Single Responsibility** — Each class has one clear job

---

## 🚀 Getting Started

### Prerequisites

| Tool | Version |
|---|---|
| PHP | 8.2+ |
| Composer | 2+ |
| Node.js | 18+ |
| npm | 9+ |

### Installation

**1. Clone the repo**
```bash
git clone https://github.com/YOUR_USERNAME/devpulse.git
cd devpulse
```

**2. Install PHP dependencies**
```bash
composer install
```

**3. Install NativePHP & Electron**
```bash
composer require nativephp/desktop
php artisan native:install
```
> ⏳ First install downloads Electron (~100MB) — allow 5–15 minutes depending on connection speed.

**4. Install frontend dependencies**
```bash
npm install
```

**5. Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
GITHUB_TOKEN=ghp_your_personal_access_token
GITHUB_USERNAME=your_github_username
```

> Get a token at: **GitHub → Settings → Developer Settings → Personal Access Tokens → Classic**
> Required scopes: `repo`, `read:user`

**6. Add GitHub config to `config/services.php`**
```php
'github' => [
    'token'    => env('GITHUB_TOKEN'),
    'username' => env('GITHUB_USERNAME'),
],
```

**7. Run the app**
```bash
php artisan native:serve
```

🎉 The app opens as a native desktop window!

---

## 📦 Build for Distribution

```bash
php artisan native:build
```

Output is placed in the `/dist` folder as:
- `.exe` — Windows installer
- `.dmg` — macOS disk image
- `.AppImage` — Linux

---

## 🔌 API Endpoints (Internal)

| Method | Route | Description |
|---|---|---|
| `GET` | `/` | Main dashboard view |
| `GET` | `/commits/{repo}` | Fetch latest commits for a repo |
| `GET` | `/commit-activity/{repo}` | Fetch 52-week commit activity |
| `POST` | `/cache/clear` | Flush all cached API responses |

---

## 💡 Key Implementation Details

### Caching Strategy
All GitHub API calls are cached using Laravel's file cache driver. Cache keys are generated from the URL + parameters using `md5()`, ensuring unique keys per request. TTL is 5 minutes by default.

```php
Cache::remember('github_' . md5($url . serialize($params)), 300, fn() => $response);
```

### Error Handling
All API calls use `.timeout(10)` and return `[]` on failure — the UI gracefully handles empty states without crashing.

### NativePHP Window
Configured in `NativeAppServiceProvider::boot()` with min-size constraints, system tray icon, and a boot notification.

---

## 🤝 Contributing

1. Fork the repo
2. Create a branch: `git checkout -b feature/your-feature`
3. Commit: `git commit -m 'Add some feature'`
4. Push: `git push origin feature/your-feature`
5. Open a Pull Request

---

## 📄 License

MIT License — feel free to use, modify, and distribute.

---

## 👨‍💻 Author

Built by **[Vivek Kumar](https://github.com/YOUR_USERNAME)** as a portfolio project demonstrating:
- Laravel service layer architecture
- NativePHP desktop integration
- GitHub API consumption
- Real-world caching patterns
- Clean, maintainable PHP code

---

> ⭐ If you find this useful, give it a star on GitHub!
