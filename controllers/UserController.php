<?php

namespace app\controllers;

use Yii;
use app\models\User;
use app\models\UserSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl; 

class UserController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], 
                        'matchCallback' => function ($rule, $action) {
                            // Hanya Admin yang diizinkan mengakses menu pengelolaan pengguna
                            $role = strtolower(Yii::$app->user->identity->role ?? '');
                            return $role === 'admin';
                        }
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new User();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', 'User berhasil ditambahkan.');
                return $this->redirect(['index']); 
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', 'Data profil user berhasil diperbarui.');
                return $this->redirect(['index']); 
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    // --- FITUR: UBAH PASSWORD ---
    public function actionChangePassword($id)
    {
        $model = $this->findModel($id);
        $model->password = ''; // Kosongkan agar form tampil bersih

        if ($this->request->isPost && $model->load($this->request->post())) {
            // Model->save(false) digunakan agar validasi password tidak menghalangi
            if ($model->save(false)) { 
                Yii::$app->session->setFlash('success', 'Password untuk ' . $model->nama_lengkap . ' berhasil diubah!');
                return $this->redirect(['index']);
            }
        }

        return $this->render('change-password', [
            'model' => $model,
        ]);
    }

    // --- FITUR: LIHAT PROFIL KINERJA TEKNISI ---
    public function actionViewProfil($id)
    {
        $model = $this->findModel($id);
        
        if (strtolower($model->role) !== 'teknisi') {
            Yii::$app->session->setFlash('error', 'Hanya profil teknisi yang memiliki data kinerja.');
            return $this->redirect(['index']);
        }

        return $this->render('profile-teknisi', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'User berhasil dihapus.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Halaman yang diminta tidak ditemukan.');
    }
}