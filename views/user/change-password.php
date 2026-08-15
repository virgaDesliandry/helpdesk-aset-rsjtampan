<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Ganti Password: ' . $model->nama_lengkap;
$this->params['breadcrumbs'][] = ['label' => 'Kelola Pengguna', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Ganti Password';
?>

<div class="user-change-password card-luxury p-4 rounded-4 shadow-sm bg-white mt-3" style="max-width: 500px; margin: 0 auto;">
    
    <div class="text-center mb-4">
        <div class="bg-dark bg-opacity-10 text-dark rounded-circle d-inline-flex justify-content-center align-items-center mb-3" style="width: 70px; height: 70px; font-size: 1.8rem;">
            <i class="fa fa-key"></i>
        </div>
        <h5 class="fw-bold text-dark">Ganti Password</h5>
        <p class="text-muted small">Atur ulang kata sandi untuk akun <b><?= Html::encode($model->nip) ?></b></p>
    </div>

    <?php $form = ActiveForm::begin([
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'fw-bold text-muted mb-2 small text-uppercase', 'style' => 'letter-spacing: 1px;'],
            'inputOptions' => ['class' => 'form-control form-control-lg bg-light border-0 shadow-none'],
            'errorOptions' => ['class' => 'invalid-feedback fw-bold d-block'],
        ],
    ]); ?>

    <?= $form->field($model, 'password')->passwordInput([
        'placeholder' => 'Ketik password baru di sini...',
        'required' => true,
        'value' => '' 
    ])->label('Password Baru') ?>

    <div class="form-group mt-4 pt-3 border-top d-flex justify-content-between">
        <?= Html::a('<i class="fa fa-arrow-left me-2"></i> Batal', ['index'], ['class' => 'btn btn-light px-4 fw-bold text-muted']) ?>
        <?= Html::submitButton('<i class="fa fa-save me-2"></i> Simpan Password', ['class' => 'btn btn-dark px-4 shadow-sm fw-bold']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>