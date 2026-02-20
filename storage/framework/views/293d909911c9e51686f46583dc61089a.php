
<?php $__env->startSection('content'); ?>
<div class="w-full bg-white border border-gray-200 shadow p-2 border">
    <div class="bg-white border border-gray-200 shadow p-2">
        <div class="p-2 w-full bg-blue-300 font-bold uppercase">
            REKAP DATA KELUARGA BERDASARKAN VARIABEL <?php echo e($model_title); ?> KECAMATAN <?php echo e($kecamatanName); ?>

        </div>
    </div>

    <div class="print-section">
        <div class="invisible print:visible text-center text-lg font-bold mt-4">
            REKAP DATA KELUARGA BERDASARKAN VARIABEL <?php echo e($model_title); ?> KECAMATAN <?php echo e($kecamatanName); ?>

        </div>
        <table class="w-full text-sm text-left text-gray-500 border mt-2">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-center uppercase">Desa</th>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $referenceValues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th scope="col" class="px-6 py-3 text-center uppercase"><?php echo e($value); ?></th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $desaNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $nama): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $data = $rekapData[$nama] ?? [] ?>
                <tr>
                    <td class="px-2 py-4 border">
                        <?php echo e($nama); ?>

                    </td>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $referenceValues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td class="px-2 py-4 border text-center" style="width:20%">
                        <a href="<?php echo e(route('laporan.param.desa', [
                                'desa_id' => $id, 
                                'param' => $modelName, 
                                'value' => $loop->iteration,
                            ])); ?>" class="text-blue-600 hover:text-blue-800">
                            <?php echo e($data[$value] ?? 0); ?>

                        </a>
                    </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </tbody>
            <tr>
                <td class="px-2 py-4 border"><strong>Total</strong></td>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $overallTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <td class="px-2 py-4 border text-center"><strong><?php echo e($value ?? 0); ?></strong></td>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tr>
            </tbody>
        </table>
    </div>



    <!-- Kembali -->
    <div class="flex mt-2 gap-2">
        <a href="<?php echo e(route('laporan.param.kabupaten',['modelName'=>$modelName])); ?>"
            class="bg-blue-500 hover:bg-blue-700 text-white text-center py-2 px-4">Kembali</a>
        <button onclick="printTable()" class="bg-green-500 hover:bg-green-700 text-white py-2 px-4">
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/laporan/params/rekap-kecamatan.blade.php ENDPATH**/ ?>