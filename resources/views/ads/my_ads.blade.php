@extends('layouts.main')

@section('header-title')
    Мои объявления - Доска объявлений
@endsection

@section('content')
<div class="main-container">
    <div class="main-block">
        
        <h1>Мои объявления</h1>
        <p><a href="{{ route('ads.create') }}">Создать объявление</a></p>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($ads->isEmpty())
            <p>У вас пока нет объявлений.</p>
            <p><a href="{{ route('ads.create') }}">Создать первое объявление</a></p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Фото</th>
                        <th>Название</th>
                        <th>Цена</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ads as $ad)
                        <tr>
                            <td>
                                @if($ad->images->count() > 0)
                                    <img src="{{ asset('storage/' . $ad->images->first()->file_path) }}" alt="Фото" width="60" height="60">
                                @else
                                    Нет фото
                                @endif
                            </td>

                            <td>
                                <strong>{{ $ad->title }}</strong><br>
                                <small>{{ $ad->category->name }}</small>
                            </td>

                            <td>
                                {{ $ad->price > 0 ? number_format($ad->price, 0, '', ' ') . ' ₽' : 'Договорная' }}
                            </td>

                            <td>
                                @if($ad->status_id == 1)
                                    На модерации
                                @elseif($ad->status_id == 2)
                                    Активно
                                @elseif($ad->status_id == 3)
                                    Отклонено
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('ads.edit', $ad->id) }}">Редактировать</a>
                                
                                <form action="{{ route('ads.destroy', $ad->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Вы уверены, что хотите удалить объявление?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div>
                {{ $ads->links() }}
            </div>
        @endif

    </div>
</div>
@endsection