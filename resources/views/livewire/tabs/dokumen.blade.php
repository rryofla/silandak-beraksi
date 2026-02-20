<div>
    <!-- list data path,filename,keterangan,is_foto -->
    <!-- form upload file,keterangan,jenis file -->
    <form action="{{ route('keluarga.uploadFile',$documents->id) }}" method="post" enctype="multipart/form-data">
        @csrf

        <table class="w-full">
            <tr>
                <td>
                    <input type="file" name="file" class="border w-full" />
                </td>
            </tr>
            <tr>
                <td>
                    <textarea name="keterangan" class="border w-full"></textarea>
                </td>
            </tr>
            <tr>
                <td>
                    <select name="jenis">
                        <option value="0">Dokumen</option>
                        <option value="1">Foto</option>
                    </select>
                </td>
                <td>
                    <button type="submit" class="p-2 bg-blue-300">Upload</button>
                </td>
            </tr>
        </table>
    </form>




    @if($documents->files->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mt-6">
        @foreach($documents->files as $dok)
        <div class="bg-white border shadow-md overflow-hidden p-2">
            <div class="aspect-w-16 aspect-h-12">
                <img src="{{ asset('storage/'.$dok->path) }}"
                    class="w-full h-64 object-cover hover:scale-105 transition-transform duration-300"
                    alt="{{ $dok->keterangan }}" />

            </div>
            <div class="p-3">
                <p class="text-sm text-gray-600 truncate">{{ $dok->keterangan }}</p>


                <a href="{{ route('keluarga.deleteFile', $dok->id) }}"
                    class="bg-red-500 text-white p-2 mt-2 inline-block">Hapus</a>


            </div>
        </div>
        @endforeach
    </div>
    @else
    <p class="text-sm text-gray-500">Belum ada data</p>
    @endif
</div>