<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\models\Kategori $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="kategori-form card-luxury">

    <?php $form = ActiveForm::begin([
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'fw-bold text-muted mb-2 small text-uppercase', 'style' => 'letter-spacing: 1px;'],
            'inputOptions' => ['class' => 'form-control form-control-lg'],
            'errorOptions' => ['class' => 'invalid-feedback fw-bold d-block'],
        ],
    ]); ?>

    <div class="row">
        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'nama_kategori')->textInput([
                'maxlength' => true, 
                'placeholder' => 'Ketik nama kategori perangkat...'
            ]) ?>
        </div>
    </div>

    <div class="form-group mt-4 pt-3 border-top bg-light p-3 rounded d-flex gap-2" style="background-color: rgba(0,0,0,0.02) !important;">
        <?= Html::submitButton('<i class="fa fa-save me-2"></i> Simpan Data', ['class' => 'btn btn-emerald px-4 shadow-sm']) ?>
        <?= Html::a('<i class="fa fa-arrow-left me-2"></i> Kembali', ['index'], ['class' => 'btn btn-light border px-4 shadow-sm']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>