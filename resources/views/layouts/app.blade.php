<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Berita') - Portal Berita</title>
    <style>
        :root {
            --bg: #f4f6f9;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --border: #e2e8f0;
            --border-strong: #cbd5e1;
            --text: #0f172a;
            --text-secondary: #334155;
            --muted: #64748b;
            --primary: #1e3a8a;
            --primary-hover: #172554;
            --primary-soft: #eff6ff;
            --primary-border: #bfdbfe;
            --danger: #b91c1c;
            --danger-hover: #991b1b;
            --danger-soft: #fef2f2;
            --danger-border: #fecaca;
            --success: #065f46;
            --success-soft: #ecfdf5;
            --success-border: #a7f3d0;
            --radius-sm: 8px;
            --radius: 12px;
            --radius-lg: 16px;
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05);
            --shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: "Inter", "Segoe UI", system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            margin: 0;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            color: var(--primary);
            text-decoration: none;
            transition: color 0.15s ease;
        }
        a:hover { color: var(--primary-hover); text-decoration: underline; }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 20;
            box-shadow: var(--shadow-sm);
        }

        .container {
            width: 100%;
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 0.5rem 1rem;
            flex-wrap: wrap;
            min-height: 64px;
            padding: 0.5rem 0;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--text);
            letter-spacing: -0.02em;
            margin-right: 0.75rem;
        }
        .brand:hover { color: var(--primary); text-decoration: none; }

        .brand-mark {
            width: 32px;
            height: 32px;
            border-radius: var(--radius-sm);
            background: var(--primary);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            font-weight: 800;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            flex-wrap: wrap;
        }

        .nav a.nav-link {
            padding: 0.45rem 0.85rem;
            border-radius: var(--radius-sm);
            font-size: 0.93rem;
            font-weight: 500;
            color: var(--text-secondary);
        }
        .nav a.nav-link:hover {
            background: var(--surface-soft);
            color: var(--text);
            text-decoration: none;
        }
        .nav a.nav-link.active {
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }

        .nav .right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .user-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            font-size: 0.86rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .main-content {
            flex: 1;
            padding: 1.75rem 0 2.5rem;
        }

        .site-footer {
            background: var(--surface);
            border-top: 1px solid var(--border);
            padding: 1.25rem 0;
            font-size: 0.86rem;
            color: var(--muted);
        }

        .inline { display: inline; }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.35rem;
            box-shadow: var(--shadow-sm);
        }

        .card-hover {
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
            border-color: var(--border-strong);
        }

        .row {
            display: grid;
            gap: 1.25rem;
            grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
        }

        .news-grid {
            display: grid;
            gap: 1.25rem;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        }

        .news-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-sm);
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
        }
        .news-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
            border-color: var(--border-strong);
        }
        .news-card-img {
            width: 100%;
            height: 185px;
            object-fit: cover;
            display: block;
            background: var(--surface-soft);
        }
        .news-card-body {
            padding: 1.15rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .muted { color: var(--muted); }
        .text-sm { font-size: 0.88rem; }

        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            background: var(--primary-soft);
            color: var(--primary);
            border: 1px solid var(--primary-border);
        }

        .btn, button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 600;
            line-height: 1.2;
            padding: 0.58rem 1.05rem;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-strong);
            background: var(--surface);
            color: var(--text);
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        .btn:hover, button:hover {
            background: var(--surface-soft);
            border-color: #94a3b8;
            text-decoration: none;
        }

        .btn-primary, button[type="submit"].btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            color: #ffffff;
        }
        .btn-primary:hover, button[type="submit"].btn-primary:hover {
            background: var(--primary-hover);
            border-color: var(--primary-hover);
            color: #ffffff;
        }

        .btn-danger {
            background: var(--danger-soft);
            border-color: var(--danger-border);
            color: var(--danger);
        }
        .btn-danger:hover {
            background: var(--danger);
            border-color: var(--danger);
            color: #ffffff;
        }

        .btn-sm {
            padding: 0.38rem 0.72rem;
            font-size: 0.82rem;
        }

        .flash {
            background: var(--success-soft);
            border: 1px solid var(--success-border);
            color: var(--success);
            padding: 0.75rem 1rem;
            border-radius: var(--radius-sm);
            margin: 1rem 0;
            font-weight: 500;
        }

        .error {
            background: var(--danger-soft);
            border: 1px solid var(--danger-border);
            color: var(--danger);
            padding: 0.85rem 1rem;
            border-radius: var(--radius-sm);
            margin: 1rem 0;
        }
        .error ul { margin: 0.35rem 0 0 1.2rem; padding: 0; }

        form label {
            display: block;
            margin-top: 1rem;
            margin-bottom: 0.35rem;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        input[type=text], input[type=url], input[type=email],
        input[type=password], textarea {
            width: 100%;
            padding: 0.62rem 0.8rem;
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 0.95rem;
            color: var(--text);
            background: var(--surface);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.12);
        }

        textarea { resize: vertical; line-height: 1.6; }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.15rem;
        }
        .section-header h2, .section-header h3 { margin: 0; }

        .article-list {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }

        .article-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.9rem 1rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--surface);
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .article-item:hover {
            border-color: var(--border-strong);
            background: var(--surface-soft);
        }

        .article-item-main {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            min-width: 0;
            flex: 1;
        }

        .article-thumb {
            width: 72px;
            height: 52px;
            border-radius: 6px;
            object-fit: cover;
            flex-shrink: 0;
            background: var(--surface-soft);
        }

        .article-item-actions {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-shrink: 0;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            list-style: none;
            padding: 0;
            margin: 1.35rem 0 0;
            flex-wrap: wrap;
        }
        .pagination li a, .pagination li span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 0.65rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--surface);
            color: var(--text-secondary);
            font-size: 0.88rem;
            font-weight: 500;
            text-decoration: none;
        }
        .pagination li a:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-soft);
        }
        .pagination li.active span {
            background: var(--primary);
            border-color: var(--primary);
            color: #ffffff;
            font-weight: 700;
        }
        .pagination li.disabled span {
            color: #94a3b8;
            background: var(--surface-soft);
            cursor: not-allowed;
        }

        .auth-wrap { max-width: 440px; margin: 1.25rem auto; }
        .form-wrap { max-width: 740px; margin: 0 auto; }
        .article-wrap { max-width: 800px; margin: 0 auto; }

        @media (max-width: 640px) {
            .article-item { flex-direction: column; align-items: flex-start; }
            .article-item-actions { width: 100%; justify-content: flex-end; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="container">
            @include('partials.nav')
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container" style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: .5rem;">
            <span><strong>Portal Berita</strong> &mdash; Praktikum Pemrograman Web (Laravel 12)</span>
            <span>Sistem Manajemen Artikel &amp; Autentikasi</span>
        </div>
    </footer>
</body>
</html>
