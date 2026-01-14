<?php

/* @var $this yii\web\View */
/* @var $model common\models\Plan */

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Plans', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="plan-view">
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

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4" style="border-radius: 15px;">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Plan Details</h5>
                </div>
                <div class="card-body">
                    <?= DetailView::widget([
                        'model' => $model,
                        'attributes' => [
                            'title',
                            'description:ntext',
                            [
                                'attribute' => 'category',
                                'value' => function($model) {
                                    return Html::tag('span', $model->category, ['class' => 'badge bg-info']);
                                },
                                'format' => 'raw',
                            ],
                            [
                                'attribute' => 'priority',
                                'value' => function($model) {
                                    $colors = ['High' => 'danger', 'Medium' => 'warning', 'Low' => 'secondary'];
                                    $color = $colors[$model->priority] ?? 'secondary';
                                    return Html::tag('span', $model->priority, ['class' => "badge bg-{$color}"]);
                                },
                                'format' => 'raw',
                            ],
                            [
                                'attribute' => 'status',
                                'value' => function($model) {
                                    $color = $model->status === 'Completed' ? 'success' : ($model->status === 'In Progress' ? 'warning' : 'secondary');
                                    return Html::tag('span', $model->status, ['class' => "badge bg-{$color}"]);
                                },
                                'format' => 'raw',
                            ],
                            'start_date:date',
                            'end_date:date',
                            [
                                'attribute' => 'progress',
                                'value' => function($model) {
                                    return number_format($model->progress, 2) . '%';
                                },
                            ],
                        ],
                    ]) ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow-sm mb-4" style="border-radius: 15px;">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Progress</h5>
                </div>
                <div class="card-body text-center">
                    <div class="progress mb-3" style="height: 30px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" 
                             style="width: <?= $model->progress ?>%">
                            <?= number_format($model->progress, 1) ?>%
                        </div>
                    </div>
                    <p class="text-muted"><?= $model->tasks ? count($model->tasks) : 0 ?> tasks</p>
                </div>
            </div>
            
            <div class="card shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <?= Html::a('View Tasks', ['task/index', 'plan_id' => $model->id], ['class' => 'btn btn-info w-100 mb-2']) ?>
                    <?= Html::a('Add Task', ['task/create', 'plan_id' => $model->id], ['class' => 'btn btn-success w-100']) ?>
                </div>
            </div>
        </div>
    </div>
</div>

