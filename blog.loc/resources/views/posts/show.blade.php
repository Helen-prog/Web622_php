@extends('layouts.app')

@section('title', 'Отдельний пост')

@section('content')

<div class="blog-article-container blog-container">
            
            <!-- Ссылка возврата к списку -->
            <a href="{{ route('blog.index') }}" class="blog-back-link">&larr; Назад к постам</a>

            <!-- Карточка полной статьи -->
            <article class="blog-article">
                <header class="blog-article-header">
                    <div class="blog-article-meta">
                        <time datetime="2025-10-31">{{ optional($post->published_at ?? $post->created_at)->format('d.m.Y') }}</time>
                        <span class="meta-dot">&bull;</span>
                        <span>Admin</span>
                    </div>
                    <h1 class="blog-article-title">
                        {{ $post->title }}
                    </h1>
                    <br>
                    @if ($post->image)
                        <div>
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" width="100%">
                        </div>
                    @endif
                </header>

                <!-- Вводный абзац (краткое описание) -->
                <p class="blog-article-lead">
                   {{ $post->excerpt }}
                </p>

                <!-- Основной текст статьи -->
                <div class="blog-article-body">
                   {!! $post->body !!}
                </div>

                <!-- Нижняя панель статьи -->
                <footer class="blog-article-footer">
                    <a href="{{ route('blog.index') }}" class="btn-read-more">&larr; Все посты</a>
                </footer>
            </article>

        </div>

@endsection