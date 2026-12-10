<x-app-layout>

<div class="space-y-6 max-w-xl">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Profil Saya</h1>
        <p class="text-sm text-slate-500 mt-1">Perbarui informasi akun dan foto profil Anda</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 h-24 relative">
            <div class="absolute -bottom-8 left-6">
                @if($karyawan && $karyawan->foto)
                    <img id="foto-preview" src="{{ Storage::url($karyawan->foto) }}" alt="Foto profil"
                        class="w-16 h-16 rounded-2xl bg-white shadow-lg object-cover border-4 border-white">
                @else
                    <div id="foto-initial" class="w-16 h-16 rounded-2xl bg-white shadow-lg flex items-center justify-center text-2xl font-extrabold text-indigo-600 border-4 border-white">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <img id="foto-preview" src="" alt="Foto profil"
                        class="hidden w-16 h-16 rounded-2xl bg-white shadow-lg object-cover border-4 border-white">
                @endif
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

            <form method="POST" action="/update-profil" enctype="multipart/form-data">
                @csrf
                <div class="space-y-5">

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2">Foto Profil</label>
                        <input type="file" name="foto" id="foto-input" accept="image/png,image/jpeg"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-600
                                      file:mr-3 file:px-3 file:py-1.5 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-semibold">
                        <p class="text-xs text-slate-400 mt-2">JPG atau PNG, maksimal 2MB. Pratinjau muncul otomatis sebelum disimpan.</p>
                        @error('foto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl transition-all duration-200 shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <div class="bg-slate-50 rounded-2xl border border-slate-200 p-5 text-sm text-slate-500">
        Role: <span class="font-semibold text-slate-700 capitalize">{{ Auth::user()->role }}</span> &nbsp;·&nbsp;
        Bergabung: <span class="font-semibold text-slate-700">{{ Auth::user()->created_at->locale('id')->isoFormat('D MMMM Y') }}</span>
    </div>

</div>

<script>
document.getElementById('foto-input').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;

    const preview = document.getElementById('foto-preview');
    const initial = document.getElementById('foto-initial');

    preview.src = URL.createObjectURL(file);
    preview.classList.remove('hidden');

    if (initial) initial.classList.add('hidden');
});
</script>

</x-app-layout>
