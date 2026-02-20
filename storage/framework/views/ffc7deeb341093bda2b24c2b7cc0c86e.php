

<?php $__env->startSection('content'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="space-y-6 font-poppins">
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                
                Verifikasi Data Masuk
            </h1>
            <p class="text-sm text-gray-500 mt-1">Periksa dan setujui laporan kematian dari desa.</p>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($laporan) > 0): ?>
            <form action="<?php echo e(route('kematian.verify_all')); ?>" method="POST" id="formVerifyAll">
                <?php echo csrf_field(); ?>
                <button type="button" onclick="confirmVerifyAll()" class="bg-green-600 text-white px-6 py-3 rounded-xl text-sm font-bold hover:bg-green-700 transition shadow-lg shadow-green-200 flex items-center gap-2 transform hover:-translate-y-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Verifikasi Semua Laporan (<?php echo e(count($laporan)); ?>)
                </button>
            </form>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-sm text-left text-gray-600 whitespace-nowrap">
            <thead class="bg-blue-50 text-blue-900 uppercase font-bold border-b border-blue-100 text-xs">
                <tr>
                    <th class="px-4 py-4 text-center w-10">No</th>
                    <th class="px-4 py-4">Asal Desa</th>
                    <th class="px-4 py-4">Nama Warga</th>
                    <th class="px-4 py-4">NIK</th>
                    <th class="px-4 py-4">Tgl Meninggal</th>
                    <th class="px-4 py-4">Bulan Laporan</th>
                    <th class="px-4 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $laporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-center font-semibold"><?php echo e($index + 1); ?></td>
                        <td class="px-4 py-3 font-bold text-blue-600"><?php echo e($d->desa->nama_desa ?? '-'); ?></td>
                        <td class="px-4 py-3 font-bold <?php echo e($d->nama_warga == 'NIHIL (TIDAK ADA KEMATIAN)' ? 'text-red-500 text-center' : 'text-gray-900'); ?>">
                             <?php echo e($d->nama_warga == 'NIHIL (TIDAK ADA KEMATIAN)' ? '-' : ($d->nama_warga ?? '-')); ?>

                        </td>
                        <td class="px-4 py-3 font-mono text-gray-500"><?php echo e($d->nik ?? '-'); ?></td>
                        <td class="px-4 py-3">
                            <?php echo e($d->tgl_meninggal ? date('d-m-Y', strtotime($d->tgl_meninggal)) : '-'); ?>

                        </td>
                        <td class="px-4 py-3"><span class="bg-gray-100 text-gray-700 px-2 py-1 rounded font-semibold text-xs"><?php echo e($d->bulan_lapor); ?> <?php echo e($d->tahun_lapor); ?></span></td>
                        
                        <td class="px-4 py-3 text-center">
                            <form action="<?php echo e(route('kematian.verify', $d->id)); ?>" method="POST" class="form-verify-satuan">
                                <?php echo csrf_field(); ?>
                                <button type="button" onclick="confirmVerifySatu(this, '<?php echo e($d->nama_warga == "NIHIL (TIDAK ADA KEMATIAN)" ? "Laporan NIHIL" : $d->nama_warga); ?>')" class="bg-blue-50 text-blue-600 border border-blue-200 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-blue-600 hover:text-white transition shadow-sm flex items-center justify-center gap-1 mx-auto">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Setujui
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="px-4 py-16 text-center text-gray-500 bg-gray-50">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800">Luar Biasa!</h3>
                                <p class="text-sm mt-1">Semua data laporan sudah terverifikasi. Tidak ada antrean saat ini.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // 1. Alert Sukses
    <?php if(session('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?php echo e(session("success")); ?>',
            showConfirmButton: false,
            timer: 2500,
            customClass: { popup: 'rounded-2xl font-poppins' }
        });
    <?php endif; ?>

    // 2. Alert Konfirmasi Verifikasi SEMUA
    function confirmVerifyAll() {
        Swal.fire({
            title: 'Verifikasi Semua Data?',
            text: "Anda akan menyetujui <?php echo e(count($laporan)); ?> laporan sekaligus.",
            icon: 'question', // Ikon diubah jadi question biar lebih halus
            showCancelButton: true,
            confirmButtonColor: '#16a34a', // Hijau
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Setujui Semua!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl font-poppins',
                confirmButton: 'rounded-xl font-bold px-6',
                cancelButton: 'rounded-xl font-bold px-6'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses...', text: 'Mohon tunggu sebentar', allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading() }
                });
                document.getElementById('formVerifyAll').submit();
            }
        })
    }

    // 3. Alert Konfirmasi Verifikasi SATUAN
    function confirmVerifySatu(btnElement, namaWarga) {
        Swal.fire({
            title: 'Setujui Laporan?',
            html: `Verifikasi data atas nama: <br><b class="text-lg text-blue-600">${namaWarga}</b>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563eb', // Biru
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Setujui!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl font-poppins',
                confirmButton: 'rounded-xl font-bold px-6',
                cancelButton: 'rounded-xl font-bold px-6'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                btnElement.closest('.form-verify-satuan').submit();
            }
        })
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\silapor-mati\resources\views/laporan_kematian/verifikasi.blade.php ENDPATH**/ ?>