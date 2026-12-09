@extends('layouts.main')

@section('header-title')
    Панель модератора
@endsection

@section('content')
<div class="main-container">
    <div class="main-block">
        <h1>Объявления на модерации</h1>

        <form action="{{ route('admin.moderation.index') }}" method="GET" class="filter-form">
            <div>
                <label for="search">Поиск по тексту:</label>
                <input type="text" name="search" id="search" placeholder="Заголовок или описание..." value="{{ request('search') }}">
            </div>

            <div>
                <label for="category">Категория:</label>
                <select name="category" id="category">
                    <option value="">Все категории</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="sort">Сортировка:</label>
                <select name="sort" id="sort">
                    <option value="newest" {{ request('sort') == 'newest' || !request('sort') ? 'selected' : '' }}>Сначала новые</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Сначала старые</option>
                </select>
            </div>

            <button type="submit" class="btn-search">Применить</button>
            <a href="{{ route('admin.moderation.index') }}" class="btn-reset">Сбросить</a>
        </form>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($ads->isEmpty())
            <p>Нет объявлений, требующих проверки.</p>
        @else
            @foreach($ads as $ad)
                <div class="moderation-card">
                    
                    <div class="moderation-photos" style="min-width: 300px; max-width: 300px;">
                        @if($ad->images->count() > 0)
                            <!-- Главное фото (по умолчанию первое) -->
                            <img src="{{ asset('storage/' . $ad->images->first()->file_path) }}" 
                                 alt="Главное фото" 
                                 id="mod-img-{{ $ad->id }}"
                                 style="width: 100%; height: 250px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;">
                            
                            <!-- Миниатюры (если фото больше одного) -->
                            @if($ad->images->count() > 1)
                                <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                    @foreach($ad->images as $index => $image)
                                        <!-- При клике вызываем функцию changeModImage -->
                                        <img src="{{ asset('storage/' . $image->file_path) }}" 
                                             alt="Доп. фото" 
                                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; cursor: pointer; border: 2px solid transparent; transition: border 0.2s;"
                                             onclick="changeModImage(this, 'mod-img-{{ $ad->id }}')"
                                             onmouseover="this.style.borderColor='var(--color-blue)'"
                                             onmouseout="this.style.borderColor='transparent'">
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <p>Нет фотографий</p>
                        @endif
                    </div>

                    <div class="moderation-info">
                        <h2>{{ $ad->title }}</h2>
                        
                        <p>
                            <strong>Цена:</strong> 
                            {{ $ad->price > 0 ? number_format($ad->price, 0, '', ' ') . ' ₽' : 'Договорная' }}
                        </p>
                        
                        <p><strong>Категория:</strong> {{ $ad->category->name }}</p>
                        <p><strong>Адрес:</strong> {{ $ad->address }}</p>
                        
                        <hr>
                        
                        <p><strong>Полное описание:</strong></p>
                        <p>{{ $ad->description }}</p>
                        
                        <hr>
                        
                        <p><strong>Автор:</strong> {{ $ad->user->surname }} {{ $ad->user->name }} {{ $ad->user->middlename }}</p>
                        <p><strong>Телефон:</strong> {{ $ad->user->phone }}</p>
                        <p><strong>Email автора:</strong> {{ $ad->user->email }}</p>
                        <p><small>Дата подачи: {{ $ad->created_at->format('d.m.Y H:i') }}</small></p>
                    </div>

                    <div class="moderation-actions">
                        <form action="{{ route('admin.moderation.approve', $ad->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Одобрить</button>
                        </form>

                        <form action="{{ route('admin.moderation.reject', $ad->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Отклонить</button>
                        </form>
                    </div>

                </div>
                <hr>
            @endforeach

            <div>
                {{ $ads->links() }}
            </div>
        @endif
    </div>
</div>

<script>
    // Функция для смены главной картинки в карточке модератора
    function changeModImage(clickedImg, mainImgId) {
        // Находим главную картинку по её ID
        const mainImg = document.getElementById(mainImgId);
        // Меняем её src на тот, по которому кликнули
        mainImg.src = clickedImg.src;
    }
</script>
@endsection