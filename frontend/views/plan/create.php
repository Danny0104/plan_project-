<?php

/* @var $this yii\web\View */
/* @var $model common\models\Plan */

use yii\helpers\Html;

$this->title = 'Create Plan';
$this->params['breadcrumbs'][] = ['label' => 'Plans', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="plan-create">
    <div class="card shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
            <h1><?= Html::encode($this->title) ?></h1>
        </div>
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>
</div>

