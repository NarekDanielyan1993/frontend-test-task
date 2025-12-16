@props(['movie'])

<div class="w-full max-w-66.75 flex flex-col">

    {{-- Poster --}}
    <div class="relative overflow-hidden shadow-md">
        @if (isset($movie['poster'])) 
            <img
                src="{{ $movie['poster'] }}"
                alt="{{ $movie['title'] }}"
                class="w-full object-contain"
            />
        @else 
            <div class="bg-bg-secondary flex items-center justify-center w-full h-72">
                <img
                    src="/images/movies/image_not_found.svg"
                    alt="not found image"
                />  
            </div>
        @endif

        {{-- PREMIERE --}}
        @if (!empty($movie['premiere']))
            <span class="absolute top-2 right-2 bg-bg-primary text-textSecondary text-md font-medium px-2 py-1">
                ПРЕМЬЕРА
            </span>
        @endif
    </div>

    {{-- Title --}}
    <h3 class="my-2.5 text-lg font-normal font-roboto text-textPrimary">
        {{ $movie['title'] }}
    </h3>

    {{-- Genres --}}
    @if (!empty($movie['genres']))
        <div class="flex flex-wrap gap-2 mb-5">
            @foreach ($movie['genres'] as $genre)
                <span class="text-sm text-[#727276] bg-bg-accent px-1 py-0.75 rounded-sm">
                    {{ $genre }}
                </span>
            @endforeach
        </div>
    @endif

    {{-- Showtimes or Tomorrow --}}
    <div class="flex flex-wrap gap-2.5">

        {{-- Today showtimes --}}
        @if (!empty($movie['showtimes']))
            @foreach ($movie['showtimes'] as $showtime)
            <div>
                <div
                    class="bg-bg-primary  px-3.5 py-2.5 rounded-t-sm text-center"
                >
                    <p class="text-textSecondary text-[15px] font-medium">{{ $showtime['time'] }}</p>
                </div>
                <div class="py-0.5 px-1.25 text-[11px] text-[#4C4C4F] border-x-2 border-b-2 border-bg-primary rounded-b-sm">
                    {{ $showtime['format'] }} · {{ $showtime['price'] }} ₸
                </div>
                <span class="block mt-1 text-center text-xs text-[#4C4C4F]">{{ $showtime['hall'] }}</span>
            </div>
                
            @endforeach

        {{-- Tomorrow button --}}
        @elseif (!empty($movie['tomorrow']))
            <a
                href="#"
                class="bg-bg-primary text-textSecondary text-md font-medium py-2 px-4 rounded-[5px] text-center"
            >
                Сеансы на Завтра
            </a>
        @endif

    </div>
</div>
