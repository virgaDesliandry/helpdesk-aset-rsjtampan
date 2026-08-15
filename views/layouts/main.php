<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\helpers\Url;

AppAsset::register($this);
$this->registerCsrfMetaTags();
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);

$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/sweetalert2@11', ['position' => \yii\web\View::POS_HEAD]);

$isGuest = Yii::$app->user->isGuest;
$user = $isGuest ? null : Yii::$app->user->identity;
$role = $user ? strtolower($user->role ?? '') : '';
$namaUser = $user ? $user->nama_lengkap : 'Pengunjung';
$nipUser = $user ? $user->nip : 'Guest';

// Kepala bagian dan Admin menggunakan Sidebar
$useSidebar = in_array($role, ['admin', 'kepala bagian', 'kepala_bagian']);
$currentRoute = Yii::$app->controller->route;
$currentController = Yii::$app->controller->id;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, user-scalable=0">
    <title><?= Html::encode($this->title) ?> | Helpdesk RSJ Tampan</title>  
    <script>if (localStorage.getItem('theme') === 'dark') document.documentElement.classList.add('dark-mode');</script>
    <style>
        /* Animasi kedip (Pulse) untuk titik merah notifikasi */
        @keyframes pulse-red {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(220, 53, 69, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
        }
        .dot-pulse { animation: pulse-red 2s infinite; }
    </style>
    <?php $this->head() ?>
</head>
<body class="<?= $useSidebar ? '' : 'sidebar-hidden' ?> d-flex flex-column h-100">
<?php $this->beginBody() ?>

    <?php 
    // ==========================================
    // LOGIKA TITIK MERAH & NOTIFIKASI
    // ==========================================
    $unreadNotifCount = 0;
    $recentNotifs = [];
    $tiketMenunggu = 0;

    if (!$isGuest) {
        $unreadNotifCount = \app\models\Notifikasi::find()->where(['id_user' => $user->id, 'is_read' => 0])->count();
        $recentNotifs = \app\models\Notifikasi::find()->where(['id_user' => $user->id])->orderBy(['created_at' => SORT_DESC])->limit(5)->all();
        
        if (in_array($role, ['admin', 'kepala bagian', 'kepala_bagian', 'teknisi'])) {
            $tiketMenunggu = \app\models\Laporan::find()->where(['status' => 'Pending'])->count();
        }
    }
    ?>

    <?php if ($isGuest): ?>
        <main id="login-wrapper" class="w-100 h-100"><?= $content ?></main>

    <?php elseif ($useSidebar): ?>
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        <div class="wrapper flex-grow-1">
            <nav class="sidebar custom-scroll">
                <button id="sidebarClose" class="btn-close-sidebar"><i class="fa fa-times"></i></button>
                <div class="brand-logo mt-4 mb-3 px-3 d-flex align-items-center">
                    <div class="bg-white rounded p-1 me-2 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                        <img src="<?= Yii::getAlias('@web/images/logo-rsj.png') ?>" alt="Logo RSJ" style="width: 100%; height: auto; object-fit: contain;">
                    </div>
                    <div class="text-white lh-1">
                        <div class="fw-bold fs-5 text-warning">HELPDESK</div>
                        <small style="font-size: 0.7rem; letter-spacing: 1px;">RSJ TAMPAN</small>
                    </div>
                </div>
                
                <div class="user-panel px-4 py-3 mb-3" style="background: rgba(0,0,0,0.15); border-left: 3px solid var(--gold);">
                    <div class="text-white fw-bold text-truncate"><?= Html::encode($namaUser) ?></div>
                    <div class="text-warning small text-uppercase fw-bold"><i class="fa fa-shield-alt me-1"></i> <?= Html::encode($role) ?></div>
                </div>

                <div class="sidebar-menu">
                    <a href="<?= Url::to(['/site/index']) ?>" class="<?= $currentRoute == 'site/index' ? 'active' : '' ?>">
                        <i class="fa fa-home fa-fw me-2"></i> Beranda
                    </a>
                    
                    <a href="<?= Url::to(['/laporan/index']) ?>" class="<?= $currentController == 'laporan' ? 'active' : '' ?> d-flex justify-content-between align-items-center">
                        <span><i class="fa fa-ticket-alt fa-fw me-2"></i> Tiket Laporan</span>
                        <?php if ($tiketMenunggu > 0): ?>
                            <span class="badge bg-danger rounded-pill dot-pulse"><?= $tiketMenunggu ?> Baru</span>
                        <?php endif; ?>
                    </a>
                    
                    <div class="px-4 text-white-50 small fw-bold mb-2 mt-4">DATA MASTER</div>
                    <a href="<?= Url::to(['/kategori/index']) ?>" class="<?= $currentController == 'kategori' ? 'active' : '' ?>"><i class="fa fa-tags fa-fw me-2"></i> Kategori Barang</a>
                    <a href="<?= Url::to(['/lokasi/index']) ?>" class="<?= $currentController == 'lokasi' ? 'active' : '' ?>"><i class="fa fa-map-marker-alt fa-fw me-2"></i> Lokasi Ruangan</a>
                    
                    <?php if ($role === 'admin'): ?>
                        <div class="px-4 text-white-50 small fw-bold mb-2 mt-4">SISTEM</div>
                        <a href="<?= Url::to(['/user/index']) ?>" class="<?= $currentController == 'user' ? 'active' : '' ?>"><i class="fa fa-users fa-fw me-2"></i> Kelola Pengguna</a>
                    <?php endif; ?>
                    
                    <a href="<?= Url::to(['/site/pengaturan']) ?>" class="<?= $currentRoute == 'site/pengaturan' ? 'active' : '' ?>" style="margin-top: 15px;"><i class="fa fa-cog fa-fw me-2"></i> Pengaturan</a>
                </div>
            </nav>
            <div class="main-wrapper">
                <header class="topbar d-flex justify-content-between align-items-center card-glass mb-4 p-3 rounded-4">
                    <button id="sidebarToggle" class="btn btn-light shadow-sm"><i class="fa fa-bars"></i></button>
                    <div class="d-flex align-items-center gap-3">
                        
                        <div class="dropdown">
                            <button class="btn btn-light rounded-circle position-relative border-0 shadow-sm" data-bs-toggle="dropdown" style="width: 40px; height: 40px;">
                                <i class="fa fa-bell text-secondary"></i>
                                <?php if ($unreadNotifCount > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger dot-pulse" style="font-size: 0.6rem;">
                                        <?= $unreadNotifCount > 99 ? '99+' : $unreadNotifCount ?>
                                    </span>
                                <?php endif; ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2 p-0" style="width: 320px; border-radius: 12px; overflow: hidden;">
                                <li class="bg-light px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-dark">Notifikasi Baru</span>
                                    <span class="badge bg-primary rounded-pill"><?= $unreadNotifCount ?></span>
                                </li>
                                <div style="max-height: 300px; overflow-y: auto;" class="custom-scroll">
                                    <?php if (empty($recentNotifs)): ?>
                                        <li class="px-3 py-4 text-center text-muted small">Tidak ada pemberitahuan.</li>
                                    <?php else: ?>
                                        <?php foreach ($recentNotifs as $n): ?>
                                            <li>
                                                <a class="dropdown-item py-2 px-3 <?= $n->is_read == 0 ? 'bg-warning bg-opacity-10 fw-bold border-start border-4 border-warning' : '' ?>" href="<?= Url::to(['/notifikasi/read', 'id' => $n->id]) ?>" style="white-space: normal;">
                                                    <div class="d-flex align-items-start">
                                                        <i class="fa fa-circle text-warning mt-2 me-2" style="font-size: 8px; <?= $n->is_read == 1 ? 'opacity:0;' : '' ?>"></i>
                                                        <div>
                                                            <div class="text-dark small lh-sm mb-1"><?= Html::encode($n->judul) ?></div>
                                                            <small class="text-muted" style="font-size: 0.7rem;"><?= Yii::$app->formatter->asRelativeTime($n->created_at) ?></small>
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <li class="text-center border-top">
                                    <a href="<?= Url::to(['/notifikasi/index']) ?>" class="dropdown-item py-2 text-primary fw-bold small">Lihat Semua Notifikasi</a>
                                </li>
                            </ul>
                        </div>

                        <div class="dropdown">
                            <button class="btn btn-light fw-bold dropdown-toggle rounded-pill px-3 shadow-sm border" data-bs-toggle="dropdown"><i class="fa fa-user-circle me-1 text-primary"></i> <?= Html::encode($nipUser) ?></button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2" style="border-radius: 12px;">
                                <li><span class="dropdown-item-text text-muted small">Halo, <?= Html::encode($namaUser) ?></span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><?= Html::a('<i class="fa fa-cog me-2 text-primary"></i> Pengaturan', ['/site/pengaturan'], ['class' => 'dropdown-item fw-bold']) ?></li>
                                <li><?= Html::a('<i class="fa fa-sign-out-alt me-2 text-danger"></i> Keluar', ['/site/logout'], ['class' => 'dropdown-item fw-bold text-danger', 'data-method' => 'post']) ?></li>
                            </ul>
                        </div>
                    </div>
                </header>
                <main role="main" class="pb-5">
                    <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs'] ?? [], 'options' => ['class' => 'breadcrumb bg-transparent p-0 mb-4 fw-bold']]) ?>
                    <?= $content ?>
                </main>
            </div>
        </div>

    <?php else: ?>
        <nav class="navbar navbar-expand-lg fixed-top shadow-sm navbar-custom">
            <div class="container">
                <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="<?= Url::to(['/site/index']) ?>">
                    <img src="<?= Yii::getAlias('@web/images/logo-rsj.png') ?>" alt="Logo RSJ" style="height: 38px; width: auto;" class="me-2 rounded bg-white p-1 shadow-sm">
                    <div class="lh-1">
                        <div class="text-warning">HELPDESK</div>
                        <small class="text-white-50" style="font-size:0.7rem;">RSJ TAMPAN</small>
                    </div>
                </a>

                <button class="navbar-toggler border-0 text-white position-relative" type="button" data-bs-toggle="collapse" data-bs-target="#topNavMenu">
                    <i class="fa fa-ellipsis-v fs-3"></i>
                    <?php if ($unreadNotifCount > 0 || $tiketMenunggu > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle dot-pulse"></span>
                    <?php endif; ?>
                </button>

                <div class="collapse navbar-collapse justify-content-center" id="topNavMenu">
                    <ul class="navbar-nav gap-2 mt-3 mt-lg-0 text-center text-lg-start d-none d-lg-flex">
                        <li class="nav-item">
                            <a class="nav-link text-white px-3 rounded <?= $currentRoute == 'site/index' ? 'bg-white bg-opacity-25 fw-bold' : '' ?>" href="<?= Url::to(['/site/index']) ?>">
                                <i class="fa fa-home me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item position-relative">
                            <a class="nav-link text-white px-3 rounded <?= $currentController == 'laporan' ? 'bg-white bg-opacity-25 fw-bold' : '' ?>" href="<?= Url::to(['/laporan/index']) ?>">
                                <i class="fa <?= $role === 'teknisi' ? 'fa-envelope-open-text' : 'fa-ticket-alt' ?> me-1"></i> 
                                <?= $role === 'teknisi' ? 'Tugas Masuk' : 'Riwayat Laporan' ?>
                                
                                <?php if ($role === 'teknisi' && $tiketMenunggu > 0): ?>
                                    <span class="badge bg-danger rounded-pill ms-1 dot-pulse"><?= $tiketMenunggu ?> Baru</span>
                                <?php endif; ?>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="d-none d-lg-flex align-items-center ms-auto gap-3">
                    
                    <div class="dropdown">
                        <button class="btn btn-outline-light rounded-circle position-relative border-0" data-bs-toggle="dropdown" style="width: 40px; height: 40px;">
                            <i class="fa fa-bell text-white"></i>
                            <?php if ($unreadNotifCount > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger dot-pulse" style="font-size: 0.6rem;">
                                    <?= $unreadNotifCount > 99 ? '99+' : $unreadNotifCount ?>
                                </span>
                            <?php endif; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2 p-0" style="width: 320px; border-radius: 12px; overflow: hidden;">
                            <li class="bg-light px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dark">Notifikasi Baru</span>
                                <span class="badge bg-primary rounded-pill"><?= $unreadNotifCount ?></span>
                            </li>
                            <div style="max-height: 300px; overflow-y: auto;" class="custom-scroll">
                                <?php if (empty($recentNotifs)): ?>
                                    <li class="px-3 py-4 text-center text-muted small">Tidak ada pemberitahuan.</li>
                                <?php else: ?>
                                    <?php foreach ($recentNotifs as $n): ?>
                                        <li>
                                            <a class="dropdown-item py-2 px-3 <?= $n->is_read == 0 ? 'bg-warning bg-opacity-10 fw-bold border-start border-4 border-warning' : '' ?>" href="<?= Url::to(['/notifikasi/read', 'id' => $n->id]) ?>" style="white-space: normal;">
                                                <div class="d-flex align-items-start">
                                                    <i class="fa fa-circle text-warning mt-2 me-2" style="font-size: 8px; <?= $n->is_read == 1 ? 'opacity:0;' : '' ?>"></i>
                                                    <div>
                                                        <div class="text-dark small lh-sm mb-1"><?= Html::encode($n->judul) ?></div>
                                                        <small class="text-muted" style="font-size: 0.7rem;"><?= Yii::$app->formatter->asRelativeTime($n->created_at) ?></small>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <li class="text-center border-top">
                                <a href="<?= Url::to(['/notifikasi/index']) ?>" class="dropdown-item py-2 text-primary fw-bold small">Lihat Semua Notifikasi</a>
                            </li>
                        </ul>
                    </div>

                    <div class="dropdown">
                        <button class="btn btn-outline-light rounded-pill px-3 fw-bold dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-user-circle me-1"></i> <?= Html::encode($namaUser) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end mt-2 shadow-sm border-0" style="border-radius: 12px;">
                            <li><span class="dropdown-item-text text-muted small text-uppercase">ROLE: <?= Html::encode($role) ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><?= Html::a('<i class="fa fa-cog me-2 text-primary"></i> Pengaturan', ['/site/pengaturan'], ['class' => 'dropdown-item fw-bold']) ?></li>
                            <li><?= Html::a('<i class="fa fa-sign-out-alt me-2 text-danger"></i> Keluar', ['/site/logout'], ['class' => 'dropdown-item fw-bold text-danger', 'data-method' => 'post']) ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        
        <div class="container flex-grow-1" style="padding-top: 100px; margin-top: 20px;">
            <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs'] ?? [], 'options' => ['class' => 'breadcrumb bg-transparent p-0 mb-4 fw-bold']]) ?>
            <main role="main" class="pb-5"><?= $content ?></main>
        </div>
    <?php endif; ?>

    <?php if (!$isGuest): ?>
    <div class="mobile-bottom-nav d-md-none">
        <a href="<?= Url::to(['/site/index']) ?>" class="nav-item <?= $currentRoute == 'site/index' ? 'active' : '' ?>">
            <i class="fa fa-home"></i> Beranda
        </a>
        
        <a href="<?= Url::to(['/laporan/index']) ?>" class="nav-item position-relative <?= $currentController == 'laporan' ? 'active' : '' ?>">
            <i class="fa fa-ticket-alt"></i> Tiket
            <?php if (in_array($role, ['teknisi', 'admin']) && $tiketMenunggu > 0): ?>
                <span class="position-absolute translate-middle p-1 bg-danger border border-light rounded-circle dot-pulse" style="top: 15px; right: 20%;"></span>
            <?php endif; ?>
        </a>
        
        <a href="<?= Url::to(['/notifikasi/index']) ?>" class="nav-item position-relative <?= $currentController == 'notifikasi' ? 'active' : '' ?>">
            <i class="fa fa-bell"></i> Notifikasi
            <?php if ($unreadNotifCount > 0): ?>
                <span class="position-absolute translate-middle p-1 bg-danger border border-light rounded-circle dot-pulse" style="top: 15px; right: 20%;"></span>
            <?php endif; ?>
        </a>
        
        <?php if ($role === 'admin' || $role === 'kepala bagian' || $role === 'kepala_bagian'): ?>
        <a href="<?= Url::to(['/kategori/index']) ?>" class="nav-item <?= $currentController == 'kategori' || $currentController == 'lokasi' ? 'active' : '' ?>">
            <i class="fa fa-database"></i> Master
        </a>
        <?php endif; ?>
        
        <a href="<?= Url::to(['/site/pengaturan']) ?>" class="nav-item <?= $currentRoute == 'site/pengaturan' ? 'active' : '' ?>">
            <i class="fa fa-cog"></i> Setelan
        </a>
    </div>
    <?php endif; ?>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const bodyEl = document.body;
            
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarClose = document.getElementById('sidebarClose');
            const overlay = document.getElementById('sidebarOverlay');
            if (sidebarToggle) sidebarToggle.addEventListener('click', () => bodyEl.classList.toggle('sidebar-hidden'));
            if (sidebarClose) sidebarClose.addEventListener('click', () => bodyEl.classList.add('sidebar-hidden'));
            if (overlay) overlay.addEventListener('click', () => bodyEl.classList.add('sidebar-hidden'));

            const Toast = Swal.mixin({
                toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true,
                background: bodyEl.classList.contains('dark-mode') ? '#2d3748' : '#ffffff',
                color: bodyEl.classList.contains('dark-mode') ? '#f7fafc' : '#2d3748',
                didOpen: (t) => { t.onmouseenter = Swal.stopTimer; t.onmouseleave = Swal.resumeTimer; }
            });
            
            <?php if (Yii::$app->session->hasFlash('success')): ?>
                Toast.fire({ icon: 'success', title: '<?= Yii::$app->session->getFlash('success') ?>' });
            <?php endif; ?>
            
            <?php if (Yii::$app->session->hasFlash('error')): ?>
                Swal.fire({ icon: 'error', title: 'Gagal', text: '<?= Yii::$app->session->getFlash('error') ?>' });
            <?php endif; ?>
        });

        $(document).on('beforeSubmit', 'form', function () {
            Swal.fire({
                title: 'Menyimpan Data...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            return true;
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>