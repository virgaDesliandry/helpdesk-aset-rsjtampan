<?php
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Beri Penilaian Kinerja Teknisi';
$this->params['breadcrumbs'][] = ['label' => 'Tiket Laporan', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="laporan-rating card-luxury p-4 rounded-4 shadow-sm bg-white mt-3" style="max-width: 600px; margin: 0 auto;">
    
    <div class="text-center mb-4">
        <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex justify-content-center align-items-center mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
            <i class="fa fa-star"></i>
        </div>
        <h4 class="fw-bold text-dark">Penilaian Layanan IT</h4>
        <p class="text-muted small">Bagaimana kinerja Teknisi <b><?= Html::encode($model->teknisi->nama_lengkap ?? '-') ?></b> dalam menangani perangkat <b><?= Html::encode($model->nama_barang) ?></b> Anda?</p>
    </div>

    <?php $form = ActiveForm::begin([
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'fw-bold text-muted mb-2 small text-uppercase', 'style' => 'letter-spacing: 1px;'],
            'inputOptions' => ['class' => 'form-control form-control-lg bg-light border-0 shadow-none'],
            'errorOptions' => ['class' => 'invalid-feedback fw-bold d-block'],
        ],
    ]); ?>

    <?= $form->field($model, 'rating')->dropDownList([
        5 => '⭐⭐⭐⭐⭐ (5) - Sangat Memuaskan / Sempurna',
        4 => '⭐⭐⭐⭐ (4) - Baik / Sesuai Harapan',
        3 => '⭐⭐⭐ (3) - Cukup / Standar',
        2 => '⭐⭐ (2) - Kurang Memuaskan',
        1 => '⭐ (1) - Sangat Buruk / Kecewa',
    ], ['prompt' => '- Pilih Penilaian Anda -', 'class' => 'form-select form-control-lg fw-bold text-warning', 'required' => true]) ?>

    <?= $form->field($model, 'feedback')->textarea([
        'rows' => 4, 
        'placeholder' => 'Ceritakan pengalaman Anda (cepat, ramah, atau perangkat masih bermasalah?)...'
    ])->label('Ulasan Tambahan (Opsional)') ?>

    <div class="form-group mt-4 pt-3 border-top d-flex justify-content-between">
        <?= Html::a('<i class="fa fa-arrow-left me-2"></i> Batal', ['index'], ['class' => 'btn btn-light px-4 fw-bold text-muted']) ?>
        <?= Html::submitButton('<i class="fa fa-paper-plane me-2"></i> Kirim Penilaian', ['class' => 'btn btn-warning px-5 shadow-sm fw-bold text-dark']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>