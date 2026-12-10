@extends('mainLayout')

@section('content')

    <div class="relative z-40">
        @include('shared.navbar')
    </div>

    <div class="fixed inset-0 w-full h-full">
        @include('shared.backgroundDashboard')
    </div>

<section class="relative z-10 w-full px-6 lg:px-80 pt-32 lg:pt-44 pb-16">

    <div class="w-full">
        <div class="border-b border-amber-400/20 pb-5 mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-xl lg:text-4xl font-bold text-amber-400 tracking-widest">
                    ADMIN PROFILE
                </h1>
                <p class="text-xs sm:text-sm text-neutral-400 mt-1">
                    Modify admin account details, email, and password.
                </p>
            </div>
<<<<<<< HEAD

=======
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" onclick="return confirm('Logout?')"
                        class="px-6 py-1.5 rounded-xl text-md font-bold text-neutral-950 bg-amber-400 hover:bg-amber-300 shadow-[0_0_15px_rgba(251,191,36,0.3)] hover:shadow-[0_0_20px_rgba(251,191,36,0.5)] transition cursor-pointer z-20">Logout
                    </button>
                </form>
>>>>>>> e9200bfcfcd23cfa941447799796f32c3e0e2cc3
            <a href="{{ route('dashboard-route') }}" 
               class="text-xs sm:text-sm text-amber-400 bg-neutral-900/60 hover:text-amber-300 hover:bg-neutral-900/20 border border-neutral-700 hover:border-amber-400/50 rounded-lg px-4 py-2 transition">
                Back
            </a>
            
        </div>
    </div>

    <div class="w-full rounded-2xl bg-neutral-900/40 backdrop-blur-2xl border border-amber-400/25 overflow-hidden">
        
        <!-- Header Tabel -->
        <div class="grid grid-cols-12 border-b border-amber-400/30 bg-neutral-950/40 divide-x divide-amber-400/20">
            <div class="col-span-4 px-5 lg:px-8 py-4">
                <p class="text-sm lg:text-lg font-bold text-amber-400 tracking-wide">Name</p>
            </div>
            <div class="col-span-5 px-5 lg:px-8 py-4">
                <p class="text-sm lg:text-lg font-bold text-amber-400 tracking-wide">Email</p>
            </div>
            <div class="col-span-3 px-5 lg:px-8 py-4 text-center">
                <p class="text-sm lg:text-lg font-bold text-amber-400 tracking-wide">Action</p>
            </div>
        </div>

        <!-- Isi Data -->
        @foreach ($userAdmins as $userAdmin)
        <div class="grid grid-cols-12 items-center border-b last:border-b-0 border-amber-400/15 hover:bg-white/5 transition divide-x divide-amber-400/20">
            
            <div class="col-span-4 px-5 lg:px-8 py-5">
                <p class="text-sm lg:text-base break-all text-neutral-100 font-bold tracking-wider">
                    {{ $userAdmin->name }}
                </p>
            </div>

            <div class="col-span-5 px-5 lg:px-8 py-5">
                <p class="text-sm lg:text-base break-all text-neutral-300">
                    {{ $userAdmin->email }}
                </p>
            </div>

            <div class="col-span-3 px-5 lg:px-8 py-5 flex justify-center">
                <a href="{{ route('edit-userAdmin', $userAdmin->id) }}"
                    class="text-amber-400 border border-amber-400/40 bg-amber-400/10 hover:bg-amber-400 hover:text-neutral-950 font-medium rounded-lg px-5 py-1.5 text-xs lg:text-sm transition">
                    Edit
                </a>
            </div>

        </div>
        @endforeach

    </div>

    <div class="mt-4">
        {{ $userAdmins->links() }}
    </div>
    
</section>
@endsection