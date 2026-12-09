@extends('layouts.main')

@section('header-title')
    Редактирование объявления - Доска объявлений
@endsection

@section('content')
<div class="main-container">
    <div class="main-block">
        <h1>Редактировать объявление</h1>

        @if($errors->any())
            <div class="block-errors">
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ads.update', $ad->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Заголовок</label>
                <input type="text" name="title" id="title" value="{{ old('title', $ad->title) }}" required>
            </div>

            <div class="form-group">
                <label for="category_id">Категория</label>
                <select name="category_id" id="category_id" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $ad->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="price">Цена</label>
                <div style="margin-bottom: 10px;">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_negotiable" id="is_negotiable" value="1" {{ old('is_negotiable', $ad->price == 0) ? 'checked' : '' }}>
                        Договорная (цена не указывается)
                    </label>
                </div>
                <input type="number" step="0.01" min="0" name="price" id="price" value="{{ old('price', $ad->price > 0 ? $ad->price : '') }}" {{ old('is_negotiable', $ad->price == 0) ? 'disabled' : '' }}>
            </div>

            <div class="form-group">
                <label for="address">Адрес или город</label>
                <input type="text" name="address" id="address" value="{{ old('address', $ad->address) }}" required>
            </div>

            <div class="form-group">
                <label for="description">Описание</label>
                <textarea name="description" id="description" rows="5" required>{{ old('description', $ad->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="images">Добавить новые фотографии</label>
                <input type="file" name="images[]" id="images" multiple accept="image/*">
            </div>

            <div class="form-actions">
                <a href="{{ route('my-ads.index') }}" class="btn-register">Отмена</a>
                <button type="submit" class="btn-register">Сохранить изменения</button>
            </div>
        </form>
        </form>

                <!-- БЛОК УДАЛЕНИЯ ФОТО -->
        @if($ad->images->count() > 0)
            <hr style="margin: 40px 0;">
            <h3>Управление текущими фотографиями</h3>
            
            <div class="photo-gallery">
                @foreach($ad->images as $image)
                    <div class="photo-item">
                        <img src="{{ asset('storage/' . $image->file_path) }}" alt="Фото">
                        <form action="{{ route('ads.images.destroy', $image->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Удалить</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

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