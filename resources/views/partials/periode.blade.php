{{-- Pemilih periode bulanan. Butuh variabel $periode (format YYYY-MM). --}}
<form method="GET" action="{{ url()->current() }}" class="flex items-center gap-2">
    <label for="periode" class="text-xs font-semibold uppercase tracking-wider text-stone-500">Periode</label>
    <input type="month" id="periode" name="periode" value="{{ $periode }}"
        onchange="this.form.submit()"
        class="rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-sm text-stone-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
</form>
