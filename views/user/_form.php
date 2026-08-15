<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;
use app\models\Lokasi;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="user-form card-luxury">

    <div class="alert alert-info border-0 shadow-sm mb-4" style="background-color: rgba(212, 175, 55, 0.1); border-left: 4px solid var(--gold) !important;">
        <i class="fa fa-user-shield text-warning me-2"></i> 
        <strong class="text-dark">Informasi Akun:</strong> Pastikan NIP valid. <?= $model->isNewRecord ? 'Password akan dienkripsi otomatis.' : 'Untuk mengubah password, gunakan tombol berikon Kunci di halaman tabel.' ?>
    </div>

    <?php $form = ActiveForm::begin([
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'fw-bold text-muted mb-2 small text-uppercase', 'style' => 'letter-spacing: 1px;'],
            'inputOptions' => ['class' => 'form-control form-control-lg'],
            'errorOptions' => ['class' => 'invalid-feedback fw-bold d-block'],
        ],
    ]); ?>

    <div class="row">
        <div class="<?= $model->isNewRecord ? 'col-md-6' : 'col-md-12' ?> mb-3">
            <?= $form->field($model, 'nip')->textInput(['maxlength' => true, 'placeholder' => 'Masukkan NIP Pegawai...']) ?>
        </div>
        
        <?php if ($model->isNewRecord): ?>
        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'password')->passwordInput([
                'maxlength' => true, 
                'placeholder' => 'Buat kata sandi awal...'
            ]) ?>
        </div>
        <?php endif; ?>
        
        <div class="col-md-12 mb-3">
            <?= $form->field($model, 'nama_lengkap')->textInput(['maxlength' => true, 'placeholder' => 'Nama lengkap beserta gelar...']) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'role')->dropDownList([
                'admin' => 'Admin',
                'kepala bagian' => 'Kepala Bagian',
                'teknisi' => 'Teknisi IT',
                'pegawai' => 'Pegawai pelapor',
            ], ['class' => 'form-select form-control-lg', 'prompt' => '- Pilih Hak Akses -']) ?>
        </div>
        
        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'id_lokasi')->dropDownList(
                ArrayHelper::map(Lokasi::find()->all(), 'id', 'nama_lokasi'),
                ['prompt' => '- Pilih Lokasi Penugasan (Khusus Pegawai) -', 'class' => 'form-select form-control-lg']
            ) ?>
        </div>
    </div>

    <div class="form-group mt-4 pt-3 border-top bg-light p-3 rounded d-flex gap-2" style="background-color: rgba(0,0,0,0.02) !important;">
        <?= Html::submitButton('<i class="fa fa-save me-2"></i> Simpan Pengguna', ['class' => 'btn btn-emerald px-4 shadow-sm']) ?>
        <?= Html::a('<i class="fa fa-arrow-left me-2"></i> Kembali', ['index'], ['class' => 'btn btn-light border px-4 shadow-sm']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>