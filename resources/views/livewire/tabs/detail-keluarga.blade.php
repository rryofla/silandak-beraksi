<div class="bg-white shadow-sm p-2 flex gap-4 border">
    @if($familyDetail)
    <table class="border w-full">
        <tr class="border-b">
            <td class="py-3 px-3 font-bold bg-gray-100 uppercase">
                Kartu Keluarga
            </td>
            <td class="py-3 px-3">
                {{ $familyDetail->kk ?? "belum diset" }}
                @if($familyDetail->pendingChanges()->where('status','pending')->count() > 0)
                <span class="bg-yellow-400 text-white text-xs px-2 py-2 font-bold">pending</span>
                @else
                <span class="bg-green-400 text-white text-xs px-2 py-2 font-bold">verified</span>
                @endif

            </td>
        </tr>
        <tr class="border-b">
            <td class="py-3 px-3 font-bold bg-gray-100">
                KEPALA KELUARGA
            </td>
            <td class="py-3 px-3">
                @if($familyDetail->kepalaKeluarga && $familyDetail->kepalaKeluarga->nama)
                {{ $familyDetail->kepalaKeluarga->nama }} / {{ $familyDetail->kepalaKeluarga->nik }}
                @else
                <span class="bg-red-500 text-white text-xs px-2 py-2 font-bold">belum di set</span>
                @endif

            </td>
        </tr>
        <tr class="border-b uppercase">
            <td class="py-3 px-3 font-bold bg-gray-100">
                Alamat
            </td>
            <td class="py-3 px-3">
                {{ $familyDetail->alamat ?? "belum diset" }}
            </td>
        </tr>
    </table>

    <table class="border w-full">
        <tr class="border-b">
            <td class="py-3 px-3 font-bold bg-gray-100 uppercase">
                DESA
            </td>
            <td class="py-3 px-3">
                {{ $familyDetail->desa->nama_desa ?? "belum diset" }}

            </td>
        </tr>
        <tr class="border-b">
            <td class="py-3 px-3 font-bold bg-gray-100">
                KECAMATAN
            </td>
            <td class="py-3 px-3">
                {{ $familyDetail->kecamatan->nama_kecamatan ?? "belum diset" }}

            </td>
        </tr>
        <tr class="border-b uppercase">
            <td class="py-3 px-3 font-bold bg-gray-100">
                KABUPATEN
            </td>
            <td class="py-3 px-3">
                TANAH BUMBU
            </td>
        </tr>
    </table>
    .

    @else
    <div class="text-center py-4 text-gray-500">
        Data keluarga tidak ditemukan
    </div>
    @endif
</div>

