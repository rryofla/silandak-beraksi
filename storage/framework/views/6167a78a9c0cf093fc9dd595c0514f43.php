
<?php $__env->startSection('content'); ?>
<div class=" w-full bg-white border border-gray-200  shadow  p-2 border">
    <div class="bg-white border border-gray-200 shadow p-2">
        <div class="p-2 w-full bg-blue-300 font-bold">
            REKAP KELUARGA BERDASARKAN KATAGORI DI KECAMATAN <?php echo e($kecamatan->nama_kecamatan); ?>

        </div>
    </div>
    <div class="my-2 border p-2 border bg-gray-50">
        <span>
            Data rekapitulasi keluarga berdasarkan katagori
            di Kecamatan <?php echo e($kecamatan->nama_kecamatan); ?> Kabupaten Tanah Bumbu.klik pada angka di kolom katagori untuk
            melihat rician data keluarga
        </span>
    </div>



    <div class="print-section">
        <div class="invisible print:visible text-center text-lg font-bold mt-4">
            REKAP KELUARGA BERDASARKAN KATAGORI DI KECAMATAN <?php echo e($kecamatan->nama_kecamatan); ?>

        </div>
        <table class="w-full text-sm text-left  text-gray-500  border mt-2">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 ">
                <tr>
                    <th scope="col" class="px-6 py-3 text-center">Desa</th>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $classifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th scope="col" class="px-6 py-3 text-center"><?php echo e(ucfirst(str_replace('_', ' ', $classification))); ?>

                    </th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <th scope="col" class="px-6 py-3 text-center">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="px-6 py-4 border"><?php echo e($row['desa']); ?></td>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $classifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td class="px-6 py-4 border text-center">
                        <!--link ke detail keluarga-->
                        <a
                            href="<?php echo e(route('laporan.DetailKeluargaByKatagoriDesa', ['desa_id'=>$row['desa_id'],'classification'=>$classification])); ?>">
                            <?php echo e($row[$classification]); ?>

                        </a>

                    </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <td class="px-6 py-4 border text-center"><?php echo e($row['total']); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <!-- Totals row -->
                <tr>
                    <td class="px-6 py-4 border text-center"><strong>Totals</strong></td>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $classifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td class="px-6 py-4 border text-center"><strong><?php echo e($totals[$classification]); ?></strong></td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <td class="px-6 py-4 border text-center"><strong><?php echo e(array_sum($totals)); ?></strong></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="my-4 flex gap-2">
        <a href="<?php echo e(route('laporan.RekapKeluargaByKatagoriKabupaten')); ?>"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4">Kembali</a>
        <button onclick="printTable()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4">
            Print
        </button </div>


    </div>
    <!-- Print Script -->
    <script>
        function printTable() {
        window.print();
    }
    </script>
    <?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/laporan/rekap/keluarga-kecamatan.blade.php ENDPATH**/ ?>