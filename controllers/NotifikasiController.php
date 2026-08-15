<?php

namespace app\controllers;

use Yii;
use app\models\Notifikasi;
use yii\web\Controller;
use yii\filters\AccessControl;

class NotifikasiController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Hanya user yang sudah login yang bisa akses
                    ],
                ],
            ],
        ];
    }

    // Menampilkan semua daftar notifikasi user
    public function actionIndex()
    {
        $notifikasi = Notifikasi::find()
            ->where(['id_user' => Yii::$app->user->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('index', [
            'notifikasi' => $notifikasi,
        ]);
    }

    // Aksi saat user mengklik salah satu notifikasi
    public function actionRead($id)
    {
        $notif = Notifikasi::findOne(['id' => $id, 'id_user' => Yii::$app->user->id]);
        
        if ($notif) {
            // Tandai sudah dibaca (is_read = 1)
            $notif->is_read = 1;
            $notif->save(false); // save(false) agar tidak perlu validasi ulang
            
            // Arahkan ke URL yang dituju (misal: halaman detail laporan)
            if ($notif->url) {
                return $this->redirect($notif->url);
            }
        }
        
        return $this->redirect(['index']);
    }

    // Aksi tombol "Tandai Semua Dibaca"
    public function actionReadAll()
    {
        Notifikasi::updateAll(['is_read' => 1], ['id_user' => Yii::$app->user->id]);
        Yii::$app->session->setFlash('success', 'Semua notifikasi telah ditandai dibaca.');
        return $this->redirect(['index']);
    }
}