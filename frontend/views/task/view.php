<?php

/* @var $this yii\web\View */
/* @var $model common\models\Task */

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Plans', 'url' => ['plan/index']];
$this->params['breadcrumbs'][] = ['label' => $model->plan->title, 'url' => ['plan/view', 'id' => $model->plan_id]];
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['index', 'plan_id' => $model->plan_id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="task-view">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= Html::encode($this->title) ?></h1>
        <div>
            <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Are you sure you want to delete this item?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <div class="card shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-white">
            <h5 class="mb-0">Task Details</h5>
        </div>
        <div class="card-body">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'title',
                    'description:ntext',
                    [
                        'attribute' => 'status',
                        'value' => function($model) {
                            $color = $model->status === 'Completed' ? 'success' : ($model->status === 'In Progress' ? 'warning' : 'secondary');
                            return Html::tag('span', $model->status, ['class' => "badge bg-{$color}"]);
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'progress',
                        'value' => function($model) {
                            return number_format($model->progress, 2) . '%';
                        },
                    ],
                    'due_date:date',
                    [
                        'attribute' => 'plan_id',
                        'value' => function($model) {
                            return Html::a($model->plan->title, ['plan/view', 'id' => $model->plan_id]);
                        },
                        'format' => 'raw',
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>

