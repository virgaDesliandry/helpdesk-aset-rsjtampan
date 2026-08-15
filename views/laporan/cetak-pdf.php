<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; }
        
        /* CSS untuk Kop Surat */
        .kop-surat { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        .kop-surat td { vertical-align: middle; padding: 5px; }
        .teks-kop { text-align: center; line-height: 1.1; }
        
        /* CSS untuk Garis Ganda Bawah Kop */
        .garis-tebal { border-bottom: 3px solid black; margin-top: 5px; }
        .garis-tipis { border-bottom: 1px solid black; margin-top: 2px; margin-bottom: 20px; }
        
        /* CSS Tabel Data (Opsional jika Anda sudah punya) */
        .table-data { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table-data th, .table-data td { border: 1px solid black; padding: 8px; font-size: 12px; }
        .table-data th { background-color: #f2f2f2; text-align: center; }
    </style>
</head>
<body>

    <table class="kop-surat">
        <tr>
            <td width="15%" style="text-align: center;">
                <img src="<?= Url::to('@web/images/logo-riau.png', true) ?>" style="width: 80px; height: auto;">
            </td>
            
            <td width="70%" class="teks-kop">
                <div style="font-size: 18pt; font-weight: bold; letter-spacing: 1px;">
                    PEMERINTAH PROVINSI RIAU
                </div>
                <div style="font-size: 20pt; font-weight: bold; letter-spacing: 1px;">
                    RUMAH SAKIT JIWA TAMPAN
                </div>
                <div style="font-size: 9pt; margin-top: 5px; font-family: Arial, sans-serif;">
                    Jl. HR Subrantas Km 12,5 &nbsp;&nbsp;&nbsp; Kotak Pos : 1166 &nbsp;&nbsp;&nbsp; Telp. (0761) 63240 &nbsp;&nbsp;&nbsp; Fax. (0761) 63239
                </div>
            </td>
            
            <td width="15%" style="text-align: center;">
                <img src="<?= Url::to('@web/images/logo-rsj.png', true) ?>" style="width: 80px; height: auto;">
            </td>
        </tr>
    </table>
    
    <div class="garis-tebal"></div>
    <div class="garis-tipis"></div>
    <h3 style="text-align: center; text-transform: uppercase;">Laporan Rekapitulasi Perbaikan IT</h3>

    <table class="table-data">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Lapor</th>
                <th>Nama Barang</th>
                <th>Ruangan</th>
                <th>Keluhan</th>
                <th>Teknisi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($modelLaporan as $laporan): ?>
            <tr>
                <td style="text-align: center;"><?= $no++ ?></td>
                <td><?= Yii::$app->formatter->asDate($laporan->tanggal_lapor, 'php:d-m-Y H:i') ?></td>
                <td><?= Html::encode($laporan->nama_barang) ?></td>
                <td><?= Html::encode($laporan->lokasi->nama_lokasi ?? '-') ?></td>
                <td><?= Html::encode($laporan->keluhan) ?></td>
                <td><?= Html::encode($laporan->teknisi->nama_lengkap ?? '-') ?></td>
                <td style="text-align: center;"><?= Html::encode($laporan->status) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>