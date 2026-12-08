@extends('admin.layouts.app')

@section('title', 'Список постов')

@section('content')
    <!-- Заголовок страницы и кнопка создания -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Посты</h1>
            <p class="page-subtitle">Управляйте контентом блога</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="btn-primary">+ Новый пост</a>
    </div>

    <!-- Панель фильтров -->
    <form class="filters-bar">
        <input type="text" class="filter-input" placeholder="Поиск по заголовку...">

        <div class="select-wrapper">
            <select class="filter-select">
                <option value="">Статус: все</option>
                <option value="published">Опубликован</option>
                <option value="draft">Черновик</option>
            </select>
        </div>

        <div class="select-wrapper">
            <select class="filter-select">
                <option value="newest">Сортировка: новые</option>
                <option value="oldest">Сортировка: старые</option>
            </select>
        </div>

        <button type="reset" class="btn-reset">Сбросить</button>
    </form>

    <!-- Таблица постов -->
    <div class="table-card">
        <table class="posts-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Заголовок</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th class="text-right">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        <td>{{ $post->id }}</td>
                        <td><a href="{{ route('admin.posts.show', $post->id) }}">{{ $post->title }}</a></td>
                        <td>{{ $post->is_published ? 'Опубликован' : 'Черновик' }}</td>
                        <td>{{ $post->published_at?->format('d.m.Y') }}</td>
                        <td class="actions-cell">
                            <a href="{{ route('admin.posts.edit', $post->id) }}" class="action-link">Редактировать</a>
                            <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="action-link">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Пагинация -->
    @if ($posts->hasPages())
        <nav class="pagination">
            @if($posts->onFirstPage())
                <span class="page-nav" style="opacity: 0.4">Назад</span>
            @else
                <a href="{{ $posts->previousPageUrl() }}" class="page-nav">Назад</a>
            @endif

            @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="page-num {{ $page == $posts->currentPage() ?'active' : ''}}">{{ $page }}</a>
            @endforeach

            @if ($posts->hasMorePages())
                <a href="{{ $posts->nextPageUrl() }}" class="page-nav">Вперёд</a>  
            @else
                <span class="page-nav" style="opacity: 0.4">Вперёд</span>
            @endif
        </nav>
    @endif
@endsection
