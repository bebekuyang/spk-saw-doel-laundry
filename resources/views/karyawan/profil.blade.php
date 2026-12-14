<x-app-layout>

<div class="space-y-6 max-w-xl">

    <div>
        <h1 class="text-2xl font-bold text-stone-800">Profil Saya</h1>
        <p class="text-sm text-stone-500 mt-1">Perbarui informasi akun Anda</p>
    </div>

    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">

        <div class="bg-gradient-to-r from-orange-500 to-amber-500 h-24 relative">
            <div class="absolute -bottom-8 left-6">
                <div class="w-16 h-16 rounded-2xl bg-white shadow-lg flex items-center justify-center text-2xl font-extrabold text-orange-600 border-4 border-white">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            </div>
        </div>

        <div class="pt-12 px-6 pb-6">

            @if(session('success'))
            <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-5 text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('success') }}
            </div>
            @endif

            <form method="POST" action="/update-profil">
                @csrf
                <div class="space-y-5">

                    <div>
                        <label class="block text-xs font-semibold text-stone-600 uppercase tracking-wider mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ Auth::user()->name }}" readonly
                               class="w-full border border-stone-200 bg-stone-50 text-stone-500 rounded-xl px-4 py-3 text-sm cursor-not-allowed">
                        <p class="text-xs text-stone-400 mt-1">Nama mengikuti data karyawan dan tidak dapat diubah.</p>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-600 uppercase tracking-wider mb-2">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                               class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm text-stone-800 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-xl transition-all duration-200 shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <div class="bg-stone-50 rounded-2xl border border-stone-200 p-5 text-sm text-stone-500">
        Role: <span class="font-semibold text-stone-700 capitalize">{{ Auth::user()->role }}</span> &nbsp;·&nbsp;
        Bergabung: <span class="font-semibold text-stone-700">{{ Auth::user()->created_at->locale('id')->isoFormat('D MMMM Y') }}</span>
    </div>

</div>

</x-app-layout>