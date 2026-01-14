<?php

/* @var $this yii\web\View */
/* @var $model common\models\Task */
/* @var $plan common\models\Plan */

use yii\helpers\Html;

$this->title = 'Create Task';
$this->params['breadcrumbs'][] = ['label' => 'Plans', 'url' => ['plan/index']];
$this->params['breadcrumbs'][] = ['label' => $plan->title, 'url' => ['plan/view', 'id' => $plan->id]];
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['index', 'plan_id' => $plan->id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="task-create">
    <div class="card shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
            <h1><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0">For plan: <?= Html::encode($plan->title) ?></p>
        </div>
        <div class="card-body">
            <?= $this->render('_form', [
                'model' => $model,
                'plan' => $plan,
            ]) ?>
        </div>
    </div>
</div>

