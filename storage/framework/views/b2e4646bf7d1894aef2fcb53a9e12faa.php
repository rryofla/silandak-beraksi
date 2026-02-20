

<?php $__env->startSection('content'); ?>
<div class="space-y-6 font-poppins">

    <div class="flex items-center gap-3">
        <div class="p-3 bg-white rounded-xl shadow-sm border border-gray-100 text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
            </svg>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Daftar Variabel Laporan</h1>
            <p class="text-sm text-gray-500">Pilih parameter di bawah untuk melihat rekapitulasi spesifik.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

            <a href="<?php echo e(route('laporan.param.kabupaten','jumlahanggota')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Jumlah Anggota Keluarga Bekerja</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','stabangunan')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Status Kepemilikan Rumah</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','luasbangunan')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Luas Bangunan</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','atap')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Bahan Atap</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','lantai')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Jenis Lantai</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','dinding')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Dinding Rumah</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','pakaian')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Kemampuan Beli Pakaian</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','makandaging')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Konsumsi Daging/Susu</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','makan')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Frekuensi Makan Harian</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','obat')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Kemampuan Berobat</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','biayasekolah')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Kemampuan Sekolah Anak</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','sumberair')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Sumber Air Minum</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','sanitasibab')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Fasilitas Buang Air Besar</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','sumberpenerangan')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Sumber Penerangan</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','enegimemasak')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Bahan Bakar Memasak</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','transportasi')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Transportasi</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','pendidikan')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Pendidikan Kepala Keluarga</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','pekerjaan')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Pekerjaan Kepala Keluarga</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','penghasilan')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Penghasilan KK Per Bulan</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="<?php echo e(route('laporan.param.kabupaten','asetbisadijual')); ?>" 
               class="group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-200 md:col-span-2 lg:col-span-1">
                <span class="text-xs font-bold text-gray-700 uppercase group-hover:text-white">Kepemilikan Aset (Emas/Ternak/Dll)</span>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/laporan/params/rekap-index.blade.php ENDPATH**/ ?>