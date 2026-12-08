@extends('layouts.main')

@section('header-title')
    Создание объявления - Доска объявлений
@endsection

@section('content')
<div class="main-container">
    <div class="main-block">
        <div class="auth-card">
            <h1>Создать объявление</h1>

            @if($errors->any())
                <div class="block-errors">
                    <ul>
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ads.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="title">Заголовок *</label>
                    <input type="text" name="title" id="title" placeholder="Введите тему объявления" value="{{ old('title') }}" required>
                </div>

                <div class="form-group">
                    <label for="category_id">Категория *</label>
                    <select name="category_id" id="category_id" required>
                        <option value="">-- Выберите категорию --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="price">Цена</label>
                    
                    <div style="margin-bottom: 10px;">
                        <label style="font-weight: normal; cursor: pointer;">
                            <input type="checkbox" name="is_negotiable" id="is_negotiable" value="1" {{ old('is_negotiable') ? 'checked' : '' }} style="width: auto; margin-right: 5px;">
                            Договорная (цена не указывается)
                        </label>
                    </div>

                    <input type="number" step="0.01" min="0" name="price" id="price" placeholder="0.00" value="{{ old('price') }}" {{ old('is_negotiable') ? 'disabled' : '' }}>
                </div>

                <div class="form-group">
                    <label for="address">Адрес или город *</label>
                    <input type="text" name="address" id="address" placeholder="Например: г. Москва, ул. Пушкина" value="{{ old('address') }}" required>
                </div>

                <div class="form-group">
                    <label for="description">Описание *</label>
                    <textarea name="description" id="description" rows="5" placeholder="Опишите товар подробнее..." required>{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="images">Фотографии (можно несколько, до 2 МБ каждая)</label>
                    <input type="file" name="images[]" id="images" multiple accept="image/*">
                </div>

                <button type="submit" class="btn-register">Опубликовать</button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkbox = document.getElementById('is_negotiable');
        const priceInput = document.getElementById('price');

        function togglePrice() {
            if (checkbox.checked) {
                priceInput.disabled = true;
                priceInput.value = '';
            } else {
                priceInput.disabled = false;
            }
        }

        checkbox.addEventListener('change', togglePrice);
    });
</script>
@endsection