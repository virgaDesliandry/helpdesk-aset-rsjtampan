<?php
use yii\helpers\Html;

$this->title = 'Profil Kinerja Teknisi: ' . $model->nama_lengkap;
$this->params['breadcrumbs'][] = ['label' => 'Kelola Pengguna', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Profil Kinerja';

// Mengambil data rating dari fungsi yang kita buat di Laporan.php
$stats = \app\models\Laporan::getRatingTeknisi($model->id);
$feedbacks = \app\models\Laporan::getFeedbackList($model->id);
?>

<div class="profile-teknisi mt-3">
    <div class="row">
        <div class="col-md-4">
            <div class="card-luxury p-4 rounded-4 shadow-sm bg-white border-0 text-center">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="fa fa-user-cog" style="font-size: 2rem;"></i>
                </div>
                <h5 class="fw-bold"><?= Html::encode($model->nama_lengkap) ?></h5>
                <p class="text-muted small">NIP: <?= Html::encode($model->nip) ?></p>
                <hr>
                <div class="text-start">
                    <p class="small text-muted mb-1">Total Laporan Selesai:</p>
                    <h6 class="fw-bold"><?= $stats['total_feedback'] ?? 0 ?> Laporan</h6>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card-luxury p-4 rounded-4 shadow-sm bg-white border-0 mb-4">
                <h5 class="fw-bold mb-4"><i class="fa fa-star text-warning me-2"></i> Performa Rating</h5>
                <div class="text-center py-3">
                    <h1 class="display-3 fw-bold text-dark"><?= number_format($stats['avg_rating'] ?? 0, 1) ?></h1>
                    <div class="text-warning mb-2" style="font-size: 1.5rem;">
                        <?= str_repeat('★', round($stats['avg_rating'] ?? 0)) ?>
                        <?= str_repeat('☆', 5 - round($stats['avg_rating'] ?? 0)) ?>
                    </div>
                    <p class="text-muted">Rata-rata dari <?= $stats['total_feedback'] ?? 0 ?> ulasan</p>
                </div>
            </div>

            <div class="card-luxury p-4 rounded-4 shadow-sm bg-white border-0">
                <h5 class="fw-bold mb-4"><i class="fa fa-comments text-primary me-2"></i> Ulasan Pelapor</h5>
                <?php if (empty($feedbacks)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fa fa-comment-slash fa-2x mb-2"></i>
                        <p>Belum ada ulasan untuk teknisi ini.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($feedbacks as $f): ?>
                        <div class="p-3 mb-3 bg-light rounded-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-bold text-primary small"><i class="fa fa-user me-1"></i> <?= Html::encode($f->user->nama_lengkap ?? 'Anonim') ?></span>
                                <span class="text-warning small"><?= str_repeat('★', $f->rating) ?></span>
                            </div>
                            <p class="mb-0 small text-dark">"<?= Html::encode($f->feedback) ?>"</p>
                            <small class="text-muted d-block mt-2"><?= Yii::$app->formatter->asDate($f->tanggal_lapor) ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>