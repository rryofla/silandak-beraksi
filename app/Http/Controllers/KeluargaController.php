<?php

namespace App\Http\Controllers;

use App\Models\Keluarga;
use App\Models\KeluargaFile;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KeluargaController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');
    $filter = $request->input('filter');

    $query = Keluarga::with('anggota');
    
    if (auth()->user()->level != 'admin') {
        $query->where('desa_id', auth()->user()->desa_id);
    }

    $query->when($search, function($query) use ($search, $filter) {
        if ($filter == 'nama' || $filter == 'nik') {
            $query->whereHas('anggota', function($q) use ($search, $filter) {
                $q->where($filter, 'LIKE', "%{$search}%");
            });
        } else if (in_array($filter, ['kk', 'alamat'])) {
            $query->where($filter, 'LIKE', "%{$search}%");
        } 
    });

    $keluargas = $query->paginate(25);
    return view('keluarga.index', compact('keluargas', 'search'));
}

    public function create() {
        $atap = \App\Models\Atap::all();
        $bangunan = \App\Models\Bangunan::all();
        $asetBisaDijual = \App\Models\AsetBisaDijual::all();
        $biayaObat = \App\Models\BiayaObat::all();
        $biayaSekolah = \App\Models\BiayaSekolah::all();
        $desa = \App\Models\Desa::all();
        $dinding = \App\Models\Dinding::all();
        $energiMemasak = \App\Models\EnergiMemasak::all();
        $SanitasiBab = \App\Models\SanitasiBab::all();
        $jumlahAnggota = \App\Models\JumlahAnggota::all();
        $kecamatan = \App\Models\Kecamatan::all();
        $lantai = \App\Models\Lantai::all();
        $luasBangunan = \App\Models\LuasBangunan::all();
        $makan = \App\Models\Makan::all();
        $makanDaging = \App\Models\MakanDaging::all();
        $obat = \App\Models\BiayaObat::all();
        $pakaian = \App\Models\Pakaian::all();
        $pekerjaan = \App\Models\Pekerjaan::all();
        $pendidikan = \App\Models\Pendidikan::all();
        $penghasilan = \App\Models\Penghasilan::all();
        $SumberPenerangan = \App\Models\SumberPenerangan::all();
        $statusKawin = \App\Models\StatusPerkawinan::all();
        $sumberAir = \App\Models\SumberAir::all();
        $transportasi = \App\Models\Transportasi::all();
         $jumlahAnggota = \App\Models\JumlahAnggota::all(); 
        return view('keluarga.create', compact([
            'atap',
            'bangunan',
            'biayaObat',
            'biayaSekolah',
            'desa',
            'dinding',
            'energiMemasak',
            'SanitasiBab',
            'jumlahAnggota',
            'kecamatan',
            'lantai',
            'luasBangunan',
            'makan',
            'makanDaging',
            'obat',
            'pakaian',
            'pekerjaan',
            'pendidikan',
            'penghasilan',
            'SumberPenerangan',
            'statusKawin',
            'sumberAir',
            'transportasi',
            'asetBisaDijual',
            'jumlahAnggota', //anggota keluarga bekerja
        ]));
        //return view('keluarga.create',compact('kecamatan','desa','jumlahAnggota'));
    }

    //fungsi simpan data
    public function store(Request $request) {
        try {
            $validated = $request->validate([
                //kk harus diisi dan harus unik
                'kk' => 'required|unique:keluarga',                
                'alamat'=>'required',
                //rt rw tidak required tapi harus numeric
                'rt' => 'nullable|numeric',
                'rw' => 'nullable|numeric',                
                // 'kecamatan_id' => 'required',
                // 'desa_id' => 'required',                
                'bangunan_id' => 'required',
                'luas_bangunan_id' => 'required',
                'atap_id' => 'required',
                'dinding_id' => 'required',
                'lantai_id' => 'required',
                'sumber_air_id' => 'required',
                'sanitasi_bab_id' => 'required',
                'sumber_penerangan_id' => 'required',
                'energi_memasak_id' => 'required',
                'jumlah_anggota_id' => 'required',
                'pendidikan_id' => 'required',
                'pekerjaan_id' => 'required',
                'penghasilan_id' => 'required',
                'pakaian_id' => 'required',
                'makan_daging_id' => 'required',
                'makan_id' => 'required',
                'aset_bisa_dijual_id' => 'required',
                'transportasi_id' => 'required',
                'biaya_sekolah_id' => 'required',
                'obat_id' => 'required',
                'alamat' => 'required|string'
            ],[
                'kk.required' => 'Nomor KK harus diisi',
                'kk.unique' => 'Nomor KK sudah ada',
                // 'kecamatan_id.required' => 'Kecamatan harus diisi',
                'alamat.required' => 'Alamat harus diisi',
                'rt.numeric' => 'RT harus berupa angka',
                'rw.numeric' => 'RW harus berupa angka',
                // 'desa_id.required' => 'Desa harus diisi',
                'bangunan_id.required' => 'Bangunan harus diisi',
                'luas_bangunan_id.required' => 'Luas bangunan harus diisi',
                'atap_id.required' => 'Atap harus diisi',
                'dinding_id.required' => 'Dinding harus diisi',
                'lantai_id.required' => 'Lantai harus diisi',
                'sumber_air_id.required' => 'Sumber air harus diisi',
                'sanitasi_bab_id.required' => 'Sanitasi bab harus diisi',
                'sumber_penerangan_id.required' => 'Sumber penerangan harus diisi',
                'energi_memasak_id.required' => 'Energi memasak harus diisi',
                'jumlah_anggota_id.required' => 'Jumlah anggota harus diisi',
                'pendidikan_id.required' => 'Pendidikan harus diisi',
                'pekerjaan_id.required' => 'Pekerjaan harus diisi',
                'penghasilan_id.required' => 'Penghasilan harus diisi',
                'pakaian_id.required' => 'Pakaian harus diisi',
                'makan_daging_id.required' => 'Makan daging harus diisi',
                'makan_id.required' => 'Makan harus diisi',
                'aset_bisa_dijual_id.required' => 'Aset bisa dijual harus diisi',
                'transportasi_id.required' => 'Transportasi harus diisi',
                'biaya_sekolah_id.required' => 'Biaya sekolah harus diisi',
                'obat_id.required' => 'Obat harus diisi',
                'alamat.required' => 'Alamat harus diisi',
                'alamat.string' => 'Alamat harus berupa teks',
                


            ]);

            //jika user adalah admin maka kecamatan dan desa diambil dari request 
            if (auth()->user()->level == 'admin') {
                $validated['kecamatan_id'] = $request['kecamatan_id'];
                $validated['desa_id'] = $request['desa_id'];
                //jika kecamatan dan desa id tidak diset maka kembali ke halaman sebelumnya
                //dengan pesan errpr 
                if (!$validated['kecamatan_id'] || !$validated['desa_id']) {
                    return redirect()
                        ->back()
                        ->with('error', 'Kecamatan dan Desa harus diisi');
                }
                
            } else {
                $validated['kecamatan_id'] = auth()->user()->kecamatan_id;
                $validated['desa_id'] = auth()->user()->desa_id;
            }

            
            
            $validated['user_id'] = auth()->id() ?? 1;
            $validated['approve'] = 0; // initial value belum disetujui
            //jika lang dan lat diset
            if ($request->has('lat') && $request->has('long')) {
                $validated['lat'] = $request->lat;
                $validated['long'] = $request->long;
            }

            $keluarga = Keluarga::create($validated);

            if (!$keluarga) {
            throw new \Exception('Failed to create Keluarga record');
        }

            
            
            return redirect()
                ->route('keluarga.show', $keluarga)
                ->with('success', 'Data keluarga berhasil ditambahkan');
                
        } catch (ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            //dd($e);
            return redirect()
                ->back()
                ->with('error', 'Gagal menambahkan data keluarga: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Keluarga $keluarga)
    {
        //cek apakah user jika bukan admin hanya bisa melihat data yang berada di desa yang sama
        if (auth()->user()->level != 'admin' && $keluarga->desa_id != auth()->user()->desa_id) {
            abort(403);
        }

        $keluarga->load([
            'kepalaKeluarga',
            'anggota',
            'kecamatan',
            'desa',
            'jumlahAnggota',
            'staBangunan',
            'luasBangunan',
            'atap',
            'lantai',
            'transportasi',
            'dinding',
            'pakaian',
            'makanDaging',
            'makan',
            'obat',
            'biayaSekolah',
            'sumberAir',
            'sanitasiBab',
            'sumberPenerangan',
            'energiMemasak',
            'pendidikan',
            'pekerjaan',
            'penghasilan',
            'asetBisaDijual',
            'pendingChanges',
        ]);

        //dd($keluarga);

        $referenceModels = [
            'jumlah_anggota_id' => \App\Models\JumlahAnggota::class,
            'bangunan_id' => \App\Models\Bangunan::class,
            'luas_bangunan_id' => \App\Models\LuasBangunan::class,
            'atap_id' => \App\Models\Atap::class,
            'lantai_id' => \App\Models\Lantai::class,
            'dinding_id' => \App\Models\Dinding::class,
            'pakaian_id' => \App\Models\Pakaian::class,
            'makan_daging_id' => \App\Models\MakanDaging::class,
            'makan_id' => \App\Models\Makan::class,
            'transportasi_id' => \App\Models\Transportasi::class,
            'obat_id' => \App\Models\BiayaObat::class,
            'biaya_sekolah_id' => \App\Models\BiayaSekolah::class,
            'sumber_air_id' => \App\Models\SumberAir::class,
            'sanitasi_bab_id' => \App\Models\SanitasiBab::class,
            'sumber_penerangan_id' => \App\Models\SumberPenerangan::class,
            'energi_memasak_id' => \App\Models\EnergiMemasak::class,
            'pendidikan_id' => \App\Models\Pendidikan::class,
            'pekerjaan_id' => \App\Models\Pekerjaan::class,
            'penghasilan_id' => \App\Models\Penghasilan::class,
            'aset_bisa_dijual_id' => \App\Models\AsetBisaDijual::class,
        ];

         $friendlyNames = [
        'jumlah_anggota_id' => 'Jumlah Anggota Bekerja',
        'bangunan_id' => 'Bangunan',
        'luas_bangunan_id' => 'Luas Bangunan',
        'atap_id' => 'Atap',
        'lantai_id' => 'Lantai',
        'dinding_id' => 'Dinding',
        'pakaian_id' => 'Pakaian',
        'makan_daging_id' => 'Makan Daging',
        'makan_id' => 'Makan',
        'transportasi_id' => 'Transportasi',
        'obat_id' => 'Biaya Obat',
        'biaya_sekolah_id' => 'Biaya Sekolah',
        'sumber_air_id' => 'Sumber Air',
        'sanitasi_bab_id' => 'Sanitasi BAB',
        'sumber_penerangan_id' => 'Sumber Penerangan',
        'energi_memasak_id' => 'Energi Memasak',
        'pendidikan_id' => 'Pendidikan',
        'pekerjaan_id' => 'Pekerjaan',
        'penghasilan_id' => 'Penghasilan',
        'aset_bisa_dijual_id' => 'Aset Bisa Dijual',
        
    ];

    $friendlyNamesBantuan = [
        'p_pkh' => 'PKH',
        'p_pbnt' => 'PBNT',
        'p_pbi_apbn' => 'PBI APBN',
        'p_pbi_apbd' => 'PBI_APBD',
        'p_blt'=>'BLT',
        'p_disabilitas' => 'DISABILITAS',
        'p_alatbantudisabilitas' => 'ALAT BANTU DISABILTAS',
        'p_lansia' => 'BANTUAN LANSIA',
        'p_anakterlantar' =>' BANTUAN ANAK TERLANTAR',
        'p_gepeng' =>' BANTUANG GEPENG',
        'p_rtlh'=>'BANTUAN RTLH',
        'p_kemiskinan_ekstrim'=>'KEMISKINAN EKSTRIM',
        'p_inflansi'=>'BANTAUN INFLASI',
        'rt' => 'RT',
        'rw' => 'RW',
    ];
 

      $pendingChanges = [];
foreach ($keluarga->pendingChanges as $change) {
    $fieldName = $change->field_name;
    
    // Use friendlyNamesBantuan if available, otherwise use friendlyNames
    $friendlyName = isset($friendlyNamesBantuan[$fieldName]) 
        ? $friendlyNamesBantuan[$fieldName] 
        : ($friendlyNames[$fieldName] ?? $fieldName);
    
    // Get old and new values
    if($change->action == "update") {
        if (array_key_exists($fieldName, $friendlyNamesBantuan)) {
            // For bantuan fields, use raw values
            //jika bantuan field bukan rt rw 
            if($fieldName != 'rt' && $fieldName != 'rw') {
                $oldValue = $change->old_value == 1 ? 'Ya' : 'Tidak';
               $newValue = $change->new_value == 1 ? 'Ya' : 'Tidak';
            } else {
                $oldValue = $change->old_value;
                $newValue = $change->new_value;
            }
            //$oldValue = $change->old_value == 1 ? 'Ya' : 'Tidak';
            //$newValue = $change->new_value == 1 ? 'Ya' : 'Tidak';
        } else {
            // For reference fields, look up model values untuk kolom bukan rt rw 
            $modelClass = $referenceModels[$fieldName];
            $oldModel = $modelClass::find($change->old_value);
            $newModel = $modelClass::find($change->new_value);
            $oldValue = $oldModel ? $oldModel->value : $change->old_value;
            $newValue = $newModel ? $newModel->value : $change->new_value;
        }
    } else {
        $oldValue = $change->old_value;
        $newValue = $change->new_value;
    }
    
    $pendingChanges[] = [
        'action' => $change->action,
        'field' => $friendlyName,
        'old_value' => $oldValue,
        'new_value' => $newValue,
        'status' => $change->status,
        'created_at' => $change->created_at,
        'updated_at' => $change->updated_at,
    ];
}

  

    return view('keluarga.show', compact('keluarga', 'pendingChanges'));
    }

    public function edit(Keluarga $keluarga)
    {
       

        $atap = \App\Models\Atap::all();
        $bangunan = \App\Models\Bangunan::all();
        $asetBisaDijual = \App\Models\AsetBisaDijual::all();
        $biayaObat = \App\Models\BiayaObat::all();
        $biayaSekolah = \App\Models\BiayaSekolah::all();
        $desa = \App\Models\Desa::all();
        $dinding = \App\Models\Dinding::all();
        $energiMemasak = \App\Models\EnergiMemasak::all();
        $SanitasiBab = \App\Models\SanitasiBab::all();
        $jumlahAnggota = \App\Models\JumlahAnggota::all();
        $kecamatan = \App\Models\Kecamatan::all();
        $lantai = \App\Models\Lantai::all();
        $luasBangunan = \App\Models\LuasBangunan::all();
        $makan = \App\Models\Makan::all();
        $makanDaging = \App\Models\MakanDaging::all();
        $obat = \App\Models\BiayaObat::all();
        $pakaian = \App\Models\Pakaian::all();
        $pekerjaan = \App\Models\Pekerjaan::all();
        $pendidikan = \App\Models\Pendidikan::all();
        $penghasilan = \App\Models\Penghasilan::all();
        $SumberPenerangan = \App\Models\SumberPenerangan::all();
        $statusKawin = \App\Models\StatusPerkawinan::all();
        $sumberAir = \App\Models\SumberAir::all();
        $transportasi = \App\Models\Transportasi::all();
        $jumlahAnggota = \App\Models\JumlahAnggota::all(); 
        return view('keluarga.edit', compact([
            'atap',
            'bangunan',
            'biayaObat',
            'biayaSekolah',
            'desa',
            'dinding',
            'energiMemasak',
            'SanitasiBab',
            'jumlahAnggota',
            'kecamatan',
            'lantai',
            'luasBangunan',
            'makan',
            'makanDaging',
            'obat',
            'pakaian',
            'pekerjaan',
            'pendidikan',
            'penghasilan',
            'SumberPenerangan',
            'statusKawin',
            'sumberAir',
            'transportasi',
            'asetBisaDijual',
            'jumlahAnggota', //anggota keluarga bekerja
            'keluarga',
        ]));



       
    }

    public function update(Request $request, Keluarga $keluarga)
    {
        try {
            $validated = $request->validate([
                'kk' => 'required|unique:keluarga,kk,' . $keluarga->id,
                'alamat'=>'required',
                //rt rw tidak required tapi harus numeric
                'rt' => 'nullable|numeric',
                'rw' => 'nullable|numeric',                
                'kecamatan_id' => 'required',
                'desa_id' => 'required',                
                'bangunan_id' => 'required',
                'luas_bangunan_id' => 'required',
                'atap_id' => 'required',
                'dinding_id' => 'required',
                'lantai_id' => 'required',
                'sumber_air_id' => 'required',
                'sanitasi_bab_id' => 'required',
                'sumber_penerangan_id' => 'required',
                'energi_memasak_id' => 'required',
                'jumlah_anggota_id' => 'required',
                'pendidikan_id' => 'required',
                'pekerjaan_id' => 'required',
                'penghasilan_id' => 'required',
                'pakaian_id' => 'required',
                'makan_daging_id' => 'required',
                'makan_id' => 'required',
                'aset_bisa_dijual_id' => 'required',
                'transportasi_id' => 'required',
                'biaya_sekolah_id' => 'required',
                'obat_id' => 'required',
                'alamat' => 'required|string'
            ],[
                'kk.required' => 'Nomor KK harus diisi',
                'kk.unique' => 'Nomor KK sudah ada',
                'kecamatan_id.required' => 'Kecamatan harus diisi',
                'alamat.required' => 'Alamat harus diisi',
                'rt.numeric' => 'RT harus berupa angka',
                'rw.numeric' => 'RW harus berupa angka',
                'desa_id.required' => 'Desa harus diisi',
                'bangunan_id.required' => 'Bangunan harus diisi',
                'luas_bangunan_id.required' => 'Luas bangunan harus diisi',
                'atap_id.required' => 'Atap harus diisi',
                'dinding_id.required' => 'Dinding harus diisi',
                'lantai_id.required' => 'Lantai harus diisi',
                'sumber_air_id.required' => 'Sumber air harus diisi',
                'sanitasi_bab_id.required' => 'Sanitasi bab harus diisi',
                'sumber_penerangan_id.required' => 'Sumber penerangan harus diisi',
                'energi_memasak_id.required' => 'Energi memasak harus diisi',
                'jumlah_anggota_id.required' => 'Jumlah anggota harus diisi',
                'pendidikan_id.required' => 'Pendidikan harus diisi',
                'pekerjaan_id.required' => 'Pekerjaan harus diisi',
                'penghasilan_id.required' => 'Penghasilan harus diisi',
                'pakaian_id.required' => 'Pakaian harus diisi',
                'makan_daging_id.required' => 'Makan daging harus diisi',
                'makan_id.required' => 'Makan harus diisi',
                'aset_bisa_dijual_id.required' => 'Aset bisa dijual harus diisi',
                'transportasi_id.required' => 'Transportasi harus diisi',
                'biaya_sekolah_id.required' => 'Biaya sekolah harus diisi',
                'obat_id.required' => 'Obat harus diisi',
                'alamat.required' => 'Alamat harus diisi',
                'alamat.string' => 'Alamat harus berupa teks',
                


            ]);

            $keluarga->update($validated);
            
            return redirect()
                ->route('keluarga.show', $keluarga)
                ->with('success', 'Data keluarga berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()
                ->route('keluarga.show', $keluarga)
                ->with('error', 'Gagal memperbarui data keluarga: ' . $e->getMessage());
        }
    }

    //fungsi edit data bantuan keluaraga
    public function editBantuan(Keluarga $keluarga) {

        return view('keluarga.edit-bantuan', compact('keluarga'));
    }
    //fungsi update data bantuan keluarga
    public function updateBantuan(Request $request, Keluarga $keluarga) {
        try {
           

            $keluarga->update($request->all());
            
            return redirect()
                ->route('keluarga.show', $keluarga)
                ->with('success', 'Data bantuan keluarga berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()
                ->route('keluarga.show', $keluarga)
                ->with('error', 'Gagal memperbarui data bantuan keluarga: ' . $e->getMessage());
        }
    }


    //fungsi hapus data
    public function destroy(Keluarga $keluarga) {
        try {
            $keluarga->delete();
            return redirect()
                ->route('keluarga.index')
                ->with('success', 'Data keluarga berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()
                ->route('keluarga.index')
                ->with('error', 'Gagal menghapus data keluarga: ' . $e->getMessage());
        }
    }

//fungsi upload file keluarga
    public function uploadFile(Request $request, Keluarga $keluarga) {
    try {
        $validated = $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'keterangan' => 'required|string',
            'jenis' => 'required|string'
        ]);
        
        // Generate unique filename
        $filename = uniqid() . '.' . $validated['file']->getClientOriginalExtension();
        
        // Store in public/storage/keluarga/file/{id}
        $path = $validated['file']->storeAs(
            'keluarga/file/'.$keluarga->id, 
            $filename, 
            'public'
        );

        // Create database record
        $keluargaFile = new KeluargaFile();
        $keluargaFile->keluarga_id = $keluarga->id;
        $keluargaFile->path = $path; 
        $keluargaFile->keterangan = $validated['keterangan'];
        $keluargaFile->jenis = $validated['jenis'];
        $keluargaFile->user_id = auth()->id() ?? 1;
        $keluargaFile->save();

        return redirect()
            ->route('keluarga.show', $keluarga)
            ->with('success', 'File keluarga berhasil diunggah');

    } catch(\Exception $e) {
        // Add error handling
        return redirect()
            ->route('keluarga.show', $keluarga)
            ->with('error', 'Gagal mengunggah file keluarga: ' . $e->getMessage());
    }
}
//fungsi hapus file dengan param file id 
public function deleteFile($file_id) {
    $file = \App\Models\KeluargaFile::findOrFail($file_id);
    
    //hapus file di storage
    \Storage::disk('public')->delete($file->path);
    $file->delete();

    return redirect()
        ->route('keluarga.show', $file->keluarga_id)
        ->with('success', 'File keluarga berhasil dihapus');
        

    
}    


    


}