<div class="bg-white shadow-sm p-2 mt-2 border">
    <div class="p-2 bg-blue-100 font-bold w-full">
        DETAIL PENILAIAN
    </div>
    <table class="w-full text-sm text-left text-gray-500 border">
        <tr>
            <td colspan="2" class="py-3 px-3 font-bold border-b bg-gray-100">
                INFORMASI KELUARGA
            </td>
        </tr>
        <tr>
            <td class="py-3 px-3 font-semibold border-b">JUMLAH ANGGOTA KELUARGA BEKERJA</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->jumlahAnggota->value ?? "belum
                diset" }}
            </td>
        </tr>
        <tr>
            <td colspan="2" class="py-3 px-3 font-bold border-b bg-gray-100">
                KONDISI RUMAH
            </td>
        </tr>
        <tr>
            <td class="py-3 px-3 font-semibold border-b">STATUS KEPEMILIKAN RUMAH</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->staBangunan->value ?? "belum
                diset"}}
            </td>
        </tr>
        <tr>
            <td class="py-3 px-3 font-semibold border-b">LUAS BANGUNAN</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->luasBangunan->value ?? "belum
                diset"}}
            </td>
        </tr>
        <tr>
            <td class="py-3 px-3 font-semibold border-b">BAHAN ATAP</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->atap->value ?? "belum diset" }}</td>
        </tr>
        <tr>
            <td class="py-3 px-3 font-semibold border-b">JENIS LANTAI TEMPAT TINGGAL</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->lantai->value ?? "belum diset"}}
            </td>
        </tr>
        <tr>
            <td class="py-3 px-3 font-semibold border-b">DINDING RUMAH</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->dinding->value ?? "belum diset" }}
            </td>
        </tr>
        <tr>
            <td colspan="2" class="py-3 px-3 font-bold border-b bg-gray-100">
                KONDISI SOSIAL EKONOMI
            </td>
        </tr>
        <tr>
            <td class="py-3 px-3 font-semibold border-b uppercase">
                Hanya Mampu Membeli 1 Stel Pakaian Baru Dalam Setahun
            </td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->pakaian->value ?? "belum diset" }}
            </td>
        </tr>
        <tr>
            <td class="py-3 px-3 font-semibold border-b uppercase">Hanya mampu mengkonsumsi
                daging/ayam/susu</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->makanDaging->value ?? "belum diset"
                }}
            </td>
        </tr>
        <tr>
            <td class="py-3 px-3 font-semibold border-b uppercase">
                Hanya sanggup makan dalam satu hari sebanyak
            </td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->makan->value ?? "belum diset" }}
            </td>
        </tr>
        <tr>
            <td class="py-3 px-3 font-semibold border-b uppercase">Kemampuan Membayar biaya pengobatan
                di puskesmas/ poliklinik
            </td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->obat->value ?? "belum diset" }}</td>
        </tr>



        <tr>
            <td class="py-3 px-3 font-semibold border-b uppercase">Mempunyai kemampuan hanya
                menyekolahkan anaknya sampai jenjang
                pendidikan</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->biayaSekolah->value ?? "belum diset"
                }}
            </td>
        </tr>

        <tr>
            <td class="py-3 px-3 font-semibold border-b uppercase">Sumber Air Minum</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->sumberAir->value ?? "belum diset" }}
            </td>
        </tr>
        <tr>
            <td class="py-3 px-3 font-semibold border-b uppercase">Fasilitas Buang Air Besar</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->sanitasiBab->value ?? "belum diset"
                }}
            </td>
        </tr>

        <tr>
            <td class="py-3 px-3 font-semibold border-b uppercase">Sumber penerangan rumah tangga</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->sumberPenerangan->value ?? "belum
                diset"
                }}</td>
        </tr>

        <tr>
            <td class="py-3 px-3 font-semibold border-b uppercase">Bahan bakar untuk memasak sehari-hari
            </td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->energiMemasak->value ?? "belum
                diset" }}
            </td>
        </tr>


        <tr>
            <td class="py-3 px-3 font-semibold border-b uppercase">transportasi</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->transportasi->value ?? "belum diset"
                }}
            </td>
        </tr>

        <tr>
            <td class="py-3 px-3 font-semibold border-b uppercase">pendidikan Kepala Keluarga</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->pendidikan->value ?? "belum diset"
                }}
            </td>
        </tr>
        <tr>
            <td class="py-3 px-3 font-semibold border-b uppercase">Pekerjaan Kepala Keluarga</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->pekerjaan->value ?? "belum diset" }}
            </td>
        </tr>
        <tr>
            <td class="py-3 px-3 font-semibold border-b uppercase">Penghasilan Kepala Keluarga per bulan
            </td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->penghasilan->value ?? "belum diset"
                }}
            </td>
        </tr>
        <tr>
            <td class="py-3 px-3 font-semibold border-b uppercase">Kepemilikan aset yang mudah/cepat
                dijual seperti sepeda motor kredit/ non kredit, emas, ternak, kapal motor, atau barang
                modal lainnya.</td>
            <td class="py-3 px-3 text-right border-b">{{ $familyDetail->asetBisaDijual->value ?? "belum
                diset"
                }}</td>
        </tr>
        <tr>
            <td colspan="2" class="p-6">
                <div class="text-center font-bold text-6xl">
                    {{ $familyDetail->getSkoreAttribute() }}

                </div>
                <div class="text-center font-bold text-xl">
                    {{$familyDetail->getClassificationAttribute() }}
                </div>


            </td>
        </tr>
    </table>
</div>