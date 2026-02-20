
<?php $__env->startSection('content'); ?>
<div class="bg-white border border-gray-200 shadow p-2">
    <div class="p-2 w-full bg-blue-300 font-bold">
        DATA ANGGOTA KELUARGA KECAMATAN <?php echo e($kecamatan->nama_kecamatan); ?>

    </div>
    <div class="print-section">
        <table class="w-full text-sm text-left  text-gray-500  border mt-2">
            <thead class="text-xs text-gray-700 font-bold uppercase bg-gray-50 ">
                <tr class="text-center">
                    <th class="p-4 border border-gray-200">Desa</th>
                    <th class="p-4 border border-gray-200">Laki-laki</th>
                    <th class="p-4 border border-gray-200">Perempuan</th>
                    <th class="p-4 border border-gray-200">Total</th>

                </tr>
            </thead>
            <?php
            $total_laki = 0;
            $total_perempuan = 0;
            $total_anggota = 0;
            ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
            $total_laki += $d->jumlah_laki;
            $total_perempuan += $d->jumlah_perempuan;
            $total_anggota += $d->total_anggota;
            ?>
            <tr>
                <td class="p-4 border border-gray-200">
                    <a href="<?php echo e(route('laporan.anggota.desa',$d->id)); ?>" class="text-blue-500 hover:underline">
                        <?php echo e($d->nama_desa); ?>

                    </a>
                </td>
                <td class="p-4 border border-gray-200 text-center"><?php echo e($d->jumlah_laki); ?></td>
                <td class="p-4 border border-gray-200 text-center"><?php echo e($d->jumlah_perempuan); ?></td>
                <td class="p-4 border border-gray-200 text-center"><?php echo e($d->total_anggota); ?></td>


            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <tr class="font-bold bg-gray-100">
                <td class="p-4 border border-gray-200">Total</td>
                <td class="p-4 border border-gray-200 text-center"><?php echo e($total_laki); ?></td>
                <td class="p-4 border border-gray-200 text-center"><?php echo e($total_perempuan); ?></td>
                <td class="p-4 border border-gray-200 text-center"><?php echo e($total_anggota); ?></td>
            </tr>
        </table>
    </div>
    <!-- link kembali -->
    <div class="mt-2 py-2 flex gap-2">
        <a href="<?php echo e(route('laporan.anggota.kabupaten')); ?>"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4">Kembali</a>
        <button onclick="printTable()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4">
            Print
        </button>
    </div>
</div>
<!-- Print Script -->
<script>
    function printTable() {
        window.print();
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/laporan/anggota/rekap-kecamatan.blade.php ENDPATH**/ ?>