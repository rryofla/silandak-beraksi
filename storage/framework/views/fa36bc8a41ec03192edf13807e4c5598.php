<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Data Kematian</title>
    <style>
        body {
            font-family: 'Arial MT', Arial;
            font-size: 11px;
            color: #000;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
        }
        .header h1, .header h2, .header h3 { margin: 0; padding: 2px; }
        .filter-info { margin-bottom: 15px; font-weight: bold; }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
        }
        .text-center { text-align: center; }
        
        .border-desa-baru {
            border-top: 2px solid #000;
        }

        /* STYLE UNTUK TANDA TANGAN */
        .ttd-container {
            width: 100%;
            margin-top: 30px;
            page-break-inside: avoid;
        }
        .ttd-box {
            float: right;
            width: 300px;
            text-align: left;
            padding-left: 20px;
        }
        .ttd-box p {
            margin: 2px 0;
            font-size: 12px;
        }
        .clear {
            clear: both;
        }
        
        /* SETTINGAN KHUSUS PRINT AGAR CLEAN */
        @media print {
            @page { 
                size: landscape; 
                margin: 0; /* Ini kunci untuk mematikan Header/Footer bawaan browser! */
            }
            body { 
                margin: 1.5cm; /* Margin dipindah ke body agar teks tidak mepet ujung kertas */
                -webkit-print-color-adjust: exact; 
            }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #2563eb; color: #fff; border:none; cursor:pointer;">CETAK SEKARANG</button>
        <p style="color: red; font-family: sans-serif; font-size:12px;">*Gunakan layout "Landscape" pada pengaturan printer Anda.</p>
    </div>

    <div class="header">
        <h2>PEMERINTAH KABUPATEN TANAH BUMBU</h2>
        <h2>KECAMATAN SUNGAI LOBAN</h2>
        <h3>REKAPITULASI DATA KEMATIAN WARGA</h3>
    </div>

    <div class="filter-info">
        Laporan Bulan : <?php echo e($filterBulan ?: 'Semua Bulan'); ?> <br>
        Tahun : <?php echo e($filterTahun ?: 'Semua Tahun'); ?>

    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="10%">Desa/Kelurahan</th>
                <th width="3%">No.</th>
                <th width="12%">Nama Warga</th>
                <th width="3%">RT</th>
                <th width="3%">L/P</th>
                <th width="10%">NIK</th>
                <th width="10%">No. KK</th>
                <th width="12%">Hari/Tgl Meninggal</th>
                <th width="12%">Tempat Pemakaman</th>
                <th width="10%">Pelapor</th>
                <th width="12%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $noGlobal = 1;
                $currentDesa = '';
                $namaHari = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
                
                // 1. KITA BUAT VARIABEL PENGHITUNG TOTAL
                $totalKematian = 0;
            ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $laporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $isFirstRowOfDesa = false;
                    if($currentDesa != $d->desa_id) {
                        $isFirstRowOfDesa = true;
                        $currentDesa = $d->desa_id;
                        $noDesa = 1;
                    }

                    $isNihil = ($d->nama_warga == 'NIHIL (TIDAK ADA KEMATIAN)' || $d->nama_warga == 'NIHIL');

                    // 2. JIKA BUKAN NIHIL, TAMBAHKAN KE TOTAL
                    if(!$isNihil) {
                        $totalKematian++;
                    }

                    $hariTgl = '-';
                    if($d->tgl_meninggal) {
                        $hariInggris = date('l', strtotime($d->tgl_meninggal));
                        $hariIndo = $namaHari[$hariInggris];
                        $hariTgl = $hariIndo . ', ' . date('d-m-Y', strtotime($d->tgl_meninggal));
                    }
                ?>
                <tr class="<?php echo e($isFirstRowOfDesa ? 'border-desa-baru' : ''); ?>" style="<?php echo e($isNihil ? 'background-color: #e0f2fe !important;' : ''); ?>">
                    
                    <td class="text-center"><b><?php echo e($isFirstRowOfDesa ? $noGlobal++ : ''); ?></b></td>
                    <td><b><?php echo e($isFirstRowOfDesa ? ($d->desa->nama_desa ?? '') : ''); ?></b></td>
                    
                    <td class="text-center"><?php echo e($isNihil ? '' : $noDesa++); ?></td>
                    
                    <td style="<?php echo e($isNihil ? 'color:red; font-weight:bold; text-align:center;' : ''); ?>">
                        <?php echo e($isNihil ? '' : ($d->nama_warga ?? '')); ?>

                    </td>
                    <td class="text-center"><?php echo e($d->no_rt ?? ''); ?></td>
                    <td class="text-center"><?php echo e($d->jenis_kelamin == 'Laki-laki' ? 'L' : ($d->jenis_kelamin == 'Perempuan' ? 'P' : '')); ?></td>
                    <td><?php echo e($d->nik ?? ''); ?></td>
                    <td><?php echo e($d->nok ?? ''); ?></td>
                    <td><?php echo e($hariTgl); ?></td>
                    <td><?php echo e($d->tempat_pemakaman ?? ''); ?></td>
                    <td><?php echo e($d->nama_pelapor ?? '-'); ?></td>
                    <td><?php echo e($d->keterangan ?? ''); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="12" class="text-center">Tidak ada data arsip untuk periode ini.</td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($laporan) > 0): ?>
                <tr style="background-color: #f2f2f2; font-weight: bold; border-top: 3px solid #000;">
                    <td colspan="2" class="text-center" style="font-size: 11px;">JUMLAH</td>
                    <td class="text-center" style="font-size: 12px;"><?php echo e($totalKematian); ?></td>
                    <td colspan="9" style="font-size: 11px;"></td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>

    <div class="ttd-container">
        <div class="ttd-box">
            
            <p>Mengetahui,</p>
            <p style="font-weight: bold;">Camat Sungai Loban,</p>
            
            <br><br><br><br>
            
            <p style="font-weight: bold; text-decoration: underline;">Agus Salim. S.Ag., M.AP</p>
            <p>Pembina Tk I / IV.b</p>
            <p>NIP. 19710810 199803 1012</p>
        </div>
        <div class="clear"></div>
    </div>

</body>
</html><?php /**PATH C:\laragon\www\silapor-mati\resources\views/laporan_kematian/print.blade.php ENDPATH**/ ?>