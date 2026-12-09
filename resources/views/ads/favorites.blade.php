@extends('layouts.main')

@section('header-title')
    Избранное
@endsection

@section('content')
<div class="main-container">
    <h1>Избранное</h1>

    @if($favorites->isEmpty())
        <p>Вы пока не добавили ни одного объявления в избранное.</p>
    @else
        <div class="ads-grid">
            @foreach($favorites as $fav)
                @if($fav->ad)
                    <div class="ad-card-wrapper">
                        
                        <a href="{{ route('ads.show', $fav->ad->id) }}" class="ad-card">
                            <div class="ad-image">
                                @if($fav->ad->images->count() > 0)
                                    <img src="{{ asset('storage/' . $fav->ad->images->first()->file_path) }}" alt="{{ $fav->ad->title }}">
                                @else
                                    <div class="no-image">Нет фото</div>
                                @endif
                            </div>
                            <div class="ad-info">
                                <h3 class="ad-title">{{ $fav->ad->title }}</h3>
                                <p class="ad-price">
                                    @if($fav->ad->price > 0)
                                        {{ number_format($fav->ad->price, 0, '', ' ') }} ₽
                                    @else
                                        Договорная
                                    @endif
                                </p>
                                <p class="ad-address">{{ $fav->ad->address }}</p>
                                <p class="ad-category">{{ $fav->ad->category->name }}</p>
                            </div>
                        </a>

                        <form action="{{ route('favorites.toggle', $fav->ad->id) }}" method="POST" class="favorite-form">
                            @csrf
                            <button type="submit" class="favorite-btn is-favorite" title="Удалить из избранного">
                                ❤️
                            </button>
                        </form>
                    </div>
                @endif
            @endforeach
        </div>
    @endif
</div>
@endsection