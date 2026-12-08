@extends('layouts.main')

@section('header-title')
    Главная - Доска объявлений
@endsection

@section('content')
<div class="main-container">
    <div class="main-block">
        <form action="{{ route('ads.index') }}" method="GET" class="search-form">

            <input type="text" name="search" placeholder="Поиск?" value="{{ request('search') }}">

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
                <a href="{{ route('ads.show', $ad->id) }}" class="ad-card">
                    
                    <div class="ad-image">
                        @if($ad->images->count() > 0)
                            <img src="{{ asset('storage/' . $ad->images->first()->file_path) }}" alt="{{ $ad->title }}">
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
@endsection