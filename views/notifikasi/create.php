<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Notifikasi $model */

$this->title = 'Create Notifikasi';
$this->params['breadcrumbs'][] = ['label' => 'Notifikasis', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="notifikasi-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
