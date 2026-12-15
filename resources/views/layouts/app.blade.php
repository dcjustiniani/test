<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Directory</title>
    <style>
        :root {
            --maroon: #8A1538;
            --maroon-dark: #630E27;
            --forest: #00573F;
            --forest-soft: #E3F1EC;
            --gold: #FFCC33;
            --gold-soft: #FFF8E1;
            --gold-ink: #5C4400;
            --sidebar-bg: #2A0913;
            --sidebar-hover: #421020;
            --page-bg: #F4F5F7;
            --card-bg: #FFFFFF;
            --border-color: #E5E7EB;
            --text-main: #1F2937;
            --text-muted: #6B7280;
            --danger-soft: #FDECEC;
            --danger-text: #991B1B;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Optima', 'Candara', 'Segoe UI', sans-serif;
            background-color: var(--page-bg);
            color: var(--text-main);
            line-height: 1.5;
        }

        h1, h2, h3, .brand-title, .panel-banner-title {
            font-family: 'Palatino Linotype', 'Book Antiqua', Palatino, serif;
        }

        .app-shell {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Top Header Bar */
        .top-header {
            height: 60px;
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.25rem;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .top-brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
            color: var(--text-main);
            min-width: 210px;
        }

        .top-brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
            color: var(--gold);
            border: 1px solid var(--gold);
            display: grid;
            place-items: center;
            font-weight: bold;
            font-size: 1rem;
        }

        .brand-title {
            font-size: 1.1rem;
            font-weight: bold;
            letter-spacing: 0.01em;
        }

        .top-search-wrap {
            flex: 1;
            max-width: 520px;
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .top-search-input {
            flex: 1;
            height: 36px;
            padding: 0 0.95rem;
            border-radius: 999px;
            border: 1px solid var(--border-color);
            background-color: #F9FAFB;
            font-family: 'Optima', sans-serif;
            font-size: 0.88rem;
            color: var(--text-main);
        }

        .top-search-input:focus {
            outline: none;
            background-color: #FFFFFF;
            border-color: var(--maroon);
        }

        .top-search-btn {
            height: 36px;
            padding: 0 1rem;
            border-radius: 999px;
            border: none;
            background-color: var(--maroon);
            color: #FFFFFF;
            font-family: 'Optima', sans-serif;
            font-size: 0.84rem;
            font-weight: bold;
            cursor: pointer;
            transition: opacity 0.15s ease;
            flex-shrink: 0;
        }

        .top-search-btn:hover {
            opacity: 0.92;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .gold-pill {
            background-color: var(--gold-soft);
            color: var(--gold-ink);
            border: 1px solid var(--gold);
            padding: 0.28rem 0.75rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: bold;
        }

        /* Body Grid: Sidebar + Workspace */
        .workspace-shell {
            display: flex;
            flex: 1;
            padding: 1rem;
            gap: 1rem;
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
        }

        .sidebar {
            width: 230px;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #1B050C 100%);
            color: #E5E7EB;
            border-radius: 16px;
            padding: 1.1rem 0.85rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
            box-shadow: 0 8px 24px rgba(42, 9, 19, 0.14);
        }

        .sidebar-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #E6C7D0;
            padding: 0 0.65rem 0.5rem;
        }

        .nav-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.68rem 0.85rem;
            border-radius: 10px;
            color: #F3E5E9;
            text-decoration: none;
            font-size: 0.92rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .nav-link:hover {
            background-color: var(--sidebar-hover);
            color: #FFFFFF;
        }

        .nav-link.active {
            background-color: var(--gold);
            color: var(--maroon-dark);
            font-weight: bold;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }

        .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            padding: 0.85rem 0.65rem 0.25rem;
            font-size: 0.78rem;
            color: #E6C7D0;
        }

        .main-content {
            flex: 1;
            min-width: 0;
        }

        /* Dark Banner Card */
        .panel-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .panel-banner {
            background: linear-gradient(90deg, var(--maroon-dark) 0%, var(--maroon) 65%, var(--forest) 100%);
            color: #FFFFFF;
            padding: 0.95rem 1.35rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .panel-banner-title {
            font-size: 1.15rem;
            font-weight: bold;
            color: #FFFFFF;
        }

        .banner-counter {
            background-color: rgba(255, 255, 255, 0.14);
            border: 1px solid var(--gold);
            color: #FFFFFF;
            padding: 0.28rem 0.75rem;
            border-radius: 999px;
            font-size: 0.82rem;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        .banner-counter strong {
            color: var(--gold);
            font-size: 0.92rem;
        }

        .panel-body {
            padding: 1.25rem 1.35rem;
        }

        /* Buttons & Badges */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.48rem 0.95rem;
            border-radius: 8px;
            border: 1px solid transparent;
            font-family: 'Optima', sans-serif;
            font-size: 0.86rem;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn:hover {
            opacity: 0.92;
        }

        .btn-maroon {
            background-color: var(--maroon);
            color: #FFFFFF;
        }

        .btn-forest {
            background-color: var(--forest);
            color: #FFFFFF;
        }

        .btn-gold {
            background-color: var(--gold);
            color: var(--maroon-dark);
        }

        .btn-outline {
            background-color: var(--gold-soft);
            color: var(--maroon-dark);
            border-color: var(--gold);
        }

        .btn-outline:hover {
            background-color: var(--gold);
            color: var(--maroon-dark);
            opacity: 1;
        }

        .btn-soft-edit {
            background-color: var(--gold-soft);
            color: var(--gold-ink);
            border-color: var(--gold);
            padding: 0.32rem 0.68rem;
            font-size: 0.8rem;
        }

        .btn-soft-archive {
            background-color: var(--danger-soft);
            color: var(--danger-text);
            border-color: rgba(153, 27, 27, 0.25);
            padding: 0.32rem 0.68rem;
            font-size: 0.8rem;
        }

        .btn-soft-restore {
            background-color: var(--forest-soft);
            color: var(--forest);
            border-color: rgba(0, 87, 63, 0.3);
            padding: 0.32rem 0.72rem;
            font-size: 0.8rem;
        }

        .alert-success {
            background-color: var(--forest-soft);
            border: 1px solid var(--forest);
            color: var(--forest);
            padding: 0.75rem 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .form-group {
            margin-bottom: 0.9rem;
        }

        label {
            display: block;
            font-size: 0.86rem;
            font-weight: bold;
            margin-bottom: 0.3rem;
            color: var(--text-main);
        }

        input[type="text"],
        input[type="email"],
        select {
            height: 38px;
            padding: 0 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-family: 'Optima', sans-serif;
            font-size: 0.9rem;
            color: var(--text-main);
            background-color: #FFFFFF;
        }

        .form-group input,
        .form-group select {
            width: 100%;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: var(--maroon);
        }

        .error-text {
            color: var(--danger-text);
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }

        @media (max-width: 860px) {
            .top-search-wrap {
                display: none;
            }
            .workspace-shell {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <header class="top-header">
        <a href="{{ route('users.index') }}" class="top-brand">
            <div class="top-brand-mark">U</div>
            <span class="brand-title">User Directory</span>
        </a>

        <div class="top-search-wrap">
            <input
                type="text"
                id="globalQuickSearch"
                class="top-search-input"
                placeholder="Search user by name, last name, email..."
            >
            <button type="button" id="topSearchBtn" class="top-search-btn">Search</button>
        </div>

        <div class="top-actions">
            <span class="gold-pill">Soft-Delete Active</span>
        </div>
    </header>

    <div class="workspace-shell">
        <aside class="sidebar">
            <div>
                <div class="sidebar-label">Directory Menu</div>
                <ul class="nav-list">
                    <li>
                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}">
                            <span>User Management</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('users.archive.index') }}" class="nav-link {{ request()->routeIs('users.archive.index') ? 'active' : '' }}">
                            <span>Archive</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-footer">
                #8A1538 &bull; #00573F &bull; #FFCC33
            </div>
        </aside>

        <main class="main-content">
            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>