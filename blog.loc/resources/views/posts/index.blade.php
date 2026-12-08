@extends('layouts.app')

@section('title', 'Список постов')

@section('content')

    <div class="blog-container">

        <form class="filters-bar" action="{{ route('blog.index') }}">
            <input type="search" name="q" class="filter-input" value="{{ request('q') }}" placeholder="Поиск по заголовку">
        </form>

        <div class="blog-grid">

            <!-- Карточка 1 -->
            @foreach ($posts as $post)
                <article class="blog-card">
                    <time class="blog-card-date" datetime="2026-10-31">{{ $post->published_at?->format('d.m.Y') }}</time>

                    @if ($post->image)
                        <div>
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" width="100%">
                        </div>
                    @endif

                    <h2 class="blog-card-title">
                        <a href="#">{{ $post->title }}</a>
                    </h2>
                    <p class="blog-card-excerpt">
                        {{ $post->excerpt }}
                    </p>
                    <div class="blog-card-footer">
                        <a href="{{ route('blog.show', $post->slug) }}" class="btn-read-more">Читать далее</a>
                    </div>
                </article>
            @endforeach
        </div>
        <br>
        <!-- Пагинация -->
        @if ($posts->hasPages())
            <nav class="pagination">
                @if ($posts->onFirstPage())
                    <span class="page-nav" style="opacity: 0.4">Назад</span>
                @else
                    <a href="{{ $posts->previousPageUrl() }}" class="page-nav">Назад</a>
                @endif

                @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                    <a href="{{ $url }}"
                        class="page-num {{ $page == $posts->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                @endforeach

                @if ($posts->hasMorePages())
                    <a href="{{ $posts->nextPageUrl() }}" class="page-nav">Вперёд</a>
                @else
                    <span class="page-nav" style="opacity: 0.4">Вперёд</span>
                @endif
            </nav>
        @endif

    </div>

@endsection
