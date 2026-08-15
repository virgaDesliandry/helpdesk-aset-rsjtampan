<?php

use app\models\Laporan;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\LaporanSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Data Tiket Laporan';
$this->params['breadcrumbs'][] = $this->title;

// Deteksi Role
$role = strtolower(Yii::$app->user->identity->role ?? '');
$isPegawai = in_array($role, ['pegawai', 'pelapor']);
$isAdmin = ($role === 'admin');
$isKepalaBagian = in_array($role, ['kepala bagian', 'kepala_bagian']);
$isTeknisi = ($role === 'teknisi');
?>

<div class="laporan-index card-luxury p-4 rounded-4 shadow-sm bg-white mt-3">

    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h4 class="fw-bold m-0 text-dark"><i class="fa fa-ticket-alt text-primary me-2"></i> <?= Html::encode($this->title) ?></h4>
            <small class="text-muted">Kelola dan pantau status perbaikan perangkat IT RSJ Tampan</small>
        </div>
        
        <div class="d-flex gap-2">
            <?php if ($isPegawai): ?>
                <?= Html::a('<i class="fa fa-plus me-1"></i> Buat Laporan Baru', ['create'], ['class' => 'btn btn-emerald rounded-pill px-4 py-2 fw-bold shadow-sm hover-lift']) ?>
            <?php endif; ?>

            <?php if ($isAdmin || $isKepalaBagian): ?>
                <?= Html::a('<i class="fa fa-file-pdf me-1"></i> Download PDF', ['cetak-pdf'], [
                    'class' => 'btn btn-danger rounded-pill px-4 py-2 fw-bold shadow-sm hover-lift', 
                    'target' => '_blank' 
                ]) ?>
            <?php endif; ?>
        </div>
    </div>

    <?php Pjax::begin(['id' => 'pjax-laporan-grid']); ?>

    <?= $this->render('_search', ['model' => $searchModel]); ?>

    <div class="table-responsive custom-scrollbar pb-3">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover align-middle custom-grid'],
            'layout' => "{items}\n<div class='d-flex justify-content-between align-items-center mt-4 px-2'>{summary}\n{pager}</div>",
            'columns' => [
                [
                    'class' => 'yii\grid\SerialColumn',
                    'headerOptions' => ['style' => 'width: 50px; text-align: center; border-top-left-radius: 10px;'],
                    'contentOptions' => ['class' => 'text-center fw-bold text-muted bg-light'],
                ],
                [
                    'attribute' => 'tanggal_lapor',
                    'label' => 'Waktu Lapor',
                    'format' => 'datetime',
                    'contentOptions' => ['class' => 'small fw-bold text-secondary'],
                ],
                [
                    'attribute' => 'nama_barang',
                    'label' => 'Detail Perangkat & Keluhan',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $keluhanPendek = strlen($model->keluhan) > 60 ? substr($model->keluhan, 0, 60) . '...' : $model->keluhan;
                        return '<div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 40px; height: 40px;">
                                        <i class="fa fa-desktop"></i>
                                    </div>
                                    <div>
                                        <span class="fw-bold text-dark d-block" style="font-size: 1.05rem;">' . Html::encode($model->nama_barang) . '</span>
                                        <span class="text-muted small">' . Html::encode($keluhanPendek) . '</span>
                                    </div>
                                </div>';
                    },
                ],
                [
                    'attribute' => 'id_lokasi',
                    'label' => 'Ruangan',
                    'value' => function ($model) {
                        return $model->lokasi ? $model->lokasi->nama_lokasi : 'Tidak Diketahui';
                    },
                    'contentOptions' => ['class' => 'fw-bold text-primary small'],
                ],
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'contentOptions' => ['class' => 'text-center'],
                    'value' => function ($model) {
                        if ($model->status === 'Pending') return '<span class="badge bg-danger rounded-pill px-3 py-2 shadow-sm w-100"><i class="fa fa-clock me-1"></i> Pending</span>';
                        if ($model->status === 'Proses') return '<span class="badge bg-warning text-dark rounded-pill px-3 py-2 shadow-sm w-100"><i class="fa fa-tools me-1"></i> Proses</span>';
                        return '<span class="badge bg-success rounded-pill px-3 py-2 shadow-sm w-100"><i class="fa fa-check-circle me-1"></i> Selesai</span>';
                    },
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'header' => 'Aksi',
                    'contentOptions' => ['class' => 'text-center d-flex justify-content-center gap-1'],
                    'template' => '{view} {terima} {tolak} {update} {rating} {delete}', // Template Aksi Ditambahkan Terima/Tolak
                    'buttons' => [
                        'view' => function ($url) {
                            return Html::a('<i class="fa fa-eye"></i>', $url, ['class' => 'btn btn-sm btn-info text-white rounded-circle shadow-sm', 'style' => 'width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;', 'title' => 'Lihat']);
                        },
                        
                        // TOMBOL TERIMA DAN TOLAK UNTUK TEKNISI (Hanya Muncul jika teknisi belum isi catatan dan status Proses)
                        'terima' => function ($url, $model) use ($isTeknisi) {
                            if ($isTeknisi && $model->status === 'Proses' && empty($model->catatan_perbaikan) && $model->id_teknisi == Yii::$app->user->id) {
                                return Html::a('<i class="fa fa-check"></i>', ['terima', 'id' => $model->id], [
                                    'class' => 'btn btn-sm btn-success rounded-circle shadow-sm', 
                                    'style' => 'width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;',
                                    'title' => 'Terima Tugas'
                                ]);
                            }
                            return '';
                        },
                        'tolak' => function ($url, $model) use ($isTeknisi) {
                            if ($isTeknisi && $model->status === 'Proses' && empty($model->catatan_perbaikan) && $model->id_teknisi == Yii::$app->user->id) {
                                return Html::a('<i class="fa fa-times"></i>', ['tolak', 'id' => $model->id], [
                                    'class' => 'btn btn-sm btn-danger rounded-circle shadow-sm', 
                                    'style' => 'width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;',
                                    'title' => 'Tolak Tugas',
                                    'data-confirm' => 'Yakin menolak tugas ini? Laporan akan dikembalikan ke Admin.'
                                ]);
                            }
                            return '';
                        },

                        'update' => function ($url, $model) use ($isPegawai, $isAdmin, $isKepalaBagian, $isTeknisi) {
                            if ($isPegawai) return ''; 
                            
                            // Admin Kerahkan Teknisi
                            if ($isAdmin && $model->status === 'Pending') {
                                return Html::a('<i class="fa fa-user-plus"></i>', $url, [
                                    'class' => 'btn btn-sm btn-warning text-dark rounded-circle shadow-sm', 
                                    'style' => 'width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;', 
                                    'title' => 'Kerahkan Teknisi', 
                                    'data-pjax' => '0'
                                ]);
                            }
                            // Teknisi Kerjakan Laporan yg sudah diterima
                            if ($isTeknisi && $model->status === 'Proses' && !empty($model->catatan_perbaikan)) {
                                return Html::a('<i class="fa fa-edit"></i>', $url, [
                                    'class' => 'btn btn-sm btn-primary text-white rounded-circle shadow-sm', 
                                    'style' => 'width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;', 
                                    'title' => 'Kerjakan Laporan', 
                                    'data-pjax' => '0'
                                ]);
                            }
                            return '';
                        },
                        
                        'rating' => function ($url, $model) use ($isPegawai) {
                            if ($isPegawai && $model->status === 'Selesai' && empty($model->rating)) {
                                return Html::a('<i class="fa fa-star"></i>', ['rating', 'id' => $model->id], [
                                    'class' => 'btn btn-sm btn-warning text-dark rounded-circle shadow-sm dot-pulse', 
                                    'style' => 'width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;', 
                                    'title' => 'Beri Penilaian Teknisi', 
                                    'data-pjax' => '0'
                                ]);
                            }
                            return '';
                        },
                        
                        'delete' => function ($url, $model) use ($isAdmin) {
                            if (!$isAdmin) return '';
                            return Html::a('<i class="fa fa-trash"></i>', $url, [
                                'class' => 'btn btn-sm btn-danger text-white rounded-circle shadow-sm', 
                                'style' => 'width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;', 
                                'title' => 'Hapus',
                                'data' => ['confirm' => 'Yakin hapus data ini?', 'method' => 'post']
                            ]);
                        },
                    ],
                ],
            ],
        ]); ?>
    </div>

    <?php Pjax::end(); ?>

</div>