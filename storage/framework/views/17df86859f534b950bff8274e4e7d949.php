

<?php $__env->startSection('content'); ?>
<div class="font-poppins pb-10">
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm animate-enter">
        <div class="flex items-center">
            <p class="text-sm text-red-700 font-medium"><?php echo e(session('error')); ?></p>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm animate-enter">
        <div class="flex items-center">
            <p class="text-sm text-green-700 font-medium"><?php echo e(session('success')); ?></p>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="p-6 border-b border-gray-50 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-gray-100 rounded-lg text-gray-500">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M11.293 3.293a1 1 0 0 1 1.414 0l6 6 2 2a1 1 0 0 1-1.414 1.414L19 12.414V19a2 2 0 0 1-2 2h-3a1 1 0 0 1-1-1v-3h-2v3a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2v-6.586l-.293.293a1 1 0 0 1-1.414-1.414l2-2 6-6Z" clip-rule="evenodd" /></svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Detail Informasi Keluarga</h1>
            </div>
            <a href="<?php echo e(route('keluarga.index')); ?>" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-1 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
        </div>

        <div class="px-6 overflow-x-auto overflow-y-hidden" style="scrollbar-width: none; -ms-overflow-style: none;">
    
    <style>
        .px-6.overflow-x-auto::-webkit-scrollbar {
            display: none;
        }
    </style>

    <ul class="flex flex-nowrap -mb-px text-sm font-bold text-center text-gray-500" id="default-tab" role="tablist">
                <li class="me-2" role="presentation">
                    <button class="inline-block p-4 border-b-2 border-transparent transition-all duration-300" id="profile-tab" data-tabs-target="#detailKeluarga" type="button" role="tab">Informasi Pokok</button>
                </li>
                <li class="me-2" role="presentation">
                    <button class="inline-block p-4 border-b-2 border-transparent transition-all duration-300" id="anggotaKeluarga-tab" data-tabs-target="#anggotaKeluarga" type="button" role="tab">Anggota Keluarga</button>
                </li>
                <li class="me-2" role="presentation">
                    <button class="inline-block p-4 border-b-2 border-transparent transition-all duration-300" id="bantuan-tab" data-tabs-target="#bantuan" type="button" role="tab">Bantuan & Jaminan</button>
                </li>
                <li class="me-2" role="presentation">
                    <button class="inline-block p-4 border-b-2 border-transparent transition-all duration-300" id="dokumen-tab" data-tabs-target="#dokumen" type="button" role="tab">Dokumen & Foto</button>
                </li>
                <li class="me-2" role="presentation">
                    <button class="inline-block p-4 border-b-2 border-transparent transition-all duration-300" id="riwayat-tab" data-tabs-target="#riwayat" type="button" role="tab">Riwayat Log</button>
                </li>
                <li class="me-2" role="presentation">
                    <button class="inline-block p-4 border-b-2 border-transparent transition-all duration-300" id="lokasi-tab" data-tabs-target="#lokasi" type="button" role="tab">Titik Lokasi</button>
                </li>
            </ul>
        </div>
    </div>

    <div id="default-tab-content">
        
        <div class="hidden space-y-6" id="detailKeluarga" role="tabpanel">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Nomor Kartu Keluarga</span>
                        <div class="flex items-center gap-2">
                            <h3 class="text-xl font-bold text-gray-800"><?php echo e($keluarga->kk ?? "Belum diset"); ?></h3>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($keluarga->pendingChanges->where('status','pending')->count() > 0): ?>
                                <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-[10px] font-bold rounded uppercase">Pending</span>
                            <?php else: ?>
                                <span class="px-2 py-0.5 bg-green-100 text-green-700 text-[10px] font-bold rounded uppercase">Verified</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Kepala Keluarga</span>
                        <h3 class="text-xl font-bold text-gray-800">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($keluarga->kepalaKeluarga): ?>
                                <?php echo e($keluarga->kepalaKeluarga->nama); ?> <span class="text-sm font-normal text-gray-400">/ <?php echo e($keluarga->kepalaKeluarga->nik); ?></span>
                            <?php else: ?>
                                <span class="text-red-500 italic">Belum diset</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </h3>
                    </div>
                    <div class="md:col-span-2 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Alamat Domisili</span>
                        <p class="text-gray-700 font-medium"><?php echo e($keluarga->alamat ?? "-"); ?></p>
                        <p class="text-sm text-gray-400 mt-1 uppercase"><?php echo e($keluarga->desa->nama_desa ?? "-"); ?>, <?php echo e($keluarga->kecamatan->nama_kecamatan ?? "-"); ?>, TANAH BUMBU</p>
                    </div>
                </div>
                
                <div class="relative overflow-hidden rounded-3xl p-8 flex flex-col justify-center items-center shadow-lg shadow-blue-500/20 backdrop-blur-xl bg-blue-600/40 border border-blue-400/30">
    
                <div class="absolute inset-0 bg-gradient-to-br from-blue-600/70 to-transparent pointer-events-none"></div>
    
                <span class="text-xs font-bold text-gray-700 opacity-90 uppercase tracking-widest mb-2 z-10">Skor Kesejahteraan</span>
                <div class="text-7xl font-black text-white mb-2 z-10"><?php echo e($keluarga->getSkoreAttribute()); ?></div>
                <div class="text-lg font-bold bg-blue-500/30 px-4 py-1 rounded-full backdrop-blur-md uppercase tracking-tight text-center text-blue-50 z-10 border border-blue-400/30">
                     <?php echo e($keluarga->getClassificationAttribute()); ?>

                </div>
            </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="bg-blue-50 px-6 py-4 border-b border-gray-100">
                    <h3 class="text-sm font-bold text-blue-800 uppercase tracking-wider">Detail Variabel Penilaian</h3>
                </div>
                <table class="w-full text-sm text-left">
                    <tbody>
                        <?php
                            // Struktur Data Berdasarkan Kategori
                            $groups = [
                                'INFORMASI KELUARGA' => [
                                    ['label' => 'Jumlah Anggota Keluarga Bekerja', 'value' => $keluarga->jumlahAnggota->value ?? 'Belum diset'],
                                ],
                                'KONDISI RUMAH' => [
                                    ['label' => 'Status Kepemilikan Rumah', 'value' => $keluarga->staBangunan->value ?? 'Belum diset'],
                                    ['label' => 'Luas Bangunan', 'value' => $keluarga->luasBangunan->value ?? 'Belum diset'],
                                    ['label' => 'Bahan Atap', 'value' => $keluarga->atap->value ?? 'Belum diset'],
                                    ['label' => 'Jenis Lantai Tempat Tinggal', 'value' => $keluarga->lantai->value ?? 'Belum diset'],
                                    ['label' => 'Dinding Rumah', 'value' => $keluarga->dinding->value ?? 'Belum diset'],
                                ],
                                'KONDISI SOSIAL EKONOMI' => [
                                    ['label' => 'Hanya Mampu Membeli 1 Stel Pakaian Baru Dalam Setahun', 'value' => $keluarga->pakaian->value ?? 'Belum diset'],
                                    ['label' => 'Hanya mampu mengkonsumsi daging/ayam/susu', 'value' => $keluarga->makanDaging->value ?? 'Belum diset'],
                                    ['label' => 'Hanya sanggup makan dalam satu hari sebanyak', 'value' => $keluarga->makan->value ?? 'Belum diset'],
                                    ['label' => 'Kemampuan Membayar biaya pengobatan di puskesmas/ poliklinik', 'value' => $keluarga->obat->value ?? 'Belum diset'],
                                    ['label' => 'Mempunyai kemampuan hanya menyekolahkan anaknya sampai jenjang pendidikan', 'value' => $keluarga->biayaSekolah->value ?? 'Belum diset'],
                                    ['label' => 'Sumber Air Minum', 'value' => $keluarga->sumberAir->value ?? 'Belum diset'],
                                    ['label' => 'Fasilitas Buang Air Besar', 'value' => $keluarga->sanitasiBab->value ?? 'Belum diset'],
                                    ['label' => 'Sumber penerangan rumah tangga', 'value' => $keluarga->sumberPenerangan->value ?? 'Belum diset'],
                                    ['label' => 'Bahan bakar untuk memasak sehari-hari', 'value' => $keluarga->energiMemasak->value ?? 'Belum diset'],
                                    ['label' => 'Transportasi', 'value' => $keluarga->transportasi->value ?? 'Belum diset'],
                                    ['label' => 'Pendidikan Kepala Keluarga', 'value' => $keluarga->pendidikan->value ?? 'Belum diset'],
                                    ['label' => 'Pekerjaan Kepala Keluarga', 'value' => $keluarga->pekerjaan->value ?? 'Belum diset'],
                                    ['label' => 'Penghasilan Kepala Keluarga per bulan', 'value' => $keluarga->penghasilan->value ?? 'Belum diset'],
                                    ['label' => 'Kepemilikan aset yang mudah/cepat dijual', 'value' => $keluarga->asetBisaDijual->value ?? 'Belum diset'],
                                ]
                            ];
                        ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $title => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="bg-gray-100 border-t border-b border-gray-200">
                                <td colspan="2" class="px-6 py-3 text-xs font-extrabold text-gray-600 uppercase tracking-widest">
                                    <?php echo e($title); ?>

                                </td>
                            </tr>
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-blue-50/40 transition-colors border-b border-gray-50 last:border-none">
                                <td class="px-6 py-3.5 font-medium text-gray-500 uppercase text-[14px] w-3/5 align-middle leading-relaxed">
                                    <?php echo e($item['label']); ?>

                                </td>
                                <td class="px-6 py-3.5 font-bold text-gray-700 text-right align-middle text-sm">
                                    <?php echo e($item['value']); ?>

                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="flex gap-4">
                <a href="<?php echo e(route('keluarga.edit', $keluarga->id)); ?>" class="flex-1 p-3 bg-yellow-400 hover:bg-yellow-500 text-white font-bold rounded-xl text-center shadow-lg shadow-yellow-200 transition-all">Edit Data</a>
                <form action="<?php echo e(route('keluarga.destroy', $keluarga->id)); ?>" method="POST" class="flex-1">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" onclick="return confirm('Yakin ingin menghapus?')" class="w-full p-3 bg-red-500 hover:bg-red-600 text-white font-bold rounded-xl shadow-lg shadow-red-200 transition-all">Hapus Permanen</button>
                </form>
            </div>
        </div>

        <div class="hidden bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" id="anggotaKeluarga" role="tabpanel">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase text-center">Profil</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase">Nama / NIK</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase text-center">Hubungan</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase text-center">Lahir</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase text-center">JK</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase text-center">Umur</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $keluarga->anggota; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $anggota): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $birthDate = \Carbon\Carbon::parse($anggota->tgl_lahir);
                            $years = (int)$birthDate->diffInYears(\Carbon\Carbon::now());
                        ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-center">
                                <img src="<?php echo e($anggota->foto ? asset('storage/' . $anggota->foto->filename) : asset('foto_default.jpg')); ?>" class="w-12 h-12 rounded-full object-cover mx-auto ring-2 ring-gray-100 shadow-sm">
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-800"><?php echo e($anggota->nama); ?></p>
                                <p class="text-xs text-gray-400"><?php echo e($anggota->nik); ?></p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($anggota->pendingChanges->where('status','pending')->count() > 0): ?>
                                    <span class="text-[10px] bg-yellow-100 text-yellow-700 px-1 rounded font-bold uppercase">Pending</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-center font-medium"><?php echo e($anggota->hubunganKeluarga->value ?? '-'); ?></td>
                            <td class="px-6 py-4 text-center text-xs">
                                <span class="font-semibold"><?php echo e($anggota->tmp_lahir); ?></span><br>
                                <?php echo e(\Carbon\Carbon::parse($anggota->tgl_lahir)->format('d/m/Y')); ?>

                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-1 text-[10px] font-bold rounded-full <?php echo e($anggota->sex == 1 ? 'bg-blue-50 text-blue-600' : 'bg-pink-50 text-pink-600'); ?>">
                                    <?php echo e($anggota->sex == 1 ? 'Laki-Laki' : 'Perempuan'); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 text-center font-bold text-gray-700"><?php echo e($years); ?> <span class="text-[10px] font-normal text-gray-400">Thn</span></td>
                            <td class="px-6 py-4 text-center">
                                <a href="<?php echo e(route('anggota.show', $anggota->id)); ?>" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all">Detail</a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="p-4 bg-gray-50 border-t border-gray-100">
                <a href="<?php echo e(route('anggota.create', ['keluarga' => $keluarga->id])); ?>" class="block w-full p-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-center shadow-lg shadow-blue-100 transition-all">+ Tambah Anggota Baru</a>
            </div>
        </div>

        <div class="hidden bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" id="bantuan" role="tabpanel">
            <table class="w-full text-sm text-left">
                <tbody class="divide-y divide-gray-50">
                    <?php
                        $bantuans = [
                            ['label' => 'Program Keluarga Harapan (PKH)', 'field' => 'p_pkh'],
                            ['label' => 'Bantuan Pangan Non Tunai (BPNT)', 'field' => 'p_pbnt'],
                            ['label' => 'PBI APBN', 'field' => 'p_pbi_apbn'],
                            ['label' => 'PBI APBD', 'field' => 'p_pbi_apbd'],
                            ['label' => 'Bantuan Langsung Tunai (BLT)', 'field' => 'p_blt'],
                            ['label' => 'Status Lansia', 'field' => 'p_lansia'],
                            ['label' => 'Anak Terlantar', 'field' => 'p_anakterlantar'],
                            ['label' => 'Gepeng', 'field' => 'p_gepeng'],
                            ['label' => 'Rumah Tidak Layak Huni (RTLH)', 'field' => 'p_rtlh'],
                            ['label' => 'Kemiskinan Ekstrim', 'field' => 'p_kemiskinan_ekstrim'],
                            ['label' => 'Inflansi', 'field' => 'p_inflansi'],
                            ['label' => 'Disabilitas', 'field' => 'p_disabilitas'],
                            ['label' => 'Alat Bantu Disabilitas', 'field' => 'p_alatbantudisabilitas'],
                        ];
                    ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $bantuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-blue-50/20 transition-colors">
                        <td class="px-6 py-5 font-bold text-gray-700 text-sm"><?php echo e($b['label']); ?></td>
                        <td class="px-6 py-5 text-right text-sm">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($keluarga->{$b['field']} == 1): ?>
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full font-bold text-xs border border-green-200">DITERIMA</span>
                            <?php else: ?>
                                <span class="bg-gray-100 text-gray-400 px-3 py-1 rounded-full font-bold text-xs border border-gray-200 uppercase">Tidak Ada</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
            <div class="p-4">
                <a href="<?php echo e(route('keluarga.edit-bantuan', $keluarga->id)); ?>" class="block w-full p-3 bg-yellow-400 hover:bg-yellow-500 text-white font-bold rounded-xl text-center shadow-lg shadow-yellow-100 transition-all">Edit Status Bantuan</a>
            </div>
        </div>

        <div class="hidden space-y-6" id="dokumen" role="tabpanel">
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <form action="<?php echo e(route('keluarga.uploadFile',$keluarga)); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Pilih Dokumen/Foto</label>
                            <input type="file" name="file" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Jenis File</label>
                            <select name="jenis" class="w-full bg-gray-50 border border-gray-200 text-gray-700 text-sm rounded-xl p-2.5 focus:ring-blue-500 outline-none">
                                <option value="rumah_depan">Foto Rumah Depan</option>
                                <option value="rumah_dalam">Foto Rumah Dalam</option>
                                <option value="kk">Foto KK</option>
                                <option value="ktp">Foto KTP</option>
                                <option value="dokumen_pendukung">Lain-lain</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Keterangan Singkat</label>
                        <textarea name="keterangan" rows="2" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:ring-blue-500 outline-none" placeholder="Contoh: Kondisi atap bocor..."></textarea>
                    </div>
                    <button type="submit" class="w-full p-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 transition-all">Upload Dokumen</button>
                </form>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $keluarga->files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group">
                    <img src="<?php echo e(asset('storage/' . $file->path)); ?>" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="p-4">
                        <h3 class="font-bold text-gray-800 text-sm"><?php echo e(strtoupper(str_replace('_', ' ', $file->jenis))); ?></h3>
                        <p class="text-xs text-gray-400 mt-1 italic"><?php echo e($file->keterangan); ?></p>
                        <div class="flex gap-2 mt-4">
                            <a href="<?php echo e(asset('storage/' . $file->path)); ?>" download class="flex-1 text-[10px] font-bold text-center p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white">DOWNLOAD</a>
                            <a href="<?php echo e(route('keluarga.deleteFile', $file)); ?>" onclick="return confirm('Hapus file?')" class="flex-1 text-[10px] font-bold text-center p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-500 hover:text-white">HAPUS</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-full py-10 text-center text-gray-400 italic">Belum ada file terlampir.</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <div class="hidden bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" id="riwayat" role="tabpanel">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase">Waktu</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase text-center">Aksi</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase">Parameter</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase">Lama</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase">Baru</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $pendingChanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $change): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="text-[11px] text-gray-600">
                            <td class="px-6 py-4 whitespace-nowrap"><?php echo e($change['created_at']); ?></td>
                            <td class="px-6 py-4 text-center font-bold"><?php echo e($change['action']); ?></td>
                            <td class="px-6 py-4 uppercase"><?php echo e($change['field']); ?></td>
                            <td class="px-6 py-4 italic text-gray-400"><?php echo e($change['old_value']); ?></td>
                            <td class="px-6 py-4 font-bold text-gray-800"><?php echo e($change['new_value']); ?></td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-1 rounded font-bold text-[9px] uppercase <?php echo e($change['status'] == 'approved' ? 'bg-green-50 text-green-600' : 'bg-yellow-50 text-yellow-600'); ?>">
                                    <?php echo e($change['status']); ?>

                                </span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="hidden" id="lokasi" role="tabpanel">
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm min-h-[400px]">
                <div class="flex items-center gap-2 mb-6">
                    <div class="w-1.5 h-6 bg-blue-600 rounded-full"></div>
                    <h4 class="text-lg font-bold text-gray-800 uppercase tracking-tight">Geolokasi Terdaftar</h4>
                </div>
                <div class="bg-gray-50 rounded-2xl border border-dashed border-gray-300 h-96 flex items-center justify-center">
                    <div class="text-center">
                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <p class="text-gray-400 font-medium italic">Data peta belum divisualisasikan.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const tabButtons = document.querySelectorAll('[role="tab"]');
        const tabContents = document.querySelectorAll('[role="tabpanel"]');

        // 1. FUNGSI GANTI TAB (Dipakai manual klik & otomatis)
        function switchTab(targetId) {
            // Sembunyikan semua konten
            tabContents.forEach(content => content.classList.add('hidden'));
            
            // Reset warna tombol
            tabButtons.forEach(btn => {
                btn.classList.remove('text-blue-600', 'border-blue-600');
                btn.classList.add('text-gray-500', 'border-transparent');
                btn.setAttribute('aria-selected', 'false');
            });

            // Munculkan konten target
            const targetContent = document.querySelector(targetId);
            if (targetContent) targetContent.classList.remove('hidden');

            // Aktifkan tombol yang sesuai (cari berdasarkan data-tabs-target)
            const activeBtn = document.querySelector(`[data-tabs-target="${targetId}"]`);
            if (activeBtn) {
                activeBtn.classList.remove('text-gray-500', 'border-transparent');
                activeBtn.classList.add('text-blue-600', 'border-blue-600');
                activeBtn.setAttribute('aria-selected', 'true');
            }
        }

        // 2. EVENT LISTENER KLIK MANUAL
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const targetId = button.getAttribute('data-tabs-target');
                switchTab(targetId);
            });
        });

        // 3. LOGIKA OTOMATIS DARI URL (Bagian ini yang diperbaiki)
        const urlParams = new URLSearchParams(window.location.search);
        const activeTabParam = urlParams.get('tab');

        // Mapping parameter URL ke ID Tab
        // format: 'parameter_di_url' : '#id_div_konten'
        const tabMap = {
            'anggota': '#anggotaKeluarga',
            'bantuan': '#bantuan',
            'dokumen': '#dokumen',
            'riwayat': '#riwayat',
            'lokasi':  '#lokasi'
        };

        if (activeTabParam && tabMap[activeTabParam]) {
            // Jika ada parameter ?tab=bantuan, buka tab bantuan
            switchTab(tabMap[activeTabParam]);
        } else {
            // Default: Buka tab pertama (Informasi Pokok)
            if (tabButtons.length > 0) {
                const firstTabId = tabButtons[0].getAttribute('data-tabs-target');
                switchTab(firstTabId);
            }
        }
    });
</script>   
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/keluarga/show.blade.php ENDPATH**/ ?>