<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Hasil Ranking Metode SAW
        </h2>
    </x-slot>

    <div class="py-10">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <table class="table-auto w-full border border-collapse">

                    <thead>

                        <tr class="bg-gray-200">

                            <th class="border px-4 py-2">
                                Ranking
                            </th>

                            <th class="border px-4 py-2">
                                Nama Karyawan
                            </th>

                            <th class="border px-4 py-2">
                                Nilai Preferensi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($hasil as $item)

                        <tr>

                            <td class="border px-4 py-2 text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td class="border px-4 py-2">
                                {{ $item['nama'] }}
                            </td>

                            <td class="border px-4 py-2">
                                {{ $item['total'] }}
                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>