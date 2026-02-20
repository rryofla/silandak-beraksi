

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto font-poppins">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">Input Laporan Bulanan</h2>
        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-800 rounded-r-xl p-4 mb-6 shadow-sm">
                <div class="font-bold flex items-center gap-2 mb-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Oops! Ada kesalahan pengisian data
                </div>
                <ul class="list-disc ml-6 text-sm space-y-1">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e(str_replace(['nik.', 'nama warga.'], ['NIK baris ke-', 'Nama baris ke-'], $error)); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </ul>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <form action="<?php echo e(route('kematian.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            
            <div class="bg-blue-50 p-6 rounded-xl mb-8 border border-blue-100">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Desa</label>
                        <input type="text" value="<?php echo e(auth()->user()->desa->nama_desa ?? '-'); ?>" readonly class="w-full bg-gray-200 border-gray-300 rounded-lg text-gray-700 font-bold cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Bulan</label>
                        <select name="bulan_lapor" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bulan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($bulan); ?>" <?php echo e(old('bulan_lapor', date('F')) == $bulan ? 'selected' : ''); ?>><?php echo e($bulan); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Tahun</label>
                        <input type="number" name="tahun_lapor" value="<?php echo e(old('tahun_lapor', date('Y'))); ?>" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex items-center pt-5">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="laporan_nihil" id="cekNihil" value="1" <?php echo e(old('laporan_nihil') ? 'checked' : ''); ?> class="sr-only peer" onchange="toggleNihil()">
                            <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            <span class="ms-3 text-sm font-bold text-gray-700">Laporan Nihil?</span>
                        </label>
                    </div>
                </div>
                <p class="text-xs text-blue-600 italic">*Centang "Laporan Nihil" jika tidak ada kematian di bulan ini.</p>
            </div>

            <div id="formContainer" style="<?php echo e(old('laporan_nihil') ? 'display:none;' : 'display:block;'); ?>">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-700">Daftar Warga Meninggal</h3>
                    <button type="button" onclick="tambahBaris()" class="bg-green-500 hover:bg-green-600 text-white text-sm px-4 py-2 rounded-lg font-bold flex items-center gap-2 shadow transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Orang
                    </button>
                </div>

                <div class="space-y-4" id="inputWrapper">
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(old('nama_warga')): ?>
                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = old('nama_warga'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $nama): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="input-row bg-gray-50 p-4 rounded-xl border <?php echo e($errors->has("nik.$index") ? 'border-red-400 bg-red-50' : 'border-gray-200'); ?> relative group transition hover:shadow-md">
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                    <div class="col-span-1">
                                        <label class="text-xs font-semibold text-gray-500">Nama Lengkap <span class="text-red-500">*</span></label>
                                        <input type="text" name="nama_warga[]" value="<?php echo e(old('nama_warga.'.$index)); ?>" placeholder="Nama Almarhum" class="w-full text-sm border-gray-300 rounded-lg mt-1 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label class="text-xs font-semibold <?php echo e($errors->has("nik.$index") ? 'text-red-500' : 'text-gray-500'); ?>">NIK (16 Digit) <span class="text-red-500">*</span></label>
                                        <input type="number" name="nik[]" value="<?php echo e(old('nik.'.$index)); ?>" placeholder="NIK" class="w-full text-sm <?php echo e($errors->has("nik.$index") ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300'); ?> rounded-lg mt-1">
                                    </div>
                                    <div>
                                        <label class="text-xs font-semibold text-gray-500">No. KK</label>
                                        <input type="number" name="nok[]" value="<?php echo e(old('nok.'.$index)); ?>" placeholder="Nomor KK" class="w-full text-sm border-gray-300 rounded-lg mt-1">
                                    </div>
                                    <div>
                                        <label class="text-xs font-semibold text-gray-500">No. RT</label>
                                        <input type="text" name="no_rt[]" value="<?php echo e(old('no_rt.'.$index)); ?>" placeholder="RT" class="w-full text-sm border-gray-300 rounded-lg mt-1">
                                    </div>
                                    <div>
                                        <label class="text-xs font-semibold text-gray-500">Jenis Kelamin</label>
                                        <select name="jenis_kelamin[]" class="w-full text-sm border-gray-300 rounded-lg mt-1">
                                            <option value="Laki-laki" <?php echo e(old('jenis_kelamin.'.$index) == 'Laki-laki' ? 'selected' : ''); ?>>Laki-laki</option>
                                            <option value="Perempuan" <?php echo e(old('jenis_kelamin.'.$index) == 'Perempuan' ? 'selected' : ''); ?>>Perempuan</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-xs font-semibold <?php echo e($errors->has("tgl_meninggal.$index") ? 'text-red-500' : 'text-gray-500'); ?>">Tgl Meninggal <span class="text-red-500">*</span></label>
                                        <input type="date" name="tgl_meninggal[]" value="<?php echo e(old('tgl_meninggal.'.$index)); ?>" class="w-full text-sm <?php echo e($errors->has("tgl_meninggal.$index") ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300'); ?> rounded-lg mt-1">
                                    </div>
                                    <div>
                                        <label class="text-xs font-semibold text-gray-500">Tempat Makam</label>
                                        <input type="text" name="tempat_pemakaman[]" value="<?php echo e(old('tempat_pemakaman.'.$index)); ?>" placeholder="Tempat di Makamkan" class="w-full text-sm border-gray-300 rounded-lg mt-1">
                                    </div>
                                    <div>
                                        <label class="text-xs font-semibold text-gray-500">Pelapor</label>
                                        <input type="text" name="nama_pelapor[]" value="<?php echo e(old('nama_pelapor.'.$index)); ?>" placeholder="Nama Pelapor" class="w-full text-sm border-gray-300 rounded-lg mt-1">
                                    </div>
                                </div>
                                
                                <button type="button" onclick="hapusBaris(this)" class="<?php echo e(count(old('nama_warga')) == 1 ? 'hidden' : ''); ?> absolute top-2 right-2 text-red-400 hover:text-red-600 p-1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php else: ?>
                        
                        <div class="input-row bg-gray-50 p-4 rounded-xl border border-gray-200 relative group transition hover:shadow-md">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div class="col-span-1">
                                    <label class="text-xs font-semibold text-gray-500">Nama Lengkap <span class="text-red-500">*</span></label>
                                    <input type="text" name="nama_warga[]" placeholder="Nama Almarhum" class="w-full text-sm border-gray-300 rounded-lg mt-1 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-gray-500">NIK (16 Digit) <span class="text-red-500">*</span></label>
                                    <input type="number" name="nik[]" placeholder="NIK" class="w-full text-sm border-gray-300 rounded-lg mt-1">
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-gray-500">No. KK</label>
                                    <input type="number" name="nok[]" placeholder="Nomor KK" class="w-full text-sm border-gray-300 rounded-lg mt-1">
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-gray-500">No. RT</label>
                                    <input type="text" name="no_rt[]" placeholder="RT" class="w-full text-sm border-gray-300 rounded-lg mt-1">
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-gray-500">Jenis Kelamin</label>
                                    <select name="jenis_kelamin[]" class="w-full text-sm border-gray-300 rounded-lg mt-1">
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-gray-500">Tgl Meninggal <span class="text-red-500">*</span></label>
                                    <input type="date" name="tgl_meninggal[]" class="w-full text-sm border-gray-300 rounded-lg mt-1">
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-gray-500">Tempat Makam</label>
                                    <input type="text" name="tempat_pemakaman[]" placeholder="Tempat di Makamkan" class="w-full text-sm border-gray-300 rounded-lg mt-1">
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-gray-500">Pelapor</label>
                                    <input type="text" name="nama_pelapor[]" placeholder="Nama Pelapor" class="w-full text-sm border-gray-300 rounded-lg mt-1">
                                </div>
                            </div>
                            
                            <button type="button" onclick="hapusBaris(this)" class="hidden absolute top-2 right-2 text-red-400 hover:text-red-600 p-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-3 border-t pt-6">
                <a href="<?php echo e(route('kematian.index')); ?>" class="px-6 py-3 rounded-xl border border-gray-300 text-gray-700 font-bold hover:bg-gray-50 transition">Batal</a>
                <button type="submit" id="btnSubmit" class="<?php echo e(old('laporan_nihil') ? 'bg-gray-800' : 'bg-blue-600'); ?> text-white font-bold py-3 px-8 rounded-xl hover:bg-blue-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <?php echo e(old('laporan_nihil') ? 'Kirim Laporan NIHIL' : 'Kirim Laporan'); ?>

                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleNihil() {
        const isNihil = document.getElementById('cekNihil').checked;
        const formContainer = document.getElementById('formContainer');
        const btnSubmit = document.getElementById('btnSubmit');

        if (isNihil) {
            formContainer.style.display = 'none';
            btnSubmit.innerHTML = 'Kirim Laporan NIHIL';
            btnSubmit.classList.remove('bg-blue-600');
            btnSubmit.classList.add('bg-gray-800');
        } else {
            formContainer.style.display = 'block';
            btnSubmit.innerHTML = 'Kirim Laporan';
            btnSubmit.classList.add('bg-blue-600');
            btnSubmit.classList.remove('bg-gray-800');
        }
    }

    function tambahBaris() {
        const wrapper = document.getElementById('inputWrapper');
        const firstRow = wrapper.querySelector('.input-row');
        
        const newRow = firstRow.cloneNode(true);
        
        // Bersihkan data dan hilangkan efek border error (jika sebelumnya meng-copy form yang error)
        const inputs = newRow.querySelectorAll('input');
        inputs.forEach(input => {
            input.value = '';
            input.classList.remove('border-red-500', 'ring-1', 'ring-red-500');
            input.classList.add('border-gray-300');
        });

        // Hilangkan style background error pada bungkusnya
        newRow.classList.remove('border-red-400', 'bg-red-50');
        newRow.classList.add('border-gray-200', 'bg-gray-50');
        
        const labels = newRow.querySelectorAll('label');
        labels.forEach(label => label.classList.remove('text-red-500'));
        
        const deleteBtn = newRow.querySelector('button');
        deleteBtn.classList.remove('hidden');

        newRow.classList.add('animate-fade-in');
        wrapper.appendChild(newRow);
    }

    function hapusBaris(btn) {
        const row = btn.closest('.input-row');
        row.remove();
    }
</script>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fadeIn 0.3s ease-out forwards; }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\silapor-mati\resources\views/laporan_kematian/create.blade.php ENDPATH**/ ?>