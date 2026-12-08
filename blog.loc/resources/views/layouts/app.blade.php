<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Блог')</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <!-- Верхняя шапка блога -->
    <header class="blog-header">
        <div class="blog-container blog-header-inner">
            <a href="{{ route('blog.index') }}" class="blog-logo">Мой Блог</a>
            <nav class="blog-nav">
                <a href="{{ route('blog.index') }}" class="blog-nav-link active">Посты</a>
                <a href="#" class="blog-nav-link">О проекте</a>
            </nav>
        </div>
    </header>

    <!-- Сетка карточек постов -->
    <main class="blog-main">

        @yield('content')

    </main>

</body>
</html>