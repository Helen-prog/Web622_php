@extends('admin.layouts.app')

@section('title', 'Редактирование поста')

@section('content')

 <h1 class="form-page-title">Редактирование поста</h1>

        <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" class="form-card" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="img" class="form-label">Изображение</label>
                <input type="file" id="img" name="image" class="form-control" accept="image/*">               
            </div>

            @if(isset($post) && $post->image)
                <div>
                    <p>Текущее изображение</p>
                    <img src="{{ asset('storage/' . $post->image) }}" alt="" width="300"> <br>
                    <label for="remove-image">
                        <input type="checkbox" name="remove_image" id="remove-image" value="1"> Удалить изображение
                    </label>
                </div>
            @endif
            <br>

            <!-- Заголовок -->
            <div class="form-group">
                <label for="title" class="form-label">Заголовок</label>
                <input type="text" id="title" name="title" class="form-control" placeholder="Название поста" required value="{{ old('title', $post->title) }}">
                @error('title') <p style="color:red">{{ $message }}</p> @enderror
            </div>

            <!-- Краткое описание -->
            <div class="form-group">
                <label for="excerpt" class="form-label">Краткое описание</label>
                <textarea id="excerpt" name="excerpt" rows="3" class="form-control" placeholder="Тизер для списка постов...">{{ old('excerpt', $post->excerpt) }}</textarea>
                @error('excerpt') <p style="color:red">{{ $message }}</p> @enderror
            </div>

            <!-- Текст -->
            <div class="form-group">
                <label for="body" class="form-label">Текст</label>
                <textarea id="body" name="body" rows="8" class="form-control" placeholder="Основной контент...">{{ old('body', $post->body) }}</textarea>
                @error('body') <p style="color:red">{{ $message }}</p> @enderror
            </div>

            <!-- Выпадающий список статуса -->
            <div class="form-group status-group">
                <label for="is_published" class="form-label">
                    <input type="checkbox" name="is_published" id=is_published value="1" {{ old('is_published', $post->is_published ?? false) ? 'checked' : '' }}>
                    Опубликован
                </label>               
            </div>

            <!-- Кнопки действий справа внизу -->
            <div class="form-footer-actions">
                <a href="{{ route('admin.posts.index') }}" class="btn-cancel">Отмена</a>
                <button class="btn-primary btn-submit">Обновить</button>
            </div>

        </form>

@endsection