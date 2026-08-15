<?php

namespace app\controllers;

use Yii;
use app\models\Laporan;
use app\models\LaporanSearch;
use app\models\Notifikasi;
use app\models\User;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\Url;

class LaporanController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['actions' => ['index', 'view'], 'allow' => true, 'roles' => ['@']],
                    [
                        // HANYA PEGAWAI / PELAPOR YANG BISA BUAT LAPORAN BARU
                        'actions' => ['create'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            $role = strtolower(Yii::$app->user->identity->role ?? '');
                            return in_array($role, ['pegawai', 'pelapor']);
                        }
                    ],
                    [
                        'actions' => ['update', 'terima', 'tolak'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            $role = strtolower(Yii::$app->user->identity->role ?? '');
                            return in_array($role, ['admin', 'kepala bagian', 'kepala_bagian', 'teknisi']);
                        }
                    ],
                    ['actions' => ['delete'], 'allow' => true, 'roles' => ['@'], 'matchCallback' => function () {
                        return strtolower(Yii::$app->user->identity->role ?? '') === 'admin';
                    }],
                    ['actions' => ['cetak-pdf'], 'allow' => true, 'roles' => ['@'], 'matchCallback' => function () {
                        $role = strtolower(Yii::$app->user->identity->role ?? '');
                        return in_array($role, ['admin', 'kepala bagian', 'kepala_bagian']);
                    }],
                    ['actions' => ['rating'], 'allow' => true, 'roles' => ['@'], 'matchCallback' => function () {
                        $role = strtolower(Yii::$app->user->identity->role ?? '');
                        return in_array($role, ['pegawai', 'pelapor']);
                    }],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new LaporanSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        return $this->render('index', ['searchModel' => $searchModel, 'dataProvider' => $dataProvider]);
    }

    public function actionView($id) 
    { 
        return $this->render('view', ['model' => $this->findModel($id)]); 
    }

    public function actionCreate()
    {
        $model = new Laporan();

        if ($this->request->isPost && $model->load($this->request->post())) {
            $user = Yii::$app->user->identity;
            
            $model->id_pelapor = $user->id;
            $model->id_lokasi = $user->id_lokasi; 
            $model->status = 'Pending'; 
            $model->tanggal_lapor = date('Y-m-d H:i:s');
            
            if ($model->save()) {
                // Notif HANYA ke Admin
                $admins = User::find()->where(['role' => 'admin'])->all();
                foreach ($admins as $admin) {
                    Notifikasi::create($admin->id, 'Laporan Baru Masuk', 'Terdapat laporan baru dari ' . $user->nama_lengkap . '. Segera tugaskan teknisi!', Url::to(['laporan/view', 'id' => $model->id]));
                }
                Yii::$app->session->setFlash('success', 'Laporan berhasil dibuat dan diteruskan ke Admin IT!');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $role = strtolower(Yii::$app->user->identity->role);
        $teknisiLama = $model->id_teknisi;

        if ($this->request->isPost && $model->load($this->request->post())) {
            
            // JIKA ADMIN MENGUBAH TEKNISI
            if ($role === 'admin' && $model->id_teknisi != null && $model->id_teknisi != $teknisiLama) {
                $model->status = 'Proses'; // OTOMATIS PROSES
                
                if ($model->save()) {
                    Notifikasi::create($model->id_teknisi, 'Tugas Baru Diberikan', 'Admin telah menugaskan Anda untuk perbaikan: ' . $model->nama_barang, Url::to(['laporan/index']));
                    Yii::$app->session->setFlash('success', 'Teknisi berhasil ditugaskan. Status tiket otomatis menjadi Proses.');
                    return $this->redirect(['index']);
                }
            }
            
            // JIKA TEKNISI MENYIMPAN CATATAN PERBAIKAN
            if ($role === 'teknisi') {
                // Cek apakah tombol "Selesaikan" ditekan
                if (isset($_POST['selesaikan'])) {
                    $model->status = 'Selesai';
                    $model->tanggal_selesai = date('Y-m-d H:i:s');
                }
                
                if ($model->save()) {
                    if ($model->status === 'Selesai') {
                        Notifikasi::create($model->id_pelapor, 'Laporan Selesai', 'Perbaikan ' . $model->nama_barang . ' telah selesai. Silakan berikan penilaian Anda.', Url::to(['laporan/rating', 'id' => $model->id]));
                        Yii::$app->session->setFlash('success', 'Tugas diselesaikan. Notifikasi dikirim ke pelapor.');
                    } else {
                        Yii::$app->session->setFlash('success', 'Catatan perbaikan berhasil disimpan.');
                    }
                    return $this->redirect(['index']);
                }
            }

            // Simpan normal untuk role lain
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Data laporan berhasil diperbarui.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }
        return $this->render('update', ['model' => $model]);
    }

    // --- AKSI TEKNISI MENERIMA TUGAS ---
    public function actionTerima($id)
    {
        $model = $this->findModel($id);
        if ($model->id_teknisi == Yii::$app->user->id) {
            // Bisa tambahkan flag diterima, atau langsung ke halaman form
            Yii::$app->session->setFlash('success', 'Anda telah menerima tugas ini. Silakan catat perbaikan Anda.');
            return $this->redirect(['update', 'id' => $model->id]);
        }
        return $this->redirect(['index']);
    }

    // --- AKSI TEKNISI MENOLAK TUGAS ---
    public function actionTolak($id)
    {
        $model = $this->findModel($id);
        if ($model->id_teknisi == Yii::$app->user->id) {
            $model->status = 'Pending';
            $model->id_teknisi = null; // Kosongkan teknisi
            $model->catatan_perbaikan = null;
            
            if ($model->save(false)) {
                // Notif ke Admin bahwa Teknisi menolak
                $admins = User::find()->where(['role' => 'admin'])->all();
                foreach ($admins as $admin) {
                    Notifikasi::create($admin->id, 'Teknisi Menolak Tugas', Yii::$app->user->identity->nama_lengkap . ' menolak tugas perbaikan ' . $model->nama_barang . '. Silakan tugaskan ulang.', Url::to(['laporan/update', 'id' => $model->id]));
                }
                Yii::$app->session->setFlash('error', 'Tugas telah dikembalikan ke Admin.');
            }
        }
        return $this->redirect(['index']);
    }

    // ... (Aksi Delete, Rating, Cetak, FindModel biarkan seperti sebelumnya) ...
    public function actionDelete($id) { $this->findModel($id)->delete(); return $this->redirect(['index']); }
    public function actionCetakPdf() { $this->layout = false; return $this->render('cetak-pdf', ['modelLaporan' => Laporan::find()->orderBy(['tanggal_lapor' => SORT_DESC])->all()]); }
    public function actionRating($id) { 
        $model = $this->findModel($id);
        if ($this->request->isPost && $model->load($this->request->post()) && $model->save(false)) { return $this->redirect(['index']); }
        return $this->render('rating', ['model' => $model]);
    }
    protected function findModel($id) { if (($model = Laporan::findOne(['id' => $id])) !== null) return $model; throw new NotFoundHttpException('Halaman tidak ditemukan.'); }
}