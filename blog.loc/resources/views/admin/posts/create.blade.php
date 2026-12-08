@extends('admin.layouts.app')

@section('title', 'Создание поста')

@section('content')

 <h1 class="form-page-title">Новый пост</h1>

        <form action="{{ route('admin.posts.store') }}" method="POST" class="form-card" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="img" class="form-label">Изображение</label>
                <input type="file" id="img" name="image" class="form-control">               
            </div>


            <!-- Заголовок -->
            <div class="form-group">
                <label for="title" class="form-label">Заголовок</label>
                <input type="text" id="title" name="title" class="form-control" placeholder="Название поста" required>
                @error('title') <p style="color:red">{{ $message }}</p> @enderror
            </div>

            <!-- Краткое описание -->
            <div class="form-group">
                <label for="excerpt" class="form-label">Краткое описание</label>
                <textarea id="excerpt" name="excerpt" rows="3" class="form-control" placeholder="Тизер для списка постов..."></textarea>
                @error('excerpt') <p style="color:red">{{ $message }}</p> @enderror
            </div>

            <!-- Текст -->
            <div class="form-group">
                <label for="body" class="form-label">Текст</label>
                <textarea id="body" name="body" rows="8" class="form-control" placeholder="Основной контент..."></textarea>
                @error('body') <p style="color:red">{{ $message }}</p> @enderror
            </div>

            <!-- Выпадающий список статуса -->
            <div class="form-group status-group">
                <label for="is_published" class="form-label">
                    <input type="checkbox" name="is_published" id=is_published>
                    Опубликован
                </label>

                {{-- <div class="form-select-wrapper">
                    <select id="is_published" name="is_published" class="form-control form-select">
                        <option value="1" selected>Опубликован</option>
                        <option value="0">Черновик</option>
                    </select>
                </div> --}}
            </div>

            <!-- Кнопки действий справа внизу -->
            <div class="form-footer-actions">
                <a href="{{ route('admin.posts.index') }}" class="btn-cancel">Отмена</a>
                <button class="btn-primary btn-submit">Создать</button>
            </div>

        </form>

@endsection