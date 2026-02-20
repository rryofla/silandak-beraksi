<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SIDATAPEKA</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <?php echo $__env->yieldPushContent('styles'); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>


    <style>
        body { font-family: 'Poppins', sans-serif; }
        
        /* Custom Scrollbar untuk Sidebar */
        .sidebar-scroll::-webkit-scrollbar { width: 5px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        @media print {
            body * { visibility: hidden; }
            .print-title { visibility: visible !important; display: block !important; position: relative; margin-bottom: 20px; }
            .print-section, .print-section * { visibility: visible; }
            .print-section { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 0; }
            .print-title { font-size: 24px; font-weight: bold; text-align: center; }
            .print-section table { width: 100% !important; table-layout: fixed; margin: 0; padding: 0; }
            .print-section th, .print-section td { padding: 8px; word-wrap: break-word; }
            @page { size: landscape; margin: 1cm; }
        }
    </style>
</head>

<body class="bg-gray-50">

    <aside id="sidebar-multi-level-sidebar"
        class="fixed top-0 left-0 z-40 w-72 h-screen transition-transform -translate-x-full sm:translate-x-0 bg-white border-r border-blue-100 shadow-xl shadow-blue-100/50"
        aria-label="Sidebar">
        
        <div class="h-24 flex items-center justify-center bg-gradient-to-r from-blue-600 to-blue-500 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-20 h-20 bg-white opacity-10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
            
            <div class="text-center relative z-10 flex items-center gap-3 px-4">
                <div class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div class="text-left">
                    <span class="block font-bold text-white text-xl tracking-wide">SIDATAPEKA</span>
                    <span class="block text-blue-100 text-[10px] uppercase tracking-wider">Dinas Sosial</span>
                </div>
            </div>
        </div>

        <div class="h-[calc(100vh-6rem)] px-4 py-6 overflow-y-auto sidebar-scroll bg-white">
            <ul class="space-y-1 font-medium">
                
                <li>
                    <a href="<?php echo e(route('dashboard')); ?>"
                        class="flex items-center p-3 text-gray-600 rounded-xl hover:bg-blue-50 hover:text-blue-600 group transition-all duration-200 <?php echo e(request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : ''); ?>">
                        <svg class="w-5 h-5 text-gray-400 transition duration-75 group-hover:text-blue-600 <?php echo e(request()->routeIs('dashboard') ? 'text-blue-600' : ''); ?>" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
                            <path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z" />
                            <path d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z" />
                        </svg>
                        <span class="ms-3 text-sm font-semibold">Dashboard</span>
                    </a>
                </li>

                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Master Data</p>
                </div>

                <li>
                    <a href="<?php echo e(route('keluarga.index')); ?>"
                        class="flex items-center p-3 text-gray-600 rounded-xl hover:bg-blue-50 hover:text-blue-600 group transition-all duration-200">
                        <svg class="w-5 h-5 text-gray-400 transition duration-75 group-hover:text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M11.293 3.293a1 1 0 0 1 1.414 0l6 6 2 2a1 1 0 0 1-1.414 1.414L19 12.414V19a2 2 0 0 1-2 2h-3a1 1 0 0 1-1-1v-3h-2v3a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2v-6.586l-.293.293a1 1 0 0 1-1.414-1.414l2-2 6-6Z" clip-rule="evenodd" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap text-sm font-semibold">Data Keluarga</span>
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('anggota.index')); ?>"
                        class="flex items-center p-3 text-gray-600 rounded-xl hover:bg-blue-50 hover:text-blue-600 group transition-all duration-200">
                        <svg class="w-5 h-5 text-gray-400 transition duration-75 group-hover:text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M12 6a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Zm-1.5 8a4 4 0 0 0-4 4 2 2 0 0 0 2 2h7a2 2 0 0 0 2-2 4 4 0 0 0-4-4h-3Zm6.82-3.096a5.51 5.51 0 0 0-2.797-6.293 3.5 3.5 0 1 1 2.796 6.292ZM19.5 18h.5a2 2 0 0 0 2-2 4 4 0 0 0-4-4h-1.1a5.503 5.503 0 0 1-.471.762A5.998 5.998 0 0 1 19.5 18ZM4 7.5a3.5 3.5 0 0 1 5.477-2.889 5.5 5.5 0 0 0-2.796 6.293A3.501 3.501 0 0 1 4 7.5ZM7.1 12H6a4 4 0 0 0-4 4 2 2 0 0 0 2 2h.5a5.998 5.998 0 0 1 3.071-5.238A5.505 5.505 0 0 1 7.1 12Z" clip-rule="evenodd" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap text-sm font-semibold">Data Anggota</span>
                    </a>
                </li>

                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Menu Admin</p>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->level == 'admin'): ?>
                <li>
                    <button type="button"
                        class="flex items-center w-full p-3 text-gray-600 transition duration-75 rounded-xl group hover:bg-blue-50 hover:text-blue-600"
                        aria-controls="dropdown-verifikasi" data-collapse-toggle="dropdown-verifikasi">
                        <svg class="w-5 h-5 text-gray-400 transition duration-75 group-hover:text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap text-sm font-semibold">Verifikasi Data</span>
                        <svg class="w-3 h-3 text-gray-400 group-hover:text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4" />
                        </svg>
                    </button>
                    <ul id="dropdown-verifikasi" class="hidden py-2 space-y-1">
                        <li>
                            <a href="<?php echo e(route('verifikasi.index','keluarga')); ?>"
                                class="flex items-center w-full p-2 text-gray-500 transition duration-75 rounded-lg pl-11 group hover:bg-blue-50 hover:text-blue-600 text-sm">Verifikasi Keluarga</a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('verifikasi.index','anggota')); ?>"
                                class="flex items-center w-full p-2 text-gray-500 transition duration-75 rounded-lg pl-11 group hover:bg-blue-50 hover:text-blue-600 text-sm">Verifikasi Anggota</a>
                        </li>
                    </ul>
                </li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <li>
                    <button type="button"
                        class="flex items-center w-full p-3 text-gray-600 transition duration-75 rounded-xl group hover:bg-blue-50 hover:text-blue-600"
                        aria-controls="dropdown-lap-keluarga" data-collapse-toggle="dropdown-lap-keluarga">
                        <svg class="w-5 h-5 text-gray-400 transition duration-75 group-hover:text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17h6l3 3v-3h2V9h-2M13 16v-3.5a1.5 1.5 0 0 0-1.5-1.5h-5A1.5 1.5 0 0 0 5 12.5V16h3.5L13 20v-4Z" /> <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 4h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3m0 3h6m-6 7 2 2 4-4m-5-9v4h4V3h-4Z" />
                        </svg>
                        <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap text-sm font-semibold">Laporan Keluarga</span>
                        <svg class="w-3 h-3 text-gray-400 group-hover:text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4" />
                        </svg>
                    </button>
                    <ul id="dropdown-lap-keluarga" class="hidden py-2 space-y-1">
                        <li>
                            <a href="<?php echo e(route('laporan.RekapKeluargaByKatagoriKabupaten')); ?>"
                                class="flex items-center w-full p-2 text-gray-500 transition duration-75 rounded-lg pl-11 group hover:bg-blue-50 hover:text-blue-600 text-sm">Berdasarkan Kategori</a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('laporan.param.index')); ?>"
                                class="flex items-center w-full p-2 text-gray-500 transition duration-75 rounded-lg pl-11 group hover:bg-blue-50 hover:text-blue-600 text-sm">Berdasarkan Variabel</a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('laporan.bantuan.keluarga')); ?>"
                                class="flex items-center w-full p-2 text-gray-500 transition duration-75 rounded-lg pl-11 group hover:bg-blue-50 hover:text-blue-600 text-sm">Rekap Bantuan</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <button type="button"
                        class="flex items-center w-full p-3 text-gray-600 transition duration-75 rounded-xl group hover:bg-blue-50 hover:text-blue-600"
                        aria-controls="dropdown-lap-anggota" data-collapse-toggle="dropdown-lap-anggota">
                        <svg class="w-5 h-5 text-gray-400 transition duration-75 group-hover:text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                             <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap text-sm font-semibold">Laporan Anggota</span>
                        <svg class="w-3 h-3 text-gray-400 group-hover:text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4" />
                        </svg>
                    </button>
                    <ul id="dropdown-lap-anggota" class="hidden py-2 space-y-1">
                        <li>
                            <a href="<?php echo e(route('laporan.anggota.kabupaten')); ?>"
                                class="flex items-center w-full p-2 text-gray-500 transition duration-75 rounded-lg pl-11 group hover:bg-blue-50 hover:text-blue-600 text-sm">Rekapitulasi</a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('laporan.anggota.filter')); ?>"
                                class="flex items-center w-full p-2 text-gray-500 transition duration-75 rounded-lg pl-11 group hover:bg-blue-50 hover:text-blue-600 text-sm">Filter Lanjutan</a>
                        </li>
                    </ul>
                </li>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->level == 'admin'): ?>
                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Settings</p>
                </div>
                <li>
                    <a href="<?php echo e(route('user.index')); ?>"
                        class="flex items-center p-3 text-gray-600 rounded-xl hover:bg-blue-50 hover:text-blue-600 group transition-all duration-200">
                        <svg class="w-5 h-5 text-gray-400 transition duration-75 group-hover:text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M12 20a7.966 7.966 0 0 1-5.002-1.756l.002.001v-.683c0-1.794 1.492-3.25 3.333-3.25h3.334c1.84 0 3.333 1.456 3.333 3.25v.683A7.966 7.966 0 0 1 12 20ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10c0 5.5-4.44 9.963-9.932 10h-.138C6.438 21.962 2 17.5 2 12Zm10-5c-1.84 0-3.333 1.455-3.333 3.25S10.159 13.5 12 13.5c1.84 0 3.333-1.455 3.333-3.25S13.841 7 12 7Z" clip-rule="evenodd" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap text-sm font-semibold">Manajemen User</span>
                    </a>
                </li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                
            </ul>
        </div>

        <div class="absolute bottom-0 w-full p-4 bg-white border-t border-gray-100">
            <div class="flex items-center gap-3 p-2 rounded-xl bg-blue-50 border border-blue-100">
                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-xs">
                    <?php echo e(substr(Auth::user()->nama, 0, 1)); ?>

                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">
                        <?php echo e(Auth::user()->nama); ?>

                    </p>
                    <p class="text-xs text-gray-500 truncate">
                        <?php echo e(ucfirst(Auth::user()->level)); ?>

                    </p>
                </div>
                <a href="<?php echo e(route('user.logout')); ?>" class="text-gray-400 hover:text-red-500 transition-colors" title="Logout">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </a>
            </div>
        </div>
    </aside>

    <div class="p-4 sm:ml-72 min-h-screen">
        <div class="mt-4">
             <?php echo $__env->yieldContent('content'); ?>
        </div>

        <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

        <?php echo $__env->yieldPushContent('scripts'); ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</body>

</html><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/layouts/app.blade.php ENDPATH**/ ?>