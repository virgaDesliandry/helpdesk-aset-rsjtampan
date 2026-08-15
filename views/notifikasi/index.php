<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Pusat Notifikasi';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="notifikasi-index">
    <div class="card-luxury border-0 shadow-sm rounded-4">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
            <h4 class="fw-bold m-0 text-dark"><i class="fa fa-bell text-warning me-2"></i> Riwayat Pemberitahuan</h4>
            <?= Html::a('<i class="fa fa-check-double me-1"></i> Tandai Semua Dibaca', ['read-all'], ['class' => 'btn btn-light text-primary btn-sm rounded-pill px-3 fw-bold']) ?>
        </div>

        <div class="list-group list-group-flush">
            <?php if (empty($notifikasi)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fa fa-bell-slash fa-3x mb-3 opacity-25"></i>
                    <h5>Belum ada notifikasi</h5>
                    <p>Anda belum memiliki aktivitas yang memicu pemberitahuan.</p>
                </div>
            <?php else: ?>
                <?php foreach ($notifikasi as $n): ?>
                    <?php 
                        $isUnread = $n->is_read == 0;
                        $bgClass = $isUnread ? 'bg-light border-start border-4 border-warning' : '';
                        $textClass = $isUnread ? 'fw-bold text-dark' : 'text-muted';
                        $iconColor = $isUnread ? 'text-warning' : 'text-secondary';
                    ?>
                    <a href="<?= Url::to(['read', 'id' => $n->id]) ?>" class="list-group-item list-group-item-action py-3 px-4 <?= $bgClass ?> hover-lift mb-2 rounded-3" style="border: 1px solid var(--border);">
                        <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                            <h6 class="mb-0 <?= $textClass ?>"><i class="fa fa-circle me-2 <?= $iconColor ?>" style="font-size: 8px; vertical-align: middle;"></i> <?= Html::encode($n->judul) ?></h6>
                            <small class="text-muted"><i class="fa fa-clock me-1"></i> <?= Yii::$app->formatter->asRelativeTime($n->created_at) ?></small>
                        </div>
                        <p class="mb-0 ms-3 ps-1 small <?= $isUnread ? 'text-dark' : 'text-muted' ?>">
                            <?= Html::encode($n->pesan) ?>
                        </p>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>