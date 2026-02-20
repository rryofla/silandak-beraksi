

<?php $__env->startSection('content'); ?>
<?php
    $isNihil = ($laporan->nama_warga == 'NIHIL (TIDAK ADA KEMATIAN)' || $laporan->nama_warga == 'NIHIL');
?>
<div class="max-w-4xl mx-auto font-poppins mt-8">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">Edit Laporan (Sebelum Diverifikasi)</h2>
        
        <form action="<?php echo e(route('kematian.update', $laporan->id)); ?>" method="POST">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isNihil): ?>
                <div class="bg-yellow-50 text-yellow-800 p-4 rounded-xl mb-6">
                    <strong>Peringatan:</strong> Ini adalah Laporan NIHIL. Anda hanya bisa mengubah Keterangan. Jika ada warga yang meninggal, hapus laporan ini dan buat input baru.
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Keterangan</label>
                    <input type="text" name="keterangan" value="<?php echo e($laporan->keterangan); ?>" class="w-full border-gray-300 rounded-lg">
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Nama Lengkap</label>
                        <input type="text" name="nama_warga" value="<?php echo e($laporan->nama_warga); ?>" required class="w-full border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">NIK</label>
                        <input type="number" name="nik" value="<?php echo e($laporan->nik); ?>" required class="w-full border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">No. KK (NOK)</label>
                        <input type="number" name="nok" value="<?php echo e($laporan->nok); ?>" required class="w-full border-gray-300 rounded-lg">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold mb-1">No. RT</label>
                            <input type="text" name="no_rt" value="<?php echo e($laporan->no_rt); ?>" required class="w-full border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold mb-1">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="w-full border-gray-300 rounded-lg">
                                <option value="Laki-laki" <?php echo e($laporan->jenis_kelamin == 'Laki-laki' ? 'selected' : ''); ?>>Laki-laki</option>
                                <option value="Perempuan" <?php echo e($laporan->jenis_kelamin == 'Perempuan' ? 'selected' : ''); ?>>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Tgl Meninggal</label>
                        <input type="date" name="tgl_meninggal" value="<?php echo e($laporan->tgl_meninggal); ?>" required class="w-full border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Tempat Pemakaman</label>
                        <input type="text" name="tempat_pemakaman" value="<?php echo e($laporan->tempat_pemakaman); ?>" required class="w-full border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Nama Pelapor</label>
                        <input type="text" name="nama_pelapor" value="<?php echo e($laporan->nama_pelapor); ?>" required class="w-full border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Keterangan</label>
                        <input type="text" name="keterangan" value="<?php echo e($laporan->keterangan); ?>" class="w-full border-gray-300 rounded-lg">
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="mt-8 flex justify-end gap-3 border-t pt-6">
                <a href="<?php echo e(route('kematian.index')); ?>" class="px-6 py-3 rounded-xl border border-gray-300 text-gray-700 font-bold hover:bg-gray-50 transition">Batal</a>
                <button type="submit" class="bg-blue-600 text-white font-bold py-3 px-8 rounded-xl hover:bg-blue-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\silapor-mati\resources\views/laporan_kematian/edit.blade.php ENDPATH**/ ?>