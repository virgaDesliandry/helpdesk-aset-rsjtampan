<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\User;
use app\models\Laporan; // PENTING: Tambahkan ini agar bisa menghitung tiket di Dashboard

class SiteController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        // Halaman yang DIIZINKAN untuk publik/tamu
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        // Halaman yang WAJIB LOGIN
                        'actions' => ['index', 'logout', 'pengaturan'], 
                        'allow' => true,
                        'roles' => ['@'], 
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    // Mencegah Error 405 Method Not Allowed jika logout dari link biasa
                    'logout' => ['post', 'get'], 
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    /**
     * Menampilkan Halaman Dashboard (Beranda) dengan Statistik Dinamis.
     *
     * @return string|Response
     */
    public function actionIndex()
    {
        // Lempar ke halaman login jika terdeteksi belum masuk
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['login']);
        }

        $user = Yii::$app->user->identity;
        $role = strtolower($user->role ?? '');

        // 1. Inisialisasi Pencarian Data Laporan
        $query = Laporan::find();

        // 2. Filter Khusus Pegawai (Hanya melihat tiket miliknya sendiri)
        if ($role === 'pegawai') {
            $query->where(['id_pelapor' => $user->id]);
        }

        // 3. Eksekusi Perhitungan Angka (Statistik Tiket)
        $jmlPending = (clone $query)->andWhere(['status' => 'Pending'])->count();
        $jmlProses  = (clone $query)->andWhere(['status' => 'Proses'])->count();
        $jmlSelesai = (clone $query)->andWhere(['status' => 'Selesai'])->count();

        // 4. Hitung Total Pengguna Terdaftar (Opsional untuk Admin)
        $jmlUser = User::find()->count();

        // Lempar semua variabel perhitungan ke file views/site/index.php
        return $this->render('index', [
            'jmlPending' => $jmlPending ?? 0,
            'jmlProses'  => $jmlProses ?? 0,
            'jmlSelesai' => $jmlSelesai ?? 0,
            'jmlUser'    => $jmlUser ?? 0,
        ]);
    }

    /**
     * Aksi Login.
     *
     * @return string|Response
     */
    public function actionLogin()
    {
        // Cegah pengguna yang sudah login untuk membuka form login lagi
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        
        // Cek jika data POST masuk
        if ($model->load(Yii::$app->request->post())) {
            
            // JIKA LOGIN BERHASIL (Kredensial Benar)
            if ($model->login()) {
                $nama = Yii::$app->user->identity->nama_lengkap ?? 'Pegawai';
                Yii::$app->session->setFlash('success', 'Selamat datang kembali, ' . $nama . '!');
                return $this->goBack();
            } 
            // JIKA LOGIN GAGAL (Kredensial Salah / Tidak Valid)
            else {
                Yii::$app->session->setFlash('error', 'Login Tidak Valid! NIP atau Kata Sandi Anda salah.');
            }
        }

        // Kosongkan password demi keamanan setiap kali halaman dimuat ulang atau login gagal
        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Aksi Logout (Keluar).
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        // Set Notifikasi Berhasil Logout
        Yii::$app->session->setFlash('success', 'Anda telah berhasil keluar dari sistem.');

        // Karena halaman Home digembok, sistem otomatis akan melempar kembali ke layar Login
        return $this->goHome();
    }

    /**
     * Halaman Pengaturan (Bisa dipakai untuk profil atau dark mode).
     *
     * @return string
     */
    public function actionPengaturan(): string
    {
        return $this->render('pengaturan');
    }
}