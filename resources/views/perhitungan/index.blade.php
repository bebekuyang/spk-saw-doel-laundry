<x-app-layout>

<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-stone-800">Perhitungan Metode SAW</h1>
            <p class="text-sm text-stone-500 mt-1">Langkah demi langkah dari data penilaian sampai peringkat akhir</p>
        </div>
        <div class="flex items-center gap-3">
            @include('partials.periode')
            <a href="{{ url('/laporan') }}?periode={{ $periode }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-xs font-semibold px-4 py-2 rounded-full transition">
                Cetak PDF
            </a>
            <a href="#simulasi"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-xs font-semibold px-4 py-2 rounded-full transition">
                Coba Kalkulator
            </a>
            <span class="inline-flex items-center gap-2 bg-orange-50 text-orange-700 text-xs font-semibold px-4 py-2 rounded-full border border-orange-200">
                Metode SAW
            </span>
        </div>
    </div>

    @if(count($karyawan) == 0 || count($kriteria) == 0)

        <div class="bg-white rounded-2xl shadow-sm border border-stone-100 p-8 text-center text-stone-500 text-sm">
            Data karyawan atau kriteria belum ada, jadi perhitungan belum bisa ditampilkan.
        </div>

    @else

    {{-- Rumus --}}
    <div class="bg-orange-50 border border-orange-200 rounded-2xl p-6 text-sm text-stone-700 space-y-2">
        <p class="font-semibold text-orange-700">Rumus yang dipakai</p>
        <p>Normalisasi kriteria <strong>benefit</strong>: <code class="font-semibold">rij = xij / max(xij)</code></p>
        <p>Normalisasi kriteria <strong>cost</strong>: <code class="font-semibold">rij = min(xij) / xij</code></p>
        <p>Nilai preferensi: <code class="font-semibold">Vi = &Sigma; (wj &times; rij)</code>, dengan <code class="font-semibold">wj = bobot kriteria / total bobot</code></p>
    </div>

    {{-- Langkah 1: Kriteria dan bobot --}}
    <div class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100 flex items-center gap-3">
            <span class="w-7 h-7 rounded-full bg-orange-100 text-orange-700 inline-flex items-center justify-center text-xs font-bold">1</span>
            <p class="text-sm text-stone-700 font-semibold">Kriteria dan bobot</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-100">
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Kode</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Kriteria</th>
                        <th class="text-center px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Atribut</th>
                        <th class="text-center px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Bobot</th>
                        <th class="text-center px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Bobot (wj)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @foreach($kriteria as $kr)
                    <tr>
                        <td class="px-6 py-3 font-semibold text-stone-800">{{ $kr->kode_kriteria }}</td>
                        <td class="px-6 py-3 text-stone-700">{{ $kr->nama_kriteria }}</td>
                        <td class="px-6 py-3 text-center text-stone-600">{{ ucfirst($kr->atribut) }}</td>
                        <td class="px-6 py-3 text-center text-stone-600">{{ $kr->bobot + 0 }}</td>
                        <td class="px-6 py-3 text-center font-semibold text-orange-600">
                            {{ number_format($totalBobot > 0 ? $kr->bobot / $totalBobot : 0, 2) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Langkah 2: Matriks keputusan --}}
    <div class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100 flex items-center gap-3">
            <span class="w-7 h-7 rounded-full bg-orange-100 text-orange-700 inline-flex items-center justify-center text-xs font-bold">2</span>
            <p class="text-sm text-stone-700 font-semibold">Matriks keputusan (X)</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-100">
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Karyawan</th>
                        @foreach($kriteria as $kr)
                        <th class="text-center px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">{{ $kr->kode_kriteria }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @foreach($karyawan as $k)
                    <tr>
                        <td class="px-6 py-3 font-semibold text-stone-800">{{ $k->nama_karyawan }}</td>
                        @foreach($kriteria as $kr)
                        <td class="px-6 py-3 text-center text-stone-700">{{ ($x[$k->id][$kr->id] ?? 0) + 0 }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                    <tr class="bg-orange-50/60">
                        <td class="px-6 py-3 font-semibold text-orange-700">Nilai maksimum</td>
                        @foreach($kriteria as $kr)
                        <td class="px-6 py-3 text-center font-semibold text-orange-700">{{ $maks[$kr->id] + 0 }}</td>
                        @endforeach
                    </tr>
                    <tr class="bg-orange-50/60">
                        <td class="px-6 py-3 font-semibold text-orange-700">Nilai minimum</td>
                        @foreach($kriteria as $kr)
                        <td class="px-6 py-3 text-center font-semibold text-orange-700">{{ $min[$kr->id] + 0 }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Langkah 3: Normalisasi --}}
    <div class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100 flex items-center gap-3">
            <span class="w-7 h-7 rounded-full bg-orange-100 text-orange-700 inline-flex items-center justify-center text-xs font-bold">3</span>
            <p class="text-sm text-stone-700 font-semibold">Matriks ternormalisasi (R)</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-100">
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Karyawan</th>
                        @foreach($kriteria as $kr)
                        <th class="text-center px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">{{ $kr->kode_kriteria }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @foreach($karyawan as $k)
                    <tr>
                        <td class="px-6 py-3 font-semibold text-stone-800">{{ $k->nama_karyawan }}</td>
                        @foreach($kriteria as $kr)
                        <td class="px-6 py-3 text-center text-stone-700">{{ number_format($r[$k->id][$kr->id] ?? 0, 4) }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Langkah 4: Nilai preferensi --}}
    <div class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100 flex items-center gap-3">
            <span class="w-7 h-7 rounded-full bg-orange-100 text-orange-700 inline-flex items-center justify-center text-xs font-bold">4</span>
            <p class="text-sm text-stone-700 font-semibold">Nilai preferensi (Vi) dan peringkat</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-100">
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Rank</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Karyawan</th>
                        @foreach($kriteria as $kr)
                        <th class="text-center px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">wj &times; r ({{ $kr->kode_kriteria }})</th>
                        @endforeach
                        <th class="text-center px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Vi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @foreach($ranking as $item)
                    <tr class="{{ $loop->iteration == 1 ? 'bg-yellow-50/50' : '' }}">
                        <td class="px-6 py-3 font-bold text-stone-700">{{ $loop->iteration }}</td>
                        <td class="px-6 py-3 font-semibold text-stone-800">{{ $item['nama'] }}</td>
                        @foreach($kriteria as $kr)
                        <td class="px-6 py-3 text-center text-stone-600">
                            {{ number_format(($r[$item['id']][$kr->id] ?? 0) * ($totalBobot > 0 ? $kr->bobot / $totalBobot : 0), 4) }}
                        </td>
                        @endforeach
                        <td class="px-6 py-3 text-center text-lg font-extrabold {{ $loop->iteration == 1 ? 'text-yellow-600' : 'text-orange-600' }}">
                            {{ number_format($item['nilai'], 4) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Kesimpulan --}}
    @if(count($ranking) > 0)
    <div class="bg-gradient-to-r from-yellow-400 to-amber-500 rounded-2xl shadow-lg p-6 text-white">
        <p class="text-xs uppercase tracking-wider text-yellow-100">Kesimpulan</p>
        <p class="text-lg font-bold mt-1">
            Karyawan terbaik adalah {{ $ranking[0]['nama'] }} dengan nilai preferensi {{ number_format($ranking[0]['nilai'], 4) }}.
        </p>
    </div>
    @endif

    {{-- Kalkulator Simulasi --}}
    @php
        $simKriteria = $kriteria->map(fn ($kr) => [
            'id'     => $kr->id,
            'kode'   => $kr->kode_kriteria,
            'nama'   => $kr->nama_kriteria,
            'bobot'  => (float) $kr->bobot,
            'atribut' => $kr->atribut,
        ])->values();

        $simKaryawan = $karyawan->map(fn ($k) => [
            'id'    => $k->id,
            'nama'  => $k->nama_karyawan,
            'nilai' => $kriteria->map(fn ($kr) => ($x[$k->id][$kr->id] ?? 0) + 0)->values(),
        ])->values();

        $urutAsli = collect($ranking)->pluck('id')->values();
    @endphp

    <div id="simulasi" class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="w-7 h-7 rounded-full bg-orange-500 text-white inline-flex items-center justify-center text-xs font-bold">+</span>
                <div>
                    <p class="text-sm text-stone-700 font-semibold">Kalkulator Simulasi</p>
                    <p class="text-xs text-stone-500">Ubah bobot atau nilai, peringkat langsung berubah. Data asli tidak tersimpan atau berubah.</p>
                </div>
            </div>
            <button type="button" id="sim-reset"
                class="text-xs font-semibold px-4 py-2 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 transition">
                Reset ke data asli
            </button>
        </div>

        <div class="p-6 space-y-6">

            {{-- Bobot --}}
            <div>
                <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider mb-3">Bobot kriteria</p>
                <div id="sim-bobot" class="grid grid-cols-2 md:grid-cols-4 gap-4"></div>
                <p id="sim-total" class="text-xs text-stone-500 mt-3"></p>
            </div>

            {{-- Nilai --}}
            <div>
                <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider mb-3">Nilai karyawan</p>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-stone-50 border-b border-stone-100">
                                <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Karyawan</th>
                                @foreach($kriteria as $kr)
                                <th class="text-center px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">{{ $kr->kode_kriteria }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody id="sim-nilai" class="divide-y divide-stone-50"></tbody>
                    </table>
                </div>
            </div>

            {{-- Hasil --}}
            <div>
                <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider mb-3">Hasil simulasi</p>
                <p id="sim-pesan" class="text-sm font-semibold text-stone-700 mb-3"></p>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-stone-50 border-b border-stone-100">
                                <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Rank</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Karyawan</th>
                                <th class="text-center px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Vi</th>
                                <th class="text-center px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Perubahan</th>
                            </tr>
                        </thead>
                        <tbody id="sim-hasil" class="divide-y divide-stone-50"></tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
    (function () {
        var kriteria  = @json($simKriteria);
        var karyawan  = @json($simKaryawan);
        var urutAsli  = @json($urutAsli);

        var bobotWrap = document.getElementById('sim-bobot');
        var nilaiBody = document.getElementById('sim-nilai');
        var hasilBody = document.getElementById('sim-hasil');
        var totalEl   = document.getElementById('sim-total');
        var pesanEl   = document.getElementById('sim-pesan');
        var resetBtn  = document.getElementById('sim-reset');

        var inputClass = 'w-20 text-center rounded-lg border border-stone-200 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300';

        var bobotInputs = [];
        var nilaiInputs = [];

        // Bangun input bobot
        kriteria.forEach(function (kr, j) {
            var box = document.createElement('div');
            box.className = 'bg-stone-50 border border-stone-100 rounded-xl p-4';

            var label = document.createElement('p');
            label.className = 'text-xs font-semibold text-stone-600 mb-2';
            label.textContent = kr.kode + ' - ' + kr.nama;

            var input = document.createElement('input');
            input.type = 'number';
            input.min = '0';
            input.step = 'any';
            input.value = kr.bobot;
            input.className = inputClass;
            input.addEventListener('input', hitung);

            var wj = document.createElement('p');
            wj.className = 'text-xs text-orange-600 font-semibold mt-2';
            wj.id = 'sim-wj-' + j;

            box.appendChild(label);
            box.appendChild(input);
            box.appendChild(wj);
            bobotWrap.appendChild(box);
            bobotInputs.push(input);
        });

        // Bangun input nilai
        karyawan.forEach(function (k, i) {
            var tr = document.createElement('tr');
            tr.style.animation = 'none';

            var tdNama = document.createElement('td');
            tdNama.className = 'px-4 py-2 font-semibold text-stone-800';
            tdNama.textContent = k.nama;
            tr.appendChild(tdNama);

            nilaiInputs[i] = [];

            kriteria.forEach(function (kr, j) {
                var td = document.createElement('td');
                td.className = 'px-4 py-2 text-center';

                var input = document.createElement('input');
                input.type = 'number';
                input.step = 'any';
                input.value = k.nilai[j];
                input.className = inputClass;
                input.addEventListener('input', hitung);

                td.appendChild(input);
                tr.appendChild(td);
                nilaiInputs[i][j] = input;
            });

            nilaiBody.appendChild(tr);
        });

        function angka(el) {
            var v = parseFloat(el.value);
            return isNaN(v) ? 0 : v;
        }

        function hitung() {
            var bobot = kriteria.map(function (kr, j) { return angka(bobotInputs[j]); });
            var totalBobot = bobot.reduce(function (a, b) { return a + b; }, 0);

            var nilai = karyawan.map(function (k, i) {
                return kriteria.map(function (kr, j) { return angka(nilaiInputs[i][j]); });
            });

            var maks = [];
            var mins = [];

            kriteria.forEach(function (kr, j) {
                var kolom = nilai.map(function (baris) { return baris[j]; });
                var positif = kolom.filter(function (v) { return v > 0; });
                maks[j] = Math.max.apply(null, kolom);
                mins[j] = positif.length ? Math.min.apply(null, positif) : 0;
            });

            var hasil = karyawan.map(function (k, i) {
                var total = 0;

                kriteria.forEach(function (kr, j) {
                    var v = nilai[i][j];
                    var r = 0;

                    if (kr.atribut === 'benefit') {
                        r = maks[j] > 0 ? v / maks[j] : 0;
                    } else {
                        r = v > 0 ? mins[j] / v : 0;
                    }

                    total += r * (totalBobot > 0 ? bobot[j] / totalBobot : 0);
                });

                return { id: k.id, nama: k.nama, nilai: total };
            });

            hasil.sort(function (a, b) { return b.nilai - a.nilai; });

            // Info bobot
            kriteria.forEach(function (kr, j) {
                var w = totalBobot > 0 ? bobot[j] / totalBobot : 0;
                document.getElementById('sim-wj-' + j).textContent = 'wj = ' + w.toFixed(2);
            });

            var totalTeks = 'Total bobot: ' + (Math.round(totalBobot * 100) / 100);
            if (Math.abs(totalBobot - 100) > 0.0001) {
                totalTeks += ' (bukan 100, tetap dihitung: wj = bobot / total bobot)';
            }
            totalEl.textContent = totalTeks;

            // Tabel hasil
            hasilBody.innerHTML = '';

            hasil.forEach(function (h, idx) {
                var posisiAsli = urutAsli.indexOf(h.id) + 1;
                var posisiBaru = idx + 1;
                var selisih = posisiAsli - posisiBaru;

                var tr = document.createElement('tr');
                tr.style.animation = 'none';
                if (idx === 0) { tr.className = 'bg-yellow-50/50'; }

                var tdRank = document.createElement('td');
                tdRank.className = 'px-4 py-3 font-bold text-stone-700';
                tdRank.textContent = posisiBaru;

                var tdNama = document.createElement('td');
                tdNama.className = 'px-4 py-3 font-semibold text-stone-800';
                tdNama.textContent = h.nama;

                var tdVi = document.createElement('td');
                tdVi.className = 'px-4 py-3 text-center font-extrabold ' + (idx === 0 ? 'text-yellow-600' : 'text-orange-600');
                tdVi.textContent = h.nilai.toFixed(4);

                var tdUbah = document.createElement('td');
                tdUbah.className = 'px-4 py-3 text-center text-xs font-semibold';
                if (selisih > 0) {
                    tdUbah.className += ' text-emerald-600';
                    tdUbah.textContent = '\u25B2 naik ' + selisih;
                } else if (selisih < 0) {
                    tdUbah.className += ' text-red-500';
                    tdUbah.textContent = '\u25BC turun ' + Math.abs(selisih);
                } else {
                    tdUbah.className += ' text-stone-400';
                    tdUbah.textContent = '-';
                }

                tr.appendChild(tdRank);
                tr.appendChild(tdNama);
                tr.appendChild(tdVi);
                tr.appendChild(tdUbah);
                hasilBody.appendChild(tr);
            });

            // Pesan karyawan terbaik
            var juaraAsli = karyawan.filter(function (k) { return k.id === urutAsli[0]; })[0];
            if (hasil.length > 0 && juaraAsli) {
                if (hasil[0].id === juaraAsli.id) {
                    pesanEl.textContent = 'Karyawan terbaik tetap ' + hasil[0].nama + '.';
                } else {
                    pesanEl.textContent = 'Karyawan terbaik berubah: ' + juaraAsli.nama + ' menjadi ' + hasil[0].nama + '.';
                }
            }
        }

        resetBtn.addEventListener('click', function () {
            kriteria.forEach(function (kr, j) { bobotInputs[j].value = kr.bobot; });
            karyawan.forEach(function (k, i) {
                kriteria.forEach(function (kr, j) { nilaiInputs[i][j].value = k.nilai[j]; });
            });
            hitung();
        });

        hitung();
    })();
    </script>

    @endif

</div>

</x-app-layout>