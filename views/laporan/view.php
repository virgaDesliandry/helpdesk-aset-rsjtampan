<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Laporan $model */

$this->title = 'Detail Laporan: ' . $model->nama_barang;
$this->params['breadcrumbs'][] = ['label' => 'Data Tiket Laporan', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Detail';

// Logika Pergerakan Timeline
$status = strtolower($model->status ?? 'pending');
$progressWidth = ($status == 'selesai') ? '100%' : (($status == 'proses') ? '50%' : '15%');
$step1Class = 'active'; 
$step2Class = ($status == 'proses' || $status == 'selesai') ? 'active-process' : ''; 
$step3Class = ($status == 'selesai') ? 'active' : (($status == 'ditolak') ? 'active-reject' : ''); 

// Deteksi Role
$role = strtolower(Yii::$app->user->identity->role ?? '');
?>

<div class="laporan-view mt-3">

    <div class="card-luxury p-4 rounded-4 shadow-sm bg-white border-0 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="m-0 fw-bold text-dark">
                <i class="fa fa-ticket-alt text-primary me-2"></i> Tiket: #<?= str_pad($model->id, 5, '0', STR_PAD_LEFT) ?>
            </h4>
            <div class="d-flex gap-2">
                <?= Html::a('<i class="fa fa-arrow-left me-1"></i> Kembali', ['index'], ['class' => 'btn btn-light rounded-pill px-4 fw-bold']) ?>
                
                <?php if ($role !== 'pegawai'): ?>
                    <?= Html::a('<i class="fa fa-edit me-1"></i> Update Status', ['update', 'id' => $model->id], ['class' => 'btn btn-primary rounded-pill px-4 fw-bold shadow-sm']) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card-luxury p-4 rounded-4 shadow-sm bg-white border-0 mb-4">
        <div class="timeline-wrapper">
            <div class="timeline-progress-bg"></div>
            <div class="timeline-progress-fill" style="width: <?= $progressWidth ?>;"></div>
            
            <div class="timeline-step <?= $step1Class ?>">
                <div class="step-icon <?= $step1Class ?>"><i class="fa fa-paper-plane"></i></div>
                <div class="step-title">Dilaporkan</div>
                <div class="step-date"><?= date('d M Y', strtotime($model->tanggal_lapor)) ?></div>
            </div>
            
            <div class="timeline-step <?= $step2Class ?>">
                <div class="step-icon <?= $step2Class ?>"><i class="fa fa-tools"></i></div>
                <div class="step-title">Diproses</div>
            </div>
            
            <div class="timeline-step <?= $step3Class ?>">
                <div class="step-icon <?= $step3Class ?>"><i class="<?= $status == 'ditolak' ? 'fa fa-times' : 'fa fa-check' ?>"></i></div>
                <div class="step-title"><?= ucfirst($status) ?></div>
            </div>
        </div>
    </div>

    <div class="card-luxury p-4 rounded-4 shadow-sm bg-white border-0 mb-4">
        <h5 class="fw-bold text-dark mb-3"><i class="fa fa-info-circle text-primary me-2"></i> Informasi Perangkat</h5>
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-hover align-middle'],
            'attributes' => [
                [
                    'attribute' => 'nama_barang',
                    'label' => 'Nama Perangkat',
                    'contentOptions' => ['class' => 'fw-bold'],
                ],
                'keluhan:ntext',
                [
                    'label' => 'Lokasi Ruangan',
                    'value' => $model->lokasi->nama_lokasi ?? 'Tidak diketahui',
                ],
                [
                    'label' => 'Pelapor',
                    'value' => $model->user->nama_lengkap ?? 'Anonim',
                ],
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $colors = ['Pending' => 'danger', 'Proses' => 'warning', 'Selesai' => 'success'];
                        $color = $colors[$model->status] ?? 'secondary';
                        return '<span class="badge bg-'.$color.' rounded-pill px-3">'.$model->status.'</span>';
                    }
                ],
            ],
        ]) ?>
    </div>

    <?php if (!empty($model->foto_bukti)): ?>
    <div class="card-luxury p-4 rounded-4 shadow-sm bg-white border-0">
        <h6 class="fw-bold text-muted mb-3"><i class="fa fa-camera text-primary me-2"></i> Lampiran Foto Bukti</h6>
        <div class="p-2 border rounded">
            <?= Html::img(Yii::getAlias('@web/uploads/') . $model->foto_bukti, ['class' => 'img-fluid rounded', 'style' => 'max-height: 400px;']) ?>
        </div>
    </div>
    <?php endif; ?>
</div>