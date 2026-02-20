
<?php $__env->startSection('content'); ?>
<div class="bg-white border border-gray-200 shadow p-2">
    <div class="p-2 w-full bg-blue-300 font-bold">
        REKAP DATA BANTUAN KELUARGA KECAMATAN <?php echo e(strtoupper($kecamatan->nama_kecamatan)); ?>

    </div>

    <div class="overflow-x-auto">
        <div class="print-section">
            <table class="w-full text-sm text-left text-gray-500 border mt-2">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 border">Desa/Kelurahan</th>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $bantuanLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th class="px-4 py-2 border text-center w-1/<?php echo e(count($bantuanLabels) + 1); ?>"><?php echo e($label); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $desa => $counts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="px-4 py-2 border"><?php echo e($desa); ?></td>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $bantuanLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td class="px-4 py-2 border text-center">
                            <a href="<?php echo e(route('laporan.bantuan.desa', ['desa_id' => $counts['desa_id'], 'jenis_bantuan' => $key])); ?>"
                                class="text-blue-600 hover:text-blue-800">
                                <?php echo e($counts[$key]); ?>

                            </a>
                        </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <tr class="font-bold bg-gray-100">
                        <td class="px-4 py-2 border">Total</td>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $bantuanLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td class="px-4 py-2 border text-center">
                            <?php echo e(collect($results)->sum($key)); ?>

                        </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- kemudian tambahkan tombol kembali ke halaman sebelumnya -->
        <div class="my-4 flex gap-2">
            <a href="<?php echo e(route('laporan.bantuan.keluarga')); ?>"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4">
                Kembali
            </a>
            <button onclick="printTable()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4">
                Print
            </button>
        </div>

    </div>
</div>
</div>
<!-- Print Script -->
<script>
    function printTable() {
        window.print();
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/laporan/bantuan/kecamatan.blade.php ENDPATH**/ ?>