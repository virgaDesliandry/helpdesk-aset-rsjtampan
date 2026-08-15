<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Kelola Pengguna (User)';
$this->params['breadcrumbs'][] = $this->title;

// Ambil informasi user yang sedang login untuk logika akses tombol
$isAdminLogin = strtolower(Yii::$app->user->identity->role ?? '') === 'admin';
?>
<div class="user-index card-luxury">

    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <h4 class="fw-bold m-0 text-dark">
            <i class="fa fa-users text-primary me-2"></i> <?= Html::encode($this->title) ?>
        </h4>
        <?= Html::a('<i class="fa fa-user-plus me-1"></i> Tambah Pengguna', ['create'], ['class' => 'btn btn-emerald rounded-pill shadow-sm py-2 px-3 fw-bold']) ?>
    </div>

    <?= Html::beginForm(['user/index'], 'get', ['class' => 'mb-4']) ?>
        <div class="d-flex flex-column flex-md-row gap-3 align-items-md-center justify-content-between p-3 rounded-4 shadow-sm border" style="background-color: #FAFCFC;">
            
            <div class="input-group bg-white rounded-pill border overflow-hidden shadow-sm flex-grow-1" style="max-width: 450px;">
                <input type="text" name="UserSearch[globalSearch]" class="form-control border-0 shadow-none bg-transparent ps-4" placeholder="Ketik NIP atau Nama Lengkap..." value="<?= Html::encode($searchModel->globalSearch ?? '') ?>">
                <button type="submit" class="btn btn-emerald border-0 px-4" title="Klik untuk mencari">
                    <i class="fa fa-search"></i>
                </button>
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="input-group bg-white rounded-pill border overflow-hidden shadow-sm">
                    <span class="input-group-text bg-transparent border-0 text-muted ps-3"><i class="fa fa-filter text-warning"></i></span>
                    <select name="UserSearch[role]" class="form-select border-0 shadow-none bg-transparent fw-bold text-secondary pe-4" style="cursor:pointer;" onchange="this.form.submit()">
                        <option value="">🌟 Semua Hak Akses</option>
                        <option value="admin" <?= (strtolower($searchModel->role ?? '') == 'admin') ? 'selected' : '' ?>>👑 Admin</option>
                        <option value="kepala bagian" <?= (strtolower($searchModel->role ?? '') == 'kepala bagian') ? 'selected' : '' ?>>🛡️ Kepala Bagian</option>
                        <option value="teknisi" <?= (strtolower($searchModel->role ?? '') == 'teknisi') ? 'selected' : '' ?>>🔧 Teknisi</option>
                        <option value="pegawai" <?= (strtolower($searchModel->role ?? '') == 'pegawai') ? 'selected' : '' ?>>👔 Pegawai</option>
                    </select>
                </div>

                <a href="<?= Url::to(['user/index']) ?>" class="btn btn-light rounded-circle border shadow-sm text-muted d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;" title="Reset Pencarian">
                    <i class="fa fa-sync-alt"></i>
                </a>
            </div>

        </div>
    <?= Html::endForm() ?>

    <div class="table-responsive custom-scroll">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => null,
            'tableOptions' => ['class' => 'table align-middle'],
            'layout' => "{items}\n<div class='d-flex justify-content-between align-items-center mt-4'>{summary}\n{pager}</div>",
            'columns' => [
                ['class' => 'yii\grid\SerialColumn', 'headerOptions' => ['style' => 'width: 50px; text-align: center;'], 'contentOptions' => ['class' => 'text-center']],

                [
                    'attribute' => 'nip',
                    'headerOptions' => ['style' => 'width: 150px;'],
                    'contentOptions' => ['class' => 'fw-bold text-dark']
                ],
                'nama_lengkap',
                [
                    'attribute' => 'id_lokasi',
                    'label' => 'Ruangan',
                    'value' => function ($model) {
                        return $model->lokasi->nama_lokasi ?? '-';
                    }
                ],
                [
                    'attribute' => 'role',
                    'format' => 'raw',
                    'contentOptions' => ['class' => 'text-center'],
                    'headerOptions' => ['style' => 'text-align: center; width: 150px;'],
                    'value' => function ($model) {
                        $role = strtolower($model->role ?? '');
                        
                        if ($role == 'admin') {
                            return '<span class="badge bg-danger p-2 px-3 shadow-sm rounded-pill w-100"><i class="fa fa-shield-alt me-1"></i> Admin</span>';
                        } 
                        elseif ($role == 'kepala bagian' || $role == 'kepala_bagian') {
                            return '<span class="badge bg-warning text-dark p-2 px-3 shadow-sm rounded-pill w-100"><i class="fa fa-user-tie me-1"></i> Kepala Bagian</span>';
                        } 
                        elseif ($role == 'teknisi') {
                            return '<span class="badge bg-primary p-2 px-3 shadow-sm rounded-pill w-100"><i class="fa fa-tools me-1"></i> Teknisi</span>';
                        }
                        
                        return '<span class="badge bg-success p-2 px-3 shadow-sm rounded-pill w-100"><i class="fa fa-user me-1"></i> Pegawai</span>';
                    }
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'header' => 'Aksi',
                    'headerOptions' => ['style' => 'width: 140px; text-align: center;'],
                    'contentOptions' => ['class' => 'text-center d-flex justify-content-center gap-1'],
                    'template' => '{update} {change-password} {delete}',
                    'buttons' => [
                        'update' => function ($url, $model) {
                            return Html::a('<i class="fa fa-edit"></i>', $url, [
                                'class' => 'btn btn-sm btn-primary text-white rounded-circle shadow-sm', 
                                'style' => 'width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;', 
                                'title' => 'Edit Profil',
                            ]);
                        },
                        'change-password' => function ($url, $model) use ($isAdminLogin) {
                            // HANYA MUNCUL JIKA YANG LOGIN ADALAH ADMIN
                            if (!$isAdminLogin) {
                                return ''; 
                            }

                            return Html::a('<i class="fa fa-key"></i>', ['change-password', 'id' => $model->id], [
                                'class' => 'btn btn-sm btn-dark text-white rounded-circle shadow-sm', 
                                'style' => 'width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;', 
                                'title' => 'Ubah Password',
                            ]);
                        },
                        'delete' => function ($url, $model) {
                            // Cegah admin menghapus akunnya sendiri
                            if ($model->id === Yii::$app->user->identity->id) {
                                return ''; 
                            }

                            return Html::a('<i class="fa fa-trash"></i>', $url, [
                                'class' => 'btn btn-sm btn-danger text-white rounded-circle shadow-sm', 
                                'style' => 'width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;', 
                                'title' => 'Hapus',
                                'data' => ['confirm' => 'Yakin hapus akun ini?', 'method' => 'post']
                            ]);
                        },
                    ],
                ],
            ],
        ]); ?>
    </div>
</div>