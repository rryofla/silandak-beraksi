

<?php $__env->startSection('content'); ?>
<div class="space-y-6 font-poppins">

    <div class="flex items-center gap-3">
        <div class="p-3 bg-white rounded-xl shadow-sm border border-gray-100 text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
            </svg>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Filter Data Anggota</h1>
            <p class="text-sm text-gray-500">Cari data anggota keluarga berdasarkan kriteria spesifik.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="<?php echo e(route('laporan.anggota.filter')); ?>" method="post" class="p-6">
            <?php echo csrf_field(); ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <div class="col-span-1 md:col-span-2 lg:col-span-3 pb-4 border-b border-gray-100 mb-2">
                    <h3 class="text-sm font-bold text-blue-600 uppercase tracking-wide mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Lokasi & Wilayah
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label for="kecamatan_id" class="text-xs font-semibold text-gray-600 uppercase">Kecamatan</label>
                            <select name="kecamatan_id" id="kecamatan_id" onchange="updateDesa(this.value)" 
                                class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-shadow bg-gray-50 text-sm py-2.5"
                                <?php echo e(auth()->user()->level != 'admin' ? 'disabled' : ''); ?>>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->level == 'admin'): ?>
                                    <option value="">-- Semua Kecamatan --</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $kecamatan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($kec->id); ?>"><?php echo e($kec->nama_kecamatan); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php else: ?>
                                    <option value="<?php echo e(auth()->user()->kecamatan_id); ?>">
                                        <?php echo e($kecamatan->where('id', auth()->user()->kecamatan_id)->first()->nama_kecamatan); ?>

                                    </option>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label for="desa_id" class="text-xs font-semibold text-gray-600 uppercase">Desa / Kelurahan</label>
                            <select name="desa_id" id="desa_id" 
                                class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-shadow bg-gray-50 text-sm py-2.5"
                                <?php echo e(auth()->user()->level != 'admin' ? 'disabled' : ''); ?>>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->level == 'admin'): ?>
                                    <option value="">-- Semua Desa --</option>
                                <?php else: ?>
                                    <option value="<?php echo e(auth()->user()->desa_id); ?>">
                                        <?php echo e(\App\Models\Desa::find(auth()->user()->desa_id)->nama_desa); ?>

                                    </option>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="space-y-1">
                    <label for="kepemilikanIdentitas" class="text-xs font-semibold text-gray-600 uppercase">Kepemilikan Identitas</label>
                    <select name="kepemilikanIdentitas" id="kepemilikanIdentitas" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-shadow text-sm py-2.5">
                        <option value="">Semua</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $kepemilikanIdentitas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kepemilikan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kepemilikan->id); ?>"><?php echo e($kepemilikan->value); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="partisipasiSekolah" class="text-xs font-semibold text-gray-600 uppercase">Partisipasi Sekolah</label>
                    <select name="partisipasiSekolah" id="partisipasiSekolah" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-shadow text-sm py-2.5">
                        <option value="">Semua</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $partisipasiSekolah; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($jenis->id); ?>"><?php echo e($jenis->value); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="pendidikanTerakhir" class="text-xs font-semibold text-gray-600 uppercase">Pendidikan Terakhir</label>
                    <select name="pendidikanTerakhir" id="pendidikanTerakhir" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-shadow text-sm py-2.5">
                        <option value="">Semua</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $pendidikanTerakhir; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($jenis->id); ?>"><?php echo e($jenis->value); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="jamkes" class="text-xs font-semibold text-gray-600 uppercase">Jaminan Kesehatan</label>
                    <select name="jamkes" id="jamkes" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-shadow text-sm py-2.5">
                        <option value="">Semua</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $jamkes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($jenis->id); ?>"><?php echo e($jenis->value); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="disabilitas" class="text-xs font-semibold text-gray-600 uppercase">Disabilitas</label>
                    <select name="disabilitas" id="disabilitas" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-shadow text-sm py-2.5">
                        <option value="">Semua</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $disabilitas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($jenis->id); ?>"><?php echo e($jenis->value); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="lansia" class="text-xs font-semibold text-gray-600 uppercase">Status Lansia</label>
                    <select name="lansia" id="lansia" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-shadow text-sm py-2.5">
                        <option value="">Semua</option>
                        <option value="tidak">Tidak</option>
                        <option value="lansia">Lansia</option>
                        <option value="lansia tunggal">Lansia Tunggal</option>
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="gepeng" class="text-xs font-semibold text-gray-600 uppercase">Gepeng / Pengemis</label>
                    <select name="gepeng" id="gepeng" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-shadow text-sm py-2.5">
                        <option value="">Semua</option>
                        <option value="ya">Ya</option>
                        <option value="tidak">Tidak</option>
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="anakTerlantar" class="text-xs font-semibold text-gray-600 uppercase">Anak Terlantar</label>
                    <select name="anakTerlantar" id="anakTerlantar" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-shadow text-sm py-2.5">
                        <option value="">Semua</option>
                        <option value="ya">Ya</option>
                        <option value="tidak">Tidak</option>
                    </select>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function updateDesa(kecamatanId) {
        let desaSelect = document.getElementById('desa_id');
        
        if (!kecamatanId) {
            desaSelect.innerHTML = '<option value="">-- Pilih Desa --</option>';
            return;
        }

        // Tampilkan loading sementara
        desaSelect.innerHTML = '<option value="">Memuat data...</option>';

        fetch(`/get-desa/${kecamatanId}`)
            .then(response => response.json())
            .then(data => {
                desaSelect.innerHTML = '<option value="">-- Pilih Desa --</option>';
                data.forEach(desa => {
                    let option = document.createElement('option');
                    option.value = desa.id;
                    option.textContent = desa.nama_desa;
                    desaSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error:', error);
                desaSelect.innerHTML = '<option value="">Gagal memuat desa</option>';
            });
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/laporan/anggota/filter-index.blade.php ENDPATH**/ ?>