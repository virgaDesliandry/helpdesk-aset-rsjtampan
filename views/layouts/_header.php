<?php

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

NavBar::begin([
    'brandLabel' => 'Helpdesk RSJ Tampan',
    'brandUrl' => Yii::$app->homeUrl,
    'options' => [
        // Menggunakan tema gelap (dark) yang lebih elegan dan modern
        'class' => 'navbar-expand-md navbar-dark bg-dark fixed-top',
    ],
]);

echo Nav::widget([
    'options' => ['class' => 'navbar-nav justify-content-end flex-grow-1 text-right'],
    'items' => [
        ['label' => 'Beranda', 'url' => ['/site/index']],
        ['label' => 'Data Master', 'items' => [
            ['label' => 'Data Lokasi', 'url' => ['/lokasi/index']],
            ['label' => 'Data Kategori', 'url' => ['/kategori/index']],
            ['label' => 'Data Inventaris', 'url' => ['/inventaris/index']],
            ['label' => 'Data Pengguna', 'url' => ['/user/index']],
        ]],
        ['label' => 'Data Laporan', 'url' => ['/laporan/index']],
        
        // Logika Login / Logout
        Yii::$app->user->isGuest
            ? ['label' => 'Login', 'url' => ['/site/login']]
            : '<li class="nav-item">'
                . Html::beginForm(['/site/logout'])
                . Html::submitButton(
                    'Logout (' . Yii::$app->user->identity->nip . ')',
                    ['class' => 'nav-link btn btn-link logout']
                )
                . Html::endForm()
                . '</li>'
    ],
]);

NavBar::end();
?>