

<?php $__env->startSection('content'); ?>
<div class="space-y-6 font-poppins">
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Arsip Kematian</h1>
            <p class="text-sm text-gray-500">Rekapitulasi data warga yang meninggal dunia.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            <form action="<?php echo e(route('kematian.index')); ?>" method="GET" class="flex items-center gap-2 w-full md:w-auto">
                <select name="bulan" class="border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Semua Bulan --</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bln): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($bln); ?>" <?php echo e($filterBulan == $bln ? 'selected' : ''); ?>><?php echo e($bln); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
                
                <input type="number" name="tahun" value="<?php echo e($filterTahun ?? date('Y')); ?>" placeholder="Tahun" class="w-24 border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                
                <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-gray-900 transition shadow">
                    Filter
                </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($filterBulan || $filterTahun): ?>
                    <a href="<?php echo e(route('kematian.index')); ?>" class="text-xs text-red-500 hover:underline">Reset</a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </form>

            <a href="<?php echo e(route('kematian.print', ['bulan' => $filterBulan, 'tahun' => $filterTahun])); ?>" target="_blank" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-green-700 transition shadow flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Dokumen
            </a>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200" role="alert">
            <span class="font-medium">Berhasil!</span> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200" role="alert">
            <span class="font-medium">Gagal!</span> <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
        <table class="w-full text-xs text-left text-gray-600 whitespace-nowrap">
            <thead class="bg-blue-50 text-blue-900 uppercase font-bold border-b border-blue-100">
                <tr>
                    <th class="px-4 py-3 text-center w-10">No</th>
                    <th class="px-4 py-3">Desa / Kelurahan</th>
                    <th class="px-4 py-3 text-center" title="Nomor per Desa">No.</th>
                    <th class="px-4 py-3">Nama Warga</th>
                    <th class="px-4 py-3 text-center">RT</th>
                    <th class="px-4 py-3 text-center">L/P</th>
                    <th class="px-4 py-3">NIK</th>
                    <th class="px-4 py-3">No. KK</th>
                    <th class="px-4 py-3">Hari/Tgl Meninggal</th>
                    <th class="px-4 py-3">Tempat Pemakaman</th>
                    <th class="px-4 py-3">Pelapor</th>
                    <th class="px-4 py-3">Keterangan</th>
                    <th class="px-4 py-3 text-center no-print">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php
                    $noGlobal = 1;
                    $currentDesa = '';
                    $namaHari = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
                ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $laporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        // Logic Deteksi Ganti Desa
                        $isFirstRowOfDesa = false;
                        if($currentDesa != $d->desa_id) {
                            $isFirstRowOfDesa = true;
                            $currentDesa = $d->desa_id;
                            $noDesa = 1; // Reset No Desa tiap ganti desa
                        }

                        // Cek apakah data ini NIHIL
                        $isNihil = ($d->nama_warga == 'NIHIL (TIDAK ADA KEMATIAN)' || $d->nama_warga == 'NIHIL');

                        // Format Hari dan Tanggal
                        $hariTgl = '-';
                        if($d->tgl_meninggal) {
                            $hariInggris = date('l', strtotime($d->tgl_meninggal));
                            $hariIndo = $namaHari[$hariInggris];
                            $hariTgl = $hariIndo . ', ' . date('d-m-Y', strtotime($d->tgl_meninggal));
                        }
                    ?>
                    <tr class="hover:bg-gray-50 transition-colors <?php echo e($isFirstRowOfDesa ? 'border-t-2 border-gray-200' : ''); ?>">
                        
                        <td class="px-4 py-3 text-center font-semibold text-gray-900">
                            <?php echo e($isFirstRowOfDesa ? $noGlobal++ : ''); ?>

                        </td>
                        
                        <td class="px-4 py-3 font-bold text-gray-800">
                            <?php echo e($isFirstRowOfDesa ? ($d->desa->nama_desa ?? '-') : ''); ?>

                        </td>
                        
                        <td class="px-4 py-3 text-center font-mono bg-gray-50 text-gray-500">
                            <?php echo e($isNihil ? '-' : $noDesa++); ?>

                        </td>

                        <td class="px-4 py-3 font-bold <?php echo e($isNihil ? 'text-red-500 text-center' : 'text-gray-900'); ?>">
                            <?php echo e($isNihil ? '-' : ($d->nama_warga ?? '-')); ?>

                        </td>
                        <td class="px-4 py-3 text-center"><?php echo e($d->no_rt ?? '-'); ?></td>
                        <td class="px-4 py-3 text-center"><?php echo e($d->jenis_kelamin == 'Laki-laki' ? 'L' : ($d->jenis_kelamin == 'Perempuan' ? 'P' : '-')); ?></td>
                        <td class="px-4 py-3 font-mono text-gray-500"><?php echo e($d->nik ?? '-'); ?></td>
                        <td class="px-4 py-3 font-mono text-gray-500"><?php echo e($d->nok ?? '-'); ?></td>
                        <td class="px-4 py-3"><?php echo e($hariTgl); ?></td>
                        <td class="px-4 py-3"><?php echo e($d->tempat_pemakaman ?? '-'); ?></td>
                        <td class="px-4 py-3"><?php echo e($d->nama_pelapor ?? '-'); ?></td>
                        <td class="px-4 py-3 text-gray-500"><?php echo e($d->keterangan ?? '-'); ?></td>

                        <td class="px-4 py-3 text-center no-print">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->level == 'desa' && $d->status == 'pending'): ?>
                                <div class="flex items-center justify-center gap-2">
                                    <a href="<?php echo e(route('kematian.edit', $d->id)); ?>" class="p-1.5 bg-yellow-100 text-yellow-600 rounded-lg hover:bg-yellow-200 transition shadow-sm" title="Edit Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    
                                    <form action="<?php echo e(route('kematian.destroy', $d->id)); ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini?');">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="p-1.5 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition shadow-sm" title="Hapus Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            <?php elseif($d->status == 'verified'): ?>
                                <span class="text-[10px] font-bold text-green-600 bg-green-100 px-2 py-1 rounded-full border border-green-200">Disetujui</span>
                            <?php else: ?>
                                <span class="text-[10px] font-bold text-yellow-600 bg-yellow-100 px-2 py-1 rounded-full border border-yellow-200">Menunggu</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="13" class="px-4 py-12 text-center text-gray-500 bg-gray-50 font-medium">
                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Tidak ada data arsip untuk periode bulan/tahun ini.
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\silapor-mati\resources\views/laporan_kematian/index.blade.php ENDPATH**/ ?>