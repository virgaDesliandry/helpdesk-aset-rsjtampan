<?php
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;
use app\models\User;

$isNew = $model->isNewRecord;
$userLogin = Yii::$app->user->identity;
$role = strtolower($userLogin->role ?? '');
?>

<div class="laporan-form card-luxury p-4 rounded-4 shadow-sm bg-white mt-3">

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'fw-bold text-muted mb-2 small text-uppercase'],
            'inputOptions' => ['class' => 'form-control form-control-lg bg-light border-0 shadow-none'],
        ],
    ]); ?>

    <?php if ($isNew): ?>
        <div class="alert border-0 shadow-sm mb-4" style="background-color: rgba(6, 95, 58, 0.08); color: var(--primary-dark);">
            <i class="fa fa-map-marker-alt me-2 text-warning"></i> Laporan tercatat otomatis di lokasi: <strong><?= Html::encode($userLogin->lokasi->nama_lokasi ?? '-') ?></strong>
        </div>
        <?= $form->field($model, 'nama_barang')->dropDownList([
            'Hardware' => ['PC Desktop' => 'PC', 'Laptop' => 'Laptop', 'Printer' => 'Printer', 'Lainnya' => 'Lainnya'],
            'Jaringan' => ['Internet/WiFi' => 'Internet/WiFi', 'Kabel LAN' => 'Kabel LAN'],
            'Software' => ['SIMRS' => 'SIMRS', 'Windows/Office' => 'Windows/Office'],
        ], ['prompt' => '- Pilih Perangkat -', 'class' => 'form-select bg-light border-0']) ?>
        <?= $form->field($model, 'keluhan')->textarea(['rows' => 4]) ?>
        <?= $form->field($model, 'foto_bukti')->fileInput() ?>

    <?php else: ?>
        <div class="p-4 bg-light rounded mb-4 border-start border-4 border-warning shadow-sm">
            <h6 class="text-muted fw-bold small text-uppercase mb-2">Detail Laporan Masuk</h6>
            <p class="text-dark mb-1 fw-bold fs-5"><i class="fa fa-desktop me-2 text-primary"></i> <?= Html::encode($model->nama_barang ?? 'Perangkat Tidak Diketahui') ?></p>
            <p class="text-muted small mb-0 ms-4"><i class="fa fa-quote-left me-1 opacity-50"></i> <?= Html::encode($model->keluhan) ?></p>
            <span class="badge bg-secondary mt-2 ms-4"><?= $model->status ?></span>
        </div>

        <?php if ($role === 'admin'): ?>
            <div class="alert alert-info">Pilih teknisi di bawah ini. Status akan otomatis berubah menjadi <b>Proses</b> dan notifikasi akan dikirimkan ke Teknisi terkait.</div>
            <?= $form->field($model, 'id_teknisi')->dropDownList(
                ArrayHelper::map(User::find()->where(['role' => 'teknisi'])->all(), 'id', 'nama_lengkap'),
                ['prompt' => '- Pilih Teknisi untuk Ditugaskan -', 'class' => 'form-select form-control-lg border-primary']
            )->label('Kerahkan Teknisi') ?>
        <?php endif; ?>

        <?php if ($role === 'teknisi'): ?>
            <?= $form->field($model, 'catatan_perbaikan')->textarea([
                'rows' => 4, 
                'placeholder' => 'Tuliskan tindakan perbaikan yang telah Anda lakukan di sini...'
            ]) ?>
        <?php endif; ?>

    <?php endif; ?>

    <div class="form-group mt-4 pt-3 border-top d-flex justify-content-between">
        <?= Html::a('<i class="fa fa-arrow-left me-2"></i> Kembali', ['index'], ['class' => 'btn btn-light px-4 fw-bold text-muted']) ?>
        
        <div class="d-flex gap-2">
            <?php if (!$isNew && $role === 'teknisi'): ?>
                <?= Html::submitButton('<i class="fa fa-save me-2"></i> Simpan Draft', ['class' => 'btn btn-warning px-4 shadow-sm fw-bold text-dark']) ?>
                <?= Html::submitButton('<i class="fa fa-check-double me-2"></i> Selesaikan Laporan', ['class' => 'btn btn-success px-4 shadow-sm fw-bold', 'name' => 'selesaikan', 'data-confirm' => 'Laporan akan ditutup. Lanjutkan?']) ?>
            <?php else: ?>
                <?= Html::submitButton('<i class="fa fa-paper-plane me-2"></i> ' . ($isNew ? 'Kirim Laporan' : 'Simpan Tugas'), ['class' => 'btn btn-emerald px-5 shadow-sm fw-bold']) ?>
            <?php endif; ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>