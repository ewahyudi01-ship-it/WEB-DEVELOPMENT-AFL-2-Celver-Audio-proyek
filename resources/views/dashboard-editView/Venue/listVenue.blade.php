@extends('mainLayout')

@section('content')

    <div class="relative z-40">
        @include('shared.navbar')
    </div>

 <div class="fixed inset-0 w-full h-full">
        @include('shared.backgroundDashboard')
    </div>

<section class="w-full lg:px-80 pt-40 lg:pt-60">

    <div class="relative w-full h-full text-shadow-[2px_4px_6px_rgba(0,0,0,0.5)]">
        <div class="border-b border-amber-400/20 pb-5 mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-xl lg:text-4xl font-bold text-amber-400 tracking-widest">
                    PORTFOLIOS
                </h1>
                <p class="text-xs sm:text-sm text-neutral-400 mt-1">
                    Modify venue details or replace the current display image.
                </p>
            </div>
            
            <a href="{{ route('new-portfolio-route') }}">
            <button class=" px-10 text-sm text-amber-400 bg-neutral-900/60 hover:text-amber-300 hover:bg-neutral-900/20 border border-neutral-700 hover:border-amber-400/50 rounded-lg lg:py-1.5 transition">
                + new portfolio
            </button>
            </a>

            <a href="{{ route('editDashboard-route') }}" 
               class="text-xs sm:text-sm text-amber-400 bg-neutral-900/60 hover:text-amber-300 hover:bg-neutral-900/20 border border-neutral-700 hover:border-amber-400/50 rounded-lg px-3 py-1.5 transition">
                Back
            </a>
        </div>
    </div>
    

    <div class="relative flex flex-col w-full h-full rounded-2xl bg-neutral-900/20 backdrop-blur-2xl border border-amber-800/20 gap-2 lg:px-9 lg:py-9 ">
        <div class="relative w-full grid grid-cols-3 rounded-2xl lg:gap-8 items-center justify-between lg:py-5">
            <p class ="text-md lg:text-xl font-bold text-amber-400 border-l pl-5">Title Portfolio</p>
            <p class ="text-md lg:text-xl font-bold text-amber-400 border-l pl-5">Description</p>
            <p class ="text-md lg:text-xl font-bold text-amber-400 border-l pl-5">Image</p>
        </div>
        @foreach ($portfolios as $portfolio)
        <div class="grid grid-rows-2 w-full">
            <div class="relative w-full grid grid-cols-3 gap-4 rounded-t-2xl bg-neutral-900/20 w-full border-t border-amber-400/30 items-center justify-between lg:px-10">
                <p class ="text-sm lg:text-base break-all row-span-3 text-neutral-100 font-bold tracking-widest">{{ $portfolio->titlePlace }}</p>
                <p class ="text-sm lg:text-base break-all row-span-3 text-neutral-300">{{ $portfolio->descriptionPlace }}</p>
                <p class ="text-sm lg:text-base break-all row-span-3 text-neutral-500">{{ $portfolio->image }}</p>
            </div>
                <div class="relative w-full grid grid-cols-4 lg:grid-cols-8 gap-4 text-center rounded-b-2xl bg-neutral-900/20 items-center justify-between px-10">
                    <form action="{{ route('delete-portfolio', $portfolio) }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{  $portfolio->id   }}">
                        <input style="padding: 2px 6px;" class="text-red-400/60 border w-full border-red-400/30 hover:bg-red-500 hover:text-black rounded-lg px-3 transition"
                            type="submit" onclick="return confirm('Are you sure want to delete this data? This action is permanent.')"
                            value="Delete">
                    </form>

                    <a href="{{ route('edit-portfolio', $portfolio->id) }}"
                        style="padding: 2px 6px; text-decoration:none;" class="text-amber-400/60 border border-amber-400/20 hover:text-amber-400 hover:border-amber-400/50 rounded-lg px-3 transition">
                        Edit
                    </a>
                </div>
            </div>
        @endforeach
        {{ $portfolios->links() }}
    </div>
    
</section>
@endsection