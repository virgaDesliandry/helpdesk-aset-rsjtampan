<?php
use app\models\Lokasi;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Data Lokasi Ruangan';
$this->params['breadcrumbs'][] = $this->title;

// Deteksi jika yang login adalah admin murni
$role = strtolower(Yii::$app->user->identity->role ?? '');
$isAdmin = ($role === 'admin');
?>
<div class="lokasi-index card-luxury p-4 rounded-4 shadow-sm bg-white mt-3">

    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div><h4 class="fw-bold m-0 text-dark"><i class="fa fa-map-marker-alt text-danger me-2"></i> <?= Html::encode($this->title) ?></h4></div>
        
        <?php if ($isAdmin): ?>
            <?= Html::a('<i class="fa fa-plus me-1"></i> Tambah Lokasi', ['create'], ['class' => 'btn btn-emerald rounded-pill px-4 py-2 fw-bold shadow-sm hover-lift']) ?>
        <?php endif; ?>
    </div>

    <?php Pjax::begin(); ?>
    <div class="bg-light p-3 mb-4 rounded-pill shadow-sm border" style="border-color: rgba(0,0,0,0.05) !important;">
        <?= Html::beginForm(['index'], 'get', ['data-pjax' => 1]) ?>
            <div class="input-group">
                <span class="input-group-text bg-transparent border-0 ps-3"><i class="fa fa-search text-muted"></i></span>
                <?= Html::textInput('LokasiSearch[nama_lokasi]', Yii::$app->request->get('LokasiSearch')['nama_lokasi'] ?? '', ['class' => 'form-control bg-transparent border-0 shadow-none fw-bold', 'placeholder' => 'Cari nama ruangan...']) ?>
                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Cari</button>
            </div>
        <?= Html::endForm() ?>
    </div>

    <div class="table-responsive custom-scrollbar pb-3">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover align-middle custom-grid'],
            'layout' => "{items}\n<div class='d-flex justify-content-between align-items-center mt-4 px-2'>{summary}\n{pager}</div>",
            'columns' => [
                ['class' => 'yii\grid\SerialColumn', 'headerOptions' => ['style' => 'width: 60px; text-align: center; border-top-left-radius: 10px;'], 'contentOptions' => ['class' => 'text-center fw-bold text-muted bg-light']],
                ['attribute' => 'nama_lokasi', 'format' => 'raw', 'value' => function ($model) {
                    return '<div class="d-flex align-items-center"><div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px;"><i class="fa fa-door-open"></i></div><span class="fw-bold text-dark fs-6">' . Html::encode($model->nama_lokasi) . '</span></div>';
                }],
                ['class' => 'yii\grid\ActionColumn', 'header' => 'Aksi', 'headerOptions' => ['style' => 'width: 140px; text-align: center; border-top-right-radius: 10px;'], 'contentOptions' => ['class' => 'text-center'], 
                // PERBAIKAN: Jika bukan admin, hanya tampilkan mata (view)
                'template' => $isAdmin ? '<div class="d-flex justify-content-center gap-2">{view} {update} {delete}</div>' : '<div class="d-flex justify-content-center">{view}</div>',
                'buttons' => [
                    'view' => function($url) { return Html::a('<i class="fa fa-eye"></i>', $url, ['class' => 'btn btn-sm btn-info text-white rounded-circle shadow-sm', 'style' => 'width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;']); },
                    'update' => function($url) { return Html::a('<i class="fa fa-edit"></i>', $url, ['class' => 'btn btn-sm btn-primary text-white rounded-circle shadow-sm', 'style' => 'width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;']); },
                    'delete' => function($url) { return Html::a('<i class="fa fa-trash"></i>', $url, ['class' => 'btn btn-sm btn-danger text-white rounded-circle shadow-sm', 'style' => 'width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;', 'data-method' => 'post']); },
                ]],
            ],
        ]); ?>
    </div>
    <?php Pjax::end(); ?>
</div>