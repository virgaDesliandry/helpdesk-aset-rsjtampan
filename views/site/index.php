<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */

$this->title = 'Dashboard Utama';

$user = Yii::$app->user->identity;
$namaUser = $user ? $user->nama_lengkap : 'Pengguna';
$role = $user ? strtolower($user->role ?? '') : '';

// -------------------------------------------------------------
// MENGHITUNG STATISTIK (Disesuaikan dengan hak akses)
// -------------------------------------------------------------
if ($role === 'pegawai' || $role === 'pelapor') {
    // Pegawai/Pelapor hanya melihat status laporan miliknya sendiri
    $jmlMenunggu = \app\models\Laporan::find()->where(['status' => 'Pending', 'id_pelapor' => $user->id])->count();
    $jmlDiproses = \app\models\Laporan::find()->where(['status' => 'Proses', 'id_pelapor' => $user->id])->count();
    $jmlSelesai  = \app\models\Laporan::find()->where(['status' => 'Selesai', 'id_pelapor' => $user->id])->count();
} elseif ($role === 'teknisi') {
    // Teknisi melihat antrian global untuk tiket baru, tapi melihat progress miliknya sendiri
    $jmlMenunggu = \app\models\Laporan::find()->where(['status' => 'Pending'])->count(); 
    $jmlDiproses = \app\models\Laporan::find()->where(['status' => 'Proses', 'id_teknisi' => $user->id])->count();
    $jmlSelesai  = \app\models\Laporan::find()->where(['status' => 'Selesai', 'id_teknisi' => $user->id])->count();
} else {
    // Admin dan Kepala Bagian melihat semua total tiket di seluruh RSJ
    $jmlMenunggu = \app\models\Laporan::find()->where(['status' => 'Pending'])->count();
    $jmlDiproses = \app\models\Laporan::find()->where(['status' => 'Proses'])->count();
    $jmlSelesai  = \app\models\Laporan::find()->where(['status' => 'Selesai'])->count();
}
?>

<div class="site-index">
    
    <div class="dash-banner mb-5 position-relative overflow-hidden">
        <div class="position-relative z-index-1">
            <h2 class="fw-bold mb-3" style="font-size: 2.2rem;">Selamat Datang, <?= Html::encode($namaUser) ?>! 👋</h2>
            <p class="mb-4" style="font-size: 1.1rem; color: #e9ecef; max-width: 750px; line-height: 1.6;">
                Sistem Informasi Helpdesk IT siap membantu Anda merekap dan memantau setiap pelaporan kerusakan aset jaringan dan perangkat keras secara real-time.
            </p>
            
            <?php if ($role === 'pegawai' || $role === 'pelapor'): ?>
                <a href="<?= Url::to(['/laporan/create']) ?>" class="btn btn-warning text-dark fw-bold rounded-pill px-4 py-2 shadow-sm hover-lift" style="letter-spacing: 0.5px;">
                    <i class="fa fa-plus-circle me-2"></i> Buat Laporan Baru
                </a>
            <?php elseif ($role === 'teknisi'): ?>
                <a href="<?= Url::to(['/laporan/index']) ?>" class="btn btn-light text-primary fw-bold rounded-pill px-4 py-2 shadow-sm hover-lift" style="letter-spacing: 0.5px;">
                    <i class="fa fa-clipboard-check me-2"></i> Cek Tugas Masuk
                </a>
            <?php else: ?>
                <a href="<?= Url::to(['/laporan/index']) ?>" class="btn btn-light text-primary fw-bold rounded-pill px-4 py-2 shadow-sm hover-lift" style="letter-spacing: 0.5px;">
                    <i class="fa fa-folder-open me-2"></i> Kelola Laporan
                </a>
            <?php endif; ?>
        </div>
        
       <img src="<?= Yii::getAlias('@web/images/logo-rsj.png') ?>" class="position-absolute" style="width: 250px; height: auto; right: -10px; top: -20px; opacity: 0.15; transform: rotate(-10deg);">
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card-luxury hover-lift h-100 stat-box" style="border-left-color: #f39c12 !important;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted fw-bold text-uppercase mb-1" style="font-size: 0.85rem; letter-spacing: 1px;">Tiket Menunggu</p>
                        <h2 class="stat-number mb-0"><?= $jmlMenunggu ?></h2>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex justify-content-center align-items-center" style="width: 50px; height: 50px;">
                        <i class="fa fa-clock fs-4"></i>
                    </div>
                </div>
                <hr class="text-muted opacity-25 my-3">
                <small class="text-muted"><i class="fa fa-info-circle me-1"></i> Belum direspons teknisi</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-luxury hover-lift h-100 stat-box" style="border-left-color: #007bff !important;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted fw-bold text-uppercase mb-1" style="font-size: 0.85rem; letter-spacing: 1px;">Tiket Diproses</p>
                        <h2 class="stat-number mb-0"><?= $jmlDiproses ?></h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center" style="width: 50px; height: 50px;">
                        <i class="fa fa-tools fs-4"></i>
                    </div>
                </div>
                <hr class="text-muted opacity-25 my-3">
                <small class="text-muted"><i class="fa fa-spinner fa-spin me-1"></i> Sedang dalam perbaikan</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-luxury hover-lift h-100 stat-box" style="border-left-color: #28a745 !important;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted fw-bold text-uppercase mb-1" style="font-size: 0.85rem; letter-spacing: 1px;">Tiket Selesai</p>
                        <h2 class="stat-number mb-0"><?= $jmlSelesai ?></h2>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center" style="width: 50px; height: 50px;">
                        <i class="fa fa-check-double fs-4"></i>
                    </div>
                </div>
                <hr class="text-muted opacity-25 my-3">
                <small class="text-muted"><i class="fa fa-shield-alt me-1"></i> Masalah telah teratasi</small>
            </div>
        </div>
    </div>

    <div class="card-luxury bg-white">
        <h5 class="fw-bold mb-3" style="color: var(--primary-dark);">
            <i class="fa fa-bullhorn text-warning me-2"></i> Informasi Penting
        </h5>
        <p class="text-muted mb-0 lh-lg">
            Gunakan menu <strong>Tiket Laporan</strong> untuk melihat rincian riwayat laporan. Pastikan untuk melampirkan foto bukti yang jelas saat melaporkan kerusakan, agar tim teknisi IT RSJ Tampan dapat menganalisa dan menyiapkan alat perbaikan dengan tepat sasaran.
        </p>
    </div>

</div>