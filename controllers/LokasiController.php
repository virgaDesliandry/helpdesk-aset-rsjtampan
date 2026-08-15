<?php

namespace app\controllers;

use Yii;
use app\models\Lokasi;
use app\models\LokasiSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl; // WAJIB ADA

class LokasiController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    // Semua user yang login HANYA bisa MELIHAT
                    ['actions' => ['index', 'view'], 'allow' => true, 'roles' => ['@']],
                    
                    // HANYA ADMIN yang bisa Menambah, Mengedit, dan Menghapus
                    [
                        'actions' => ['create', 'update', 'delete'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return strtolower(Yii::$app->user->identity->role ?? '') === 'admin';
                        }
                    ],
                ],
            ],
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['delete' => ['POST']]],
        ];
    }

    public function actionIndex() {
        $searchModel = new LokasiSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        return $this->render('index', ['searchModel' => $searchModel, 'dataProvider' => $dataProvider]);
    }

    public function actionView($id) { return $this->render('view', ['model' => $this->findModel($id)]); }

    public function actionCreate() {
        $model = new Lokasi();
        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Lokasi baru berhasil ditambahkan.');
            return $this->redirect(['index']);
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id) {
        $model = $this->findModel($id);
        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Lokasi berhasil diubah.');
            return $this->redirect(['index']);
        }
        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id) {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Lokasi berhasil dihapus.');
        return $this->redirect(['index']);
    }

    protected function findModel($id) {
        if (($model = Lokasi::findOne($id)) !== null) return $model;
        throw new NotFoundHttpException('Data tidak ditemukan.');
    }
}