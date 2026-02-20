<div>
    <div class="p-2">
        <div class="flex gap-4 mb-2">
            <div>
                <select wire:model="filter" class="rounded border-gray-300">
                    <option value="nama">Nama</option>
                    <option value="alamat">Alamat</option>
                    <option value="kk">No. KK</option>
                </select>
            </div>
            <div class="flex-1">
                <input type="text" wire:model.debounce.300ms="search" class="w-full rounded border-gray-300"
                    placeholder="Cari...">
            </div>
            <div>
                <button wire:click="doSearch" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    Cari
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left  text-gray-500  border">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 ">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-center">
                            KK
                        </th>
                        <th scope="col" class="px-6 py-3 text-center">
                            Nama KK
                        </th>
                        <th scope="col" class="px-6 py-3 text-center">
                            NIK
                        </th>
                        <th scope="col" class="px-6 py-3 text-center">
                            Alamat
                        </th>
                        <th scope="col" class="px-6 py-3 text-center">
                            RT / RW
                        </th>

                        <th scope="col" class="px-6 py-3 text-center">
                            Kecamatan / Desa
                        </th>


                        <th scope="col" class="px-6 py-3 text-center">
                            Jumlah Anggota Keluarga
                        </th>
                        <th scope="col" class="px-6 py-3 text-center">
                            Skore
                        </th>

                        <th scope="col" class="px-6 py-3 text-center">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3 text-center">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($keluargas as $keluarga)
                    <tr class="odd:bg-white even:bg-gray-50  border-b ">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap text-center ">
                            {{ $keluarga->kk ?? "-" }}

                        </th>
                        <td class="px-6 py-4">
                            @if($keluarga->kepalaKeluarga && $keluarga->kepalaKeluarga->nama)
                            {{ $keluarga->kepalaKeluarga->nama }}
                            @else
                            <center><span class="bg-red-500 text-white text-xs px-2 py-2 font-bold">belum di set</span>
                            </center>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($keluarga->kepalaKeluarga && $keluarga->kepalaKeluarga->nik)
                            {{ $keluarga->kepalaKeluarga->nik }}
                            @else
                            <center><span class="bg-red-500 text-white text-xs px-2 py-2 font-bold">belum di set</span>
                            </center>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            {{ $keluarga->alamat ?? "-" }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            {{ $keluarga->rt ?? "-" }} / {{ $keluarga->rw ?? "-" }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $keluarga->kecamatan->nama_kecamatan ?? "-" }} <br> {{ $keluarga->desa->nama_desa ?? "-"
                            }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            {{ $keluarga->anggota->count() ?? 0 }}
                        </td>
                        <td class="px-6 py-4 text-center">

                            {{ $keluarga->getClassificationAttribute() }} <b>({{ $keluarga->skore ?? 0 }})</b>
                        </td>

                        <td class="px-6 py-4 text-center">
                            @if($keluarga->pendingChanges->where('status','pending')->count() > 0)
                            <span class="bg-yellow-400 text-white text-xs px-2 py-2 font-bold">pending</span>
                            @else
                            <span class="bg-green-400 text-white text-xs px-2 py-2 font-bold">verified</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('keluarga.show', $keluarga->id) }}"
                                class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Detail</a>
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

        @if($keluargas->hasPages())

        <div class="mt-4">
            {{ $keluargas->links() }}
        </div>
        @endif


    </div>
</div>