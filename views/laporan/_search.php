<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\models\LaporanSearch $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="laporan-search bg-white p-3 mb-4 rounded-pill shadow-sm border" style="border-color: rgba(0,0,0,0.05) !important;">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1, 
            'class' => 'row g-2 align-items-center m-0'
        ],
    ]); ?>

    <div class="col-md-4">
        <div class="input-group">
            <span class="input-group-text bg-transparent border-0 text-muted ps-3"><i class="fa fa-desktop"></i></span>
            <?= $form->field($model, 'nama_barang', [
                'template' => '{input}',
                'options' => ['class' => 'mb-0 flex-grow-1']
            ])->textInput(['placeholder' => 'Cari nama perangkat...', 'class' => 'form-control bg-transparent border-0 shadow-none fw-bold']) ?>
        </div>
    </div>

    <div class="col-md-4 border-start border-end">
        <div class="input-group">
            <span class="input-group-text bg-transparent border-0 text-muted ps-3"><i class="fa fa-keyboard"></i></span>
            <?= $form->field($model, 'keluhan', [
                'template' => '{input}',
                'options' => ['class' => 'mb-0 flex-grow-1']
            ])->textInput(['placeholder' => 'Kata kunci keluhan...', 'class' => 'form-control bg-transparent border-0 shadow-none']) ?>
        </div>
    </div>

    <div class="col-md-2 border-end">
        <?= $form->field($model, 'status', [
            'template' => '{input}',
            'options' => ['class' => 'mb-0']
        ])->dropDownList([
            'Pending' => 'Pending',
            'Proses' => 'Proses',
            'Selesai' => 'Selesai',
        ], ['prompt' => '- Semua Status -', 'class' => 'form-select bg-transparent border-0 shadow-none text-center fw-bold text-primary']) ?>
    </div>

    <div class="col-md-2 d-flex gap-2 justify-content-end pe-2">
        <?= Html::submitButton('<i class="fa fa-search me-1"></i> Cari', ['class' => 'btn btn-primary rounded-pill px-4 shadow-sm fw-bold w-100']) ?>
        <?= Html::a('<i class="fa fa-undo"></i>', ['index'], ['class' => 'btn btn-light rounded-circle shadow-sm border text-muted', 'title' => 'Reset Pencarian']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>