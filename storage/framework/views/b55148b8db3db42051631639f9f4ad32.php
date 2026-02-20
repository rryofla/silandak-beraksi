

<?php $__env->startSection('content'); ?>
<div class="space-y-6 font-poppins">

    <div class="flex flex-col md:flex-row justify-between items-end gap-4 print:hidden">
        <div class="flex items-center gap-3">
            <div class="p-3 bg-white rounded-xl shadow-sm border border-gray-100 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Rekapitulasi Anggota Keluarga</h1>
                <p class="text-sm text-gray-500">Data sebaran anggota keluarga per kecamatan.</p>
            </div>
        </div>

        <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium text-sm transition-colors shadow-md shadow-blue-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Laporan
        </button>
    </div>

    <div id="screen-view" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden print:hidden">
        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold text-left">Kecamatan</th>
                        <th scope="col" class="px-6 py-4 font-bold text-center">Laki-laki</th>
                        <th scope="col" class="px-6 py-4 font-bold text-center">Perempuan</th>
                        <th scope="col" class="px-6 py-4 font-bold text-center bg-gray-100/50 text-blue-800">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php
                        // Reset variable untuk loop screen view
                        $s_total_laki = 0;
                        $s_total_perempuan = 0;
                        $s_total_anggota = 0;
                    ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $s_total_laki += $d->jumlah_laki;
                        $s_total_perempuan += $d->jumlah_perempuan;
                        $s_total_anggota += $d->total_anggota;
                    ?>
                    <tr class="bg-white hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900 border-r border-gray-50">
                            <a href="<?php echo e(route('laporan.anggota.kecamatan',$d->id)); ?>" class="flex items-center gap-2 group text-blue-600 hover:text-blue-800 transition-colors">
                                <span class="group-hover:underline font-bold uppercase"><?php echo e($d->nama_kecamatan); ?></span>
                            </a>
                        </td>
                        <td class="px-6 py-4 text-center text-gray-700"><?php echo e($d->jumlah_laki); ?></td>
                        <td class="px-6 py-4 text-center text-gray-700"><?php echo e($d->jumlah_perempuan); ?></td>
                        <td class="px-6 py-4 text-center font-bold text-blue-600 bg-gray-50/50"><?php echo e($d->total_anggota); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
                <tfoot class="bg-gray-100 border-t border-gray-200">
                    <tr>
                        <td class="px-6 py-4 font-bold text-gray-800 uppercase text-right border-r border-gray-200">Total</td>
                        <td class="px-6 py-4 text-center font-bold text-gray-800"><?php echo e($s_total_laki); ?></td>
                        <td class="px-6 py-4 text-center font-bold text-gray-800"><?php echo e($s_total_perempuan); ?></td>
                        <td class="px-6 py-4 text-center font-bold text-white bg-blue-600"><?php echo e($s_total_anggota); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div id="print-view" class="hidden print:block font-sans">
        
        <div class="font-bold p-2 mb-4 text-center uppercase  text-black">
            DATA ANGGOTA KELUARGA KABUPATEN
        </div>

        <table class="w-full text-sm text-left text-black border-collapse border border-black">
            <thead class="text-xs text-black font-bold uppercase bg-gray-50">
                <tr>
                    <th class="p-2 border border-black text-center">Kecamatan</th>
                    <th class="p-2 border border-black text-center">Laki-laki</th>
                    <th class="p-2 border border-black text-center">Perempuan</th>
                    <th class="p-2 border border-black text-center">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    // Reset variable lagi untuk loop print view
                    $p_total_laki = 0;
                    $p_total_perempuan = 0;
                    $p_total_anggota = 0;
                ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $p_total_laki += $d->jumlah_laki;
                    $p_total_perempuan += $d->jumlah_perempuan;
                    $p_total_anggota += $d->total_anggota;
                ?>
                <tr>
                    <td class="p-2 border border-black font-bold uppercase">
                        <?php echo e($d->nama_kecamatan); ?>

                    </td>
                    <td class="p-2 border border-black text-center"><?php echo e($d->jumlah_laki); ?></td>
                    <td class="p-2 border border-black text-center"><?php echo e($d->jumlah_perempuan); ?></td>
                    <td class="p-2 border border-black text-center font-bold"><?php echo e($d->total_anggota); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <tr class="font-bold bg-gray-100">
                    <td class="p-2 border border-black text-center">Total</td>
                    <td class="p-2 border border-black text-center"><?php echo e($p_total_laki); ?></td>
                    <td class="p-2 border border-black text-center"><?php echo e($p_total_perempuan); ?></td>
                    <td class="p-2 border border-black text-center"><?php echo e($p_total_anggota); ?></td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<style>
    @media print {
        /* Layout Reset */
        @page { size: landscape; margin: 1cm; }
        
        /* Sembunyikan elemen body utama */
        body * { visibility: hidden; }
        
        /* Tampilkan wrapper print dan isinya */
        #print-view, #print-view * {
            visibility: visible;
        }
        
        /* Posisikan wrapper print di pojok kiri atas */
        #print-view {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        /* Pastikan elemen Screen View benar-benar hilang */
        .print\:hidden { display: none !important; }

        /* Styling Tambahan Print */
        .bg-blue-300 { background-color: #93c5fd !important; -webkit-print-color-adjust: exact; }
        .bg-gray-50 { background-color: #f9fafb !important; -webkit-print-color-adjust: exact; }
        .bg-gray-100 { background-color: #f3f4f6 !important; -webkit-print-color-adjust: exact; }
        table, th, td { border: 1px solid black !important; }
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/laporan/anggota/rekap-kabupaten.blade.php ENDPATH**/ ?>