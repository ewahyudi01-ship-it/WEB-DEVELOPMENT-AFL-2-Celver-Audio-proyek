@extends('mainLayout')

@section('content')
<section class="relative min-h-screen w-full bg-neutral-950 text-white py-12 px-4 sm:px-6 flex items-center justify-center">

    <div class="fixed top-0 left-0 w-full z-40">
        @include('shared.navbar')
    </div>
    @include('shared.rayLightEffect')

<<<<<<< HEAD
    <div class="relative z-10 w-full max-w-2xl bg-neutral-900/90 backdrop-blur-md border border-amber-500/20 rounded-2xl shadow-2xl p-6 sm:p-10 mt-16">
=======
    <div class="relative z-10 w-full max-w-2xl bg-neutral-900/90 backdrop-blur-md border border-amber-500/20 rounded-2xl shadow-2xl p-6 sm:p-10">
>>>>>>> e9200bfcfcd23cfa941447799796f32c3e0e2cc3
        <div class="border-b border-neutral-800 pb-5 mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-amber-400 tracking-wide">
                    Update Admin Profile
                </h1>
                <p class="text-xs sm:text-sm text-neutral-400 mt-1">
                    Modify admin name, email, or password.
                </p>
            </div>

            <a href="{{ route('profile-route') }}"
               class="text-xs sm:text-sm text-neutral-400 hover:text-amber-300 border border-neutral-700 hover:border-amber-400/50 rounded-lg px-3 py-1.5 transition">
                &larr; Back
            </a>
        </div>

        <form action="{{ route('update-userAdmin', $userAdmin) }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-neutral-200 mb-1.5">
                    Admin Name <span class="text-amber-400">*</span>
                </label>

                <input type="text" name="name"
                    value="{{ old('name', $userAdmin->name) }}"
                    placeholder="Enter admin name"
                    class="w-full rounded-xl bg-neutral-950/80 border @error('name') border-red-500 @else border-neutral-700 @enderror px-4 py-2.5 text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition">

                @error('name')
                    <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-neutral-200 mb-1.5">
                    Email <span class="text-amber-400">*</span>
                </label>

                <input type="email" name="email"
                    value="{{ old('email', $userAdmin->email) }}"
                    placeholder="Enter admin email"
                    class="w-full rounded-xl bg-neutral-950/80 border @error('email') border-red-500 @else border-neutral-700 @enderror px-4 py-2.5 text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition">

                @error('email')
                    <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-neutral-200 mb-1.5">
                    New Password <span class="text-xs text-neutral-500">(kosongkan jika tidak ingin mengubah password)</span>
                </label>

                <input type="password" name="password"
                    placeholder="Enter new password (min. 6 characters)"
                    class="w-full rounded-xl bg-neutral-950/80 border @error('password') border-red-500 @else border-neutral-700 @enderror px-4 py-2.5 text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition">

                @error('password')
                    <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-neutral-800">
                <button type="submit"
                    class="px-6 py-2.5 rounded-xl text-sm font-bold text-neutral-950 bg-amber-400 hover:bg-amber-300 shadow-[0_0_15px_rgba(251,191,36,0.3)] hover:shadow-[0_0_20px_rgba(251,191,36,0.5)] transition cursor-pointer">
                    Update Data
                </button>
            </div>

        </form>
    </div>
</section>
@endsection