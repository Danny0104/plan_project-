<?php

/* @var $this yii\web\View */
/* @var $plan common\models\Plan */
/* @var $tasks common\models\Task[] */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Tasks: ' . $plan->title;
$this->params['breadcrumbs'][] = ['label' => 'Plans', 'url' => ['plan/index']];
$this->params['breadcrumbs'][] = ['label' => $plan->title, 'url' => ['plan/view', 'id' => $plan->id]];
$this->params['breadcrumbs'][] = 'Tasks';
?>

<div class="task-index">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1><?= Html::encode($this->title) ?></h1>
            <p class="text-muted">Manage tasks for this plan</p>
        </div>
        <?= Html::a('<i class="bi bi-plus-circle"></i> Add Task', ['create', 'plan_id' => $plan->id], ['class' => 'btn btn-primary']) ?>
    </div>

    <?php if (empty($tasks)): ?>
        <div class="card shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body py-5">
                <h3 class="text-muted">No tasks yet</h3>
                <p class="text-muted">Break down your plan into actionable tasks!</p>
                <?= Html::a('Add First Task', ['create', 'plan_id' => $plan->id], ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($tasks as $task): ?>
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm h-100" style="border-radius: 15px;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title"><?= Html::encode($task->title) ?></h5>
                                <span class="badge bg-<?= $task->status === 'Completed' ? 'success' : ($task->status === 'In Progress' ? 'warning' : 'secondary') ?>">
                                    <?= Html::encode($task->status) ?>
                                </span>
                            </div>
                            
                            <?php if ($task->description): ?>
                                <p class="card-text text-muted small"><?= Html::encode(mb_substr($task->description, 0, 150)) ?><?= mb_strlen($task->description) > 150 ? '...' : '' ?></p>
                            <?php endif; ?>
                            
                            <div class="mb-2">
                                <small class="text-muted">Progress:</small>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar" role="progressbar" style="width: <?= $task->progress ?>%">
                                        <?= number_format($task->progress, 0) ?>%
                                    </div>
                                </div>
                            </div>
                            
                            <?php if ($task->due_date): ?>
                                <small class="text-muted">
                                    <strong>Due:</strong> <?= Yii::$app->formatter->asDate($task->due_date) ?>
                                </small>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-white">
                            <div class="btn-group w-100" role="group">
                                <?= Html::a('View', ['view', 'id' => $task->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                <?= Html::a('Edit', ['update', 'id' => $task->id], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                                <?= Html::a('Delete', ['delete', 'id' => $task->id], [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this task?',
                                        'method' => 'post',
                                    ],
                                ]) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

