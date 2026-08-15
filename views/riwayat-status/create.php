<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Riwayat_Status $model */

$this->title = 'Create Riwayat Status';
$this->params['breadcrumbs'][] = ['label' => 'Riwayat Statuses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="riwayat--status-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
