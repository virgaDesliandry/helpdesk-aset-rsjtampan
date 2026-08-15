<?php

use yii\helpers\Html;

/** @var yii\web\View $this */

$this->title = 'Pengaturan Akun & Sistem';
$this->params['breadcrumbs'][] = $this->title;

$user = Yii::$app->user->identity;
$namaUser = $user ? $user->nama_lengkap : 'Pengguna';
$nipUser = $user ? $user->nip : '-';
$roleUser = $user ? strtoupper($user->role) : 'GUEST';

$isAdmin = $user && strtolower($user->role) === 'admin';
$isTeknisi = $user && strtolower($user->role) === 'teknisi';

if ($isTeknisi) {
    $stats = \app\models\Laporan::getRatingTeknisi($user->id);
    $feedbacks = \app\models\Laporan::getFeedbackList($user->id);
}
?>

<div class="site-pengaturan mt-3">
    <div class="row">
        
        <div class="col-md-4 mb-4">
            <div class="card-luxury p-4 rounded-4 shadow-sm bg-white text-center h-100 d-flex flex-column justify-content-center">
                <div class="mx-auto text-white rounded-circle d-flex justify-content-center align-items-center mb-3 shadow-sm" style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--primary-color), #2a4365);">
                    <i class="fa fa-user-tie" style="font-size: 3rem;"></i>
                </div>
                <h4 class="fw-bold text-dark mb-1"><?= Html::encode($namaUser) ?></h4>
                <p class="text-muted mb-3"><i class="fa fa-id-card me-1"></i> NIP: <?= Html::encode($nipUser) ?></p>
                <div>
                    <span class="badge bg-warning text-dark rounded-pill px-4 py-2 shadow-sm fw-bold" style="letter-spacing: 1px;">
                        <i class="fa fa-shield-alt me-1"></i> <?= $roleUser ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card-luxury p-4 rounded-4 shadow-sm bg-white h-100">
                <h5 class="fw-bold text-dark mb-4 border-bottom pb-3"><i class="fa fa-cog text-primary me-2"></i> Preferensi Sistem</h5>
                
                <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-3 mb-4 shadow-sm" style="border-left: 4px solid var(--accent-gold);">
                    <div>
                        <h6 class="fw-bold m-0 text-dark"><i class="fa fa-moon text-warning me-2"></i> Mode Gelap (Dark Mode)</h6>
                        <small class="text-muted">Tema gelap untuk kenyamanan mata</small>
                    </div>
                    <div class="form-check form-switch form-switch-lg mb-0" style="transform: scale(1.3);">
                        <input class="form-check-input shadow-none" type="checkbox" role="switch" id="switchDarkMode" style="cursor: pointer;">
                    </div>
                </div>

                <h5 class="fw-bold text-dark mb-4 border-bottom pb-3 mt-5"><i class="fa fa-lock text-danger me-2"></i> Keamanan</h5>

                <div class="row g-3">
                    <?php if ($isAdmin): ?>
                    <div class="col-sm-6">
                        <button class="btn btn-outline-primary w-100 rounded-pill py-3 fw-bold shadow-sm hover-lift" onclick="Swal.fire('Info', 'Ubah kata sandi dapat diakses di menu Kelola Pengguna.', 'info')">
                            <i class="fa fa-key me-2"></i> Ubah Kata Sandi
                        </button>
                    </div>
                    <?php endif; ?>

                    <div class="<?= $isAdmin ? 'col-sm-6' : 'col-sm-12' ?>">
                        <?= Html::a('<i class="fa fa-sign-out-alt me-2"></i> Keluar Aplikasi', ['/site/logout'], [
                            'class' => 'btn btn-danger w-100 rounded-pill py-3 fw-bold shadow-sm hover-lift',
                            'data-method' => 'post', 
                            'data-confirm' => 'Apakah Anda yakin ingin keluar?',
                        ]) ?>
                    </div>
                </div>

                <?php if ($isTeknisi): ?>
                    <h5 class="fw-bold text-dark mb-4 border-bottom pb-3 mt-5"><i class="fa fa-star text-warning me-2"></i> Kinerja Anda</h5>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <div class="card p-4 border-0 shadow-sm text-center" style="background-color: rgba(212, 175, 55, 0.1); border-radius: 15px;">
                                <h1 class="display-4 fw-bold text-warning mb-0"><?= number_format($stats['avg_rating'] ?? 0, 1) ?></h1>
                                <div class="text-warning mb-2" style="font-size: 1.5rem;">
                                    <?= str_repeat('★', round($stats['avg_rating'] ?? 0)) ?>
                                    <?= str_repeat('☆', 5 - round($stats['avg_rating'] ?? 0)) ?>
                                </div>
                                <span class="text-muted fw-bold">Dari <?= $stats['total_feedback'] ?? 0 ?> ulasan</span>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-header bg-light fw-bold py-3"><i class="fa fa-comments text-primary me-2"></i> Daftar Ulasan</div>
                        <div class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
                            <?php if (empty($feedbacks)): ?>
                                <div class="p-4 text-center text-muted">Belum ada ulasan.</div>
                            <?php else: ?>
                                <?php foreach ($feedbacks as $f): ?>
                                    <div class="list-group-item py-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <h6 class="mb-0 fw-bold"><i class="fa fa-user-circle text-secondary me-1"></i> <?= Html::encode($f->user->nama_lengkap ?? 'Anonim') ?></h6>
                                            <span class="text-warning"><?= str_repeat('★', $f->rating) ?></span>
                                        </div>
                                        <p class="mb-0 text-muted small fst-italic">"<?= Html::encode($f->feedback) ?>"</p>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php 
// Javascript untuk Dark Mode
$js = <<<JS
    const bodyEl = document.body;
    const switchDark = document.getElementById('switchDarkMode');

    if (localStorage.getItem('theme') === 'dark' || bodyEl.classList.contains('dark-mode')) {
        switchDark.checked = true;
        bodyEl.classList.add('dark-mode');
    }

    switchDark.addEventListener('change', function() {
        if (this.checked) {
            bodyEl.classList.add('dark-mode');
            localStorage.setItem('theme', 'dark');
        } else {
            bodyEl.classList.remove('dark-mode');
            localStorage.setItem('theme', 'light');
        }
    });
JS;
$this->registerJs($js);
?>