<div>
    <table class="w-full text-sm  text-gray-500  border">
        <thead>
            <tr class="text-center">
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase text-center">
                    FOTO</th>
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase text-center">
                    Nama / NIK</th>

                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase text-center">
                    Hubungan</th>
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase text-center">
                    Tempat Lahir</th>
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase text-center">
                    Tanggal Lahir</th>
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase text-center">
                    Jenis Kelamin</th>
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase text-center">
                    Umur</th>
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase text-center">
                    Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($familyDetail->anggota as $anggota)
            @php
            $birthDate = \Carbon\Carbon::parse($anggota->tgl_lahir);
            $now = \Carbon\Carbon::now();
            $years = (int)$birthDate->diffInYears($now);

            @endphp
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                    <!-- foto anggota -->


                    <img src="{{ $anggota->foto ? asset('storage/' . $anggota->foto->filename) : asset('foto_default.jpg') }}"
                        class="h-auto w-32" alt="foto anggota">




                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $anggota->nama }}
                    <br>
                    {{ $anggota->nik }}
                    @if($anggota->pendingChanges->where('status','pending')->count() > 0) <span
                        class="bg-yellow-400 text-white text-xs px-2 py-2 font-bold">pending</span>
                    @endif

                </td>

                <td class="px-6 py-4 whitespace-nowrap">{{ $anggota->hubunganKeluarga->value ?? '-' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">{{ $anggota->tmp_lahir }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{
                    \Carbon\Carbon::parse($anggota->tgl_lahir)->format('d/m/Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ $anggota->sex == 1 ? 'Laki-laki' :
                    'Perempuan' }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $years }} tahun
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex flex-col space-y-1"> <a href="{{ route('anggota.show', $anggota->id) }}"
                            class="text-blue-600 hover:text-blue-800">Detail</a>

                    </div>







                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="flex  py-2">
        <a href="{{ route('anggota.create', ['keluarga' => $familyDetail->id]) }}"
            class="w-full p-2 bg-blue-500 text-white text-center hover:bg-blue-600">Tambah Anggota
            Keluarga</a>
    </div>

</div>