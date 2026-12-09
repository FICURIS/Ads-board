@extends('layouts.main')

@section('header-title')
    {{ $ad->title }} - Доска объявлений
@endsection

@section('content')
<div class="main-container">
    <div class="main-block">
        
        <p><a href="{{ route('ads.index') }}">Вернуться ко всем объявлениям</a></p>

        <h1>{{ $ad->title }}</h1>

        @auth
            @php
                $isFavorite = \App\Models\Favorite::where('user_id', Auth::id())->where('ad_id', $ad->id)->exists();
            @endphp
            <div class="favorite-action-wrapper">
                <form action="{{ route('favorites.toggle', $ad->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-register {{ $isFavorite ? 'is-favorite-btn' : '' }}">
                        {{ $isFavorite ? 'Удалить из избранного' : 'Добавить в избранное' }}
                    </button>
                </form>
            </div>
        @endauth

        <div class="ad-show-wrapper">
            <div class="ad-show-images">
                @if($ad->images->count() > 0)
                    <img id="main-image" src="{{ asset('storage/' . $ad->images->first()->file_path) }}" alt="Главное фото" class="main-photo">

                    @if($ad->images->count() > 1)
                        <div class="thumbnail-container">
                            @foreach($ad->images as $image)
                                <img src="{{ asset('storage/' . $image->file_path) }}" 
                                    alt="Доп. фото" 
                                    class="thumbnail" 
                                    onclick="changeImage(this.src)">
                            @endforeach
                        </div>
                    @endif
                @else
                    <p>Нет фотографий</p>
                @endif
            </div>

            <div class="ad-show-info">
                <h2>
                    {{ $ad->price > 0 ? number_format($ad->price, 0, '', ' ') . ' ₽' : 'Договорная' }}
                </h2>

                <p><strong>Категория:</strong> {{ $ad->category->name }}</p>
                <p><strong>Адрес:</strong> {{ $ad->address }}</p>
                <p><strong>Дата публикации:</strong> {{ $ad->created_at->format('d.m.Y') }}</p>

                <hr>

                <h3>Описание</h3>
                <p>{!! nl2br(e($ad->description)) !!}</p>

                <hr>

                <h3>Контакты автора</h3>
                <p><strong>Имя:</strong> {{ $ad->user->surname }} {{ $ad->user->name }} {{ $ad->user->middlename }}</p>
                <p><strong>Телефон:</strong> {{ $ad->user->phone }}</p>
                
                @auth
                    <p><strong>Email:</strong> {{ $ad->user->email }}</p>
                @else
                    <p><em>Войдите в систему, чтобы увидеть email автора.</em></p>
                @endauth
            </div>
        </div>

    </div>
</div>


<script>
    function changeImage(newSrc) {
        document.getElementById('main-image').src = newSrc;
    }
</script>
@endsection