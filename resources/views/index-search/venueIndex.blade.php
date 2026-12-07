@extends('mainLayout')

@section('content')

        <div class="relative z-40">
            @include('shared.navbar')
        </div>

    <div class="relative flex flex-col w-full h-auto items-center pt-40">

            @include('shared.rayLightEffect')

        <div class="relative w-full max-w-5xl h-full ">
            <div class="border-b border-amber-400/20 pb-5 mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-xl lg:text-6xl font-bold text-amber-400 tracking-widest">
                        Our <span class="text-xl lg:text-6xl font-bold text-white tracking-widest">Portfolio</span>
                    </h1>
                    <p class="text-xs sm:text-sm text-neutral-400 mt-1">
                        Search portfolios.
                    </p>
                </div>

                <a href="{{ route('about-route') }}" 
                   class="text-xs sm:text-sm text-amber-400 bg-neutral-900/60 hover:text-amber-300 hover:bg-neutral-900/20 border border-neutral-700 hover:border-amber-400/50 rounded-lg px-3 py-1.5 transition">
                    Back
                </a>
            </div>
        </div>
        

        <div class="relative flex flex-row justify-center w-full h-auto"> 
                <form action="{{ route('search-portfolio-route') }}" method="GET">
                    <input type="text" name="search"
                        placeholder="Search portfolio"
                        value="{{ request('search') }}"
                        class="border px-5 border-amber-400/60 text-neutral-400 text-xl lg:text-xl rounded-2xl mb-4 focus:outline-none" >

                <button type="submit"
                    class="px-2 border border-amber-400/60 text-neutral-400 text-xl lg:text-2xl rounded-2xl  focus:outline-none">
                        ⌕
                </button>
            </form>
        </div>


        <div class="w-full max-w-6xl mt-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:px-25">
        @forelse ($venues as $venue)
            <div class="h-full flex flex-col rounded-xl hover:drop-shadow-[0_0_8px_rgba(251,191,36,0.3)] overflow-hidden transition duration-300">

                @if ($venue->image)
                    <div class="w-full overflow-hidden bg-neutral-800">
                        <img src="{{ asset('storage/' . $venue->image) }}" alt="{{ $venue->titlePlace }}"
                            class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </div>

                @else
                    <div class="relative h-full overflow-hidden "></div>
                @endif

                <div class="flex flex-col flex-grow justify-between">
                    <div>
                        <h4 class="font-[Outfit] text-amber-100 text-xl font-bold mt-5 mb-2 line-clamp-1">
                            {{ $venue->titlePlace }}
                        </h4>
                        <p class="font-[Outfit] text-neutral-400 text-sm leading-relaxed line-clamp-3">
                            {{ $venue->descriptionPlace }}
                        </p>
                    </div>
                </div>

            </div>

                @empty
                    <div class="absolute left-0 flex w-screen h-auto items-center justify-center">
                        <p class="text-sm lg:text-3xl font-bold tracking-widest text-amber-500/30">No results match what you are looking for...</p>
                    </div>

        @endforelse
            {{ $venues->links() }}
        </div>
    </div>

@endsection