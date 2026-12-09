@extends('layouts.main')

@section('header-title')
    Главная - Доска объявлений
@endsection

@section('content')
<div class="main-container">
    <div class="main-block">
        
        <form action="{{ route('ads.index') }}" method="GET" class="search-form">
            <input type="text" name="search" placeholder="Поиск по объявлениям" value="{{ request('search') }}">
            <select name="category">
                <option value="">Все категории</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <input type="text" name="address" placeholder="Город" value="{{ request('address') }}">
            <button type="submit">Найти</button>
        </form>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="ads-grid">
            @forelse($ads as $ad)
                <div class="ad-card-wrapper">
                    
                    <a href="{{ route('ads.show', $ad->id) }}" class="ad-card">
                        <div class="ad-image">
                            @if($ad->images->count() > 0)
                                <img src="{{ asset('storage/' . $ad->images->first()->file_path) }}" 
                                     alt="{{ $ad->title }}" 
                                     id="img-{{ $ad->id }}"
                                     class="card-main-img">
                                
                                @if($ad->images->count() > 1)
                                    <button class="prev-btn" onclick="prevImg(event, {{ $ad->id }}, {{ $ad->images->count() }})">&#10094;</button>
                                    <button class="next-btn" onclick="nextImg(event, {{ $ad->id }}, {{ $ad->images->count() }})">&#10095;</button>
                                    
                                    <div id="images-{{ $ad->id }}">
                                        @foreach($ad->images as $image)
                                            <span data-src="{{ asset('storage/' . $image->file_path) }}"></span>
                                        @endforeach
                                    </div>
                                @endif
                            @else
                                <div class="no-image">Нет фото</div>
                            @endif
                        </div>

                        <div class="ad-info">
                            <h3 class="ad-title">{{ $ad->title }}</h3>
                            <p class="ad-price">
                                @if($ad->price > 0)
                                    {{ number_format($ad->price, 0, '', ' ') }} ₽
                                @else
                                    Договорная
                                @endif
                            </p>
                            <p class="ad-address">{{ $ad->address }}</p>
                            <p class="ad-category">{{ $ad->category->name }}</p>
                        </div>
                    </a>

                    @auth
                        @php
                            $isFavorite = \App\Models\Favorite::where('user_id', Auth::id())->where('ad_id', $ad->id)->exists();
                        @endphp
                        <form action="{{ route('favorites.toggle', $ad->id) }}" method="POST" class="favorite-form">
                            @csrf
                            <button type="submit" class="favorite-btn {{ $isFavorite ? 'is-favorite' : '' }}" title="{{ $isFavorite ? 'Удалить из избранного' : 'В избранное' }}">
                                {{ $isFavorite ? '❤️' : '🤍' }}
                            </button>
                        </form>
                    @endauth

                </div>
            @empty
                <div class="no-results">
                    <p>Объявлений не найдено</p>
                </div>
            @endforelse
        </div>

        <div class="pagination">
            {{ $ads->links() }}
        </div>

    </div>
</div>

<script>
    const currentIndexes = {};

    function nextImg(event, adId, totalImages) {
        event.preventDefault();
        event.stopPropagation();

        if (currentIndexes[adId] === undefined) {
            currentIndexes[adId] = 0;
        }

        currentIndexes[adId]++;
        if (currentIndexes[adId] >= totalImages) {
            currentIndexes[adId] = 0;
        }

        updateImage(adId);
    }

    function prevImg(event, adId, totalImages) {
        event.preventDefault();
        event.stopPropagation();

        if (currentIndexes[adId] === undefined) {
            currentIndexes[adId] = 0;
        }

        currentIndexes[adId]--;
        if (currentIndexes[adId] < 0) {
            currentIndexes[adId] = totalImages - 1;
        }

        updateImage(adId);
    }

    function updateImage(adId) {
        const imagesContainer = document.getElementById('images-' + adId);
        const spans = imagesContainer.querySelectorAll('span');
        const mainImage = document.getElementById('img-' + adId);
        mainImage.src = spans[currentIndexes[adId]].getAttribute('data-src');
    }
</script>
@endsection