<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Blog')</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <!-- Верхняя панель -->
    <header class="topbar">
        <a href="{{ route('admin.posts.index') }}" class="brand">
            <span class="brand-logo">A</span>
            <span class="brand-name">Admin</span>
        </a>
        <div class="user-menu">
            <span class="greeting">Привет, Admin</span>
            <a href="#" class="logout-link">Выйти</a>
        </div>
    </header>

    <!-- Основной контейнер -->
    <div class="layout">
        <!-- Левое меню (Сайдбар) -->
        <aside class="sidebar">
            <nav class="nav-menu">
                <a href="{{ route('admin.posts.index') }}" class="nav-item active">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="4" y1="6" x2="20" y2="6"></line>
                        <line x1="4" y1="12" x2="20" y2="12"></line>
                        <line x1="4" y1="18" x2="14" y2="18"></line>
                    </svg>
                    <span>Посты</span>
                </a>
                <a href="#" class="nav-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                        <line x1="7" y1="7" x2="7.01" y2="7"></line>
                    </svg>
                    <span>Категории</span>
                </a>
            </nav>
        </aside>

        <!-- Рабочая область -->
        <main class="content">
            @yield('content')
        </main>
    </div>

</body>
</html>