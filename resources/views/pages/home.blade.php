@extends('layouts.app')

@section('content')

<div class="py-3 bg-bg-accent ">
    <nav class="container-main flex gap-2 flex-wrap" id="date-nav">
        <button class="date-btn py-2 px-4 cursor-pointer bg-bg-primary text-textSecondary text-md rounded-md">Сегодня</button>
        <button class="date-btn py-2 px-4 cursor-pointer bg-textSecondary text-textPrimary text-md rounded-md">Завтра</button>
        <button class="date-btn py-2 px-4 cursor-pointer bg-textSecondary text-textPrimary text-md rounded-md">Воскресенье, 10 сент.</button>
        <button class="date-btn py-2 px-4 cursor-pointer bg-textSecondary text-textPrimary text-md rounded-md">Понедельник, 11 сент.</button>
        <button class="date-btn py-2 px-4 cursor-pointer bg-textSecondary text-textPrimary text-md rounded-md">Вторник, 12 сент.</button>
        <button class="date-btn py-2 px-4 cursor-pointer bg-textSecondary text-textPrimary text-md rounded-md">Среда, 13 сент.</button>
    </nav>
</div>

{{-- Movies grid --}}
<div class="py-5 bg-textSecondary">
    <div class="container-main grid gap-6
                lg:grid-cols-4
                md:grid-cols-2
                sm:grid-cols-1
                place-items-center md:place-items-start">
    
        @foreach ($movies as $movie)
            <x-movie-card :movie="$movie" />
        @endforeach
    
    </div>
</div>
@endsection
