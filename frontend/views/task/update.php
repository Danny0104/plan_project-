<?php

/* @var $this yii\web\View */
/* @var $model common\models\Task */

use yii\helpers\Html;

$this->title = 'Update Task: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Plans', 'url' => ['plan/index']];
$this->params['breadcrumbs'][] = ['label' => $model->plan->title, 'url' => ['plan/view', 'id' => $model->plan_id]];
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['index', 'plan_id' => $model->plan_id]];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<div class="task-update">
    <div class="card shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
            <h1><?= Html::encode($this->title) ?></h1>
        </div>
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
                'plan' => $model->plan,
            ]) ?>
        </div>
    </div>
</div>

