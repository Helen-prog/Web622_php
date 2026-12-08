@extends('admin.layouts.app')

@section('title', 'Просмотр поста')

@section('content')

 <!-- Заголовок и мета-данные -->
        <div class="post-header">
            <h1 class="post-main-title">{{ $post->title }}</h1>
            <div class="post-meta">
                <span>{{ $post->is_published ? 'Опубликован' : 'Черновик'}}</span>
                <span class="meta-dot">&bull;</span>
                <span>{{ $post->published_at?->format('d.m.Y') }}</span>
            </div>
        </div>

        <!-- Карточка: Описание -->
        <section class="detail-card">
            <h2 class="detail-card-title">Описание</h2>
            <p class="detail-card-text">
               {{ $post->excerpt }}
            </p>
        </section>

        <!-- Карточка: Контент -->
        <section class="detail-card">
            <h2 class="detail-card-title">Контент</h2>
            <div class="detail-card-text">
                {!! $post->body !!}
            </div>
        </section>

@endsection