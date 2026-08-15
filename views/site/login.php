<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Login | Helpdesk RSJ Tampan';
?>

<div class="site-login d-flex align-items-center justify-content-center w-100 h-100" style="min-height: 100vh; background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);">
    
    <div id="welcome-screen" class="text-center text-white" style="transition: opacity 0.4s ease; z-index: 10;">
        <div class="bg-white rounded-circle d-inline-flex justify-content-center align-items-center mb-4 shadow-lg overflow-hidden" style="width: 140px; height: 140px; padding: 15px;">
            <?= Html::img('@web/images/logo-rsj.png', [
                'alt' => 'Logo RSJ Tampan', 
                'style' => 'width: 100%; height: auto; object-fit: contain;'
            ]) ?>
        </div>
        
        <h1 class="fw-bold mb-1" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.3); font-size: 2.5rem;">HELPDESK IT</h1>
        <p class="fs-5 mb-5 text-warning fw-bold" style="letter-spacing: 2px;">RSJ TAMPAN PROVINSI RIAU</p>
        
        <button type="button" id="btn-mulai" class="btn btn-warning btn-lg rounded-pill px-5 py-3 fw-bold shadow-lg" style="letter-spacing: 1px; font-size: 1.2rem; transition: all 0.3s;">
            Mulai Aplikasi <i class="fa fa-arrow-right ms-2"></i>
        </button>
    </div>

    <div id="login-screen" class="card-luxury p-4 p-md-5 shadow-lg rounded-4 position-absolute" style="width: 90%; max-width: 420px; display: none; background: rgba(255, 255, 255, 0.98); z-index: 20;">
        <div class="text-center mb-4">
            <div class="d-inline-flex mb-3">
                <?= Html::img('@web/images/logo-rsj.png', [
                    'alt' => 'Logo RSJ Tampan', 
                    'style' => 'width: 75px; height: auto;'
                ]) ?>
            </div>
            <h4 class="fw-bold text-dark m-0">Selamat Datang</h4>
            <small class="text-muted">Silakan masuk untuk melanjutkan</small>
        </div>

        <?php $form = ActiveForm::begin([
            'id' => 'login-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'col-form-label fw-bold text-muted small text-uppercase', 'style' => 'letter-spacing: 1px;'],
                'inputOptions' => ['class' => 'form-control form-control-lg bg-light border-0 shadow-none', 'style' => 'padding-left: 45px;'],
                'errorOptions' => ['class' => 'invalid-feedback fw-bold small'],
            ],
        ]); ?>

        <div class="position-relative mb-3">
            <i class="fa fa-id-card text-muted position-absolute" style="top: 42px; left: 15px; font-size: 1.2rem; z-index: 10;"></i>
            <?= $form->field($model, 'nip')->textInput(['autofocus' => true, 'placeholder' => 'Masukkan NIP Anda'])->label('NIP Pengguna') ?>
        </div>

        <div class="position-relative mb-4">
            <i class="fa fa-lock text-muted position-absolute" style="top: 42px; left: 15px; font-size: 1.2rem; z-index: 10;"></i>
            <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Masukkan Kata Sandi'])->label('Kata Sandi') ?>
        </div>

        <div class="form-group mb-3">
            <?= Html::submitButton('<i class="fa fa-sign-in-alt me-2"></i> Masuk Sekarang', ['class' => 'btn btn-emerald w-100 btn-lg rounded-pill shadow-sm fw-bold py-3', 'name' => 'login-button']) ?>
        </div>
        
        <div class="text-center mt-3">
            <button type="button" id="btn-kembali" class="btn btn-link text-muted text-decoration-none small p-0">
                <i class="fa fa-arrow-left me-1"></i> Kembali ke Layar Awal
            </button>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const welcomeScreen = document.getElementById('welcome-screen');
        const loginScreen = document.getElementById('login-screen');
        const btnMulai = document.getElementById('btn-mulai');
        const btnKembali = document.getElementById('btn-kembali');

        // Efek saat tombol "Mulai Aplikasi" ditekan
        btnMulai.addEventListener('click', function() {
            welcomeScreen.style.opacity = '0';
            welcomeScreen.style.transform = 'scale(0.9)';
            
            setTimeout(() => {
                welcomeScreen.style.display = 'none';
                loginScreen.style.display = 'block';
                
                // Mulai fade-in untuk form login
                loginScreen.style.opacity = '0';
                loginScreen.style.transform = 'translateY(30px)';
                
                setTimeout(() => {
                    loginScreen.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
                    loginScreen.style.opacity = '1';
                    loginScreen.style.transform = 'translateY(0)';
                }, 50);
            }, 400); // Tunggu animasi welcome screen selesai
        });

        // Efek saat tombol "Kembali" ditekan
        btnKembali.addEventListener('click', function() {
            loginScreen.style.opacity = '0';
            loginScreen.style.transform = 'translateY(30px)';
            
            setTimeout(() => {
                loginScreen.style.display = 'none';
                welcomeScreen.style.display = 'block';
                
                setTimeout(() => {
                    welcomeScreen.style.opacity = '1';
                    welcomeScreen.style.transform = 'scale(1)';
                }, 50);
            }, 400);
        });

        // Efek melayang (Hover) pada tombol utama
        btnMulai.addEventListener('mouseover', () => btnMulai.style.transform = 'scale(1.05)');
        btnMulai.addEventListener('mouseout', () => btnMulai.style.transform = 'scale(1)');
    });
</script>