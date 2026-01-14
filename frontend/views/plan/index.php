<?php

/* @var $this yii\web\View */
/* @var $searchModel common\models\PlanSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

use yii\helpers\Html;

$this->title = 'My Plans';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="plan-index">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= Html::encode($this->title) ?></h1>
        <?= Html::a('<i class="bi bi-plus-circle"></i> Create New Plan', ['create'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="row">
        <?php
        $plans = $dataProvider->getModels();
        foreach ($plans as $plan):
            $priorityColors = [
                'High' => 'danger',
                'Medium' => 'warning',
                'Low' => 'secondary'
            ];
            $priorityColor = $priorityColors[$plan->priority] ?? 'secondary';
        ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card shadow-sm h-100" style="border-radius: 15px; transition: transform 0.2s;">
                    <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="card-title mb-0"><?= Html::encode($plan->title) ?></h5>
                            <span class="badge bg-<?= $priorityColor ?>"><?= Html::encode($plan->priority) ?></span>
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <p class="card-text text-muted small"><?= Html::encode(mb_substr($plan->description, 0, 100)) ?><?= mb_strlen($plan->description) > 100 ? '...' : '' ?></p>
                        
                        <div class="mb-2">
                            <small class="text-muted">Category:</small>
                            <span class="badge bg-info"><?= Html::encode($plan->category) ?></span>
                        </div>
                        
                        <div class="mb-2">
                            <small class="text-muted">Status:</small>
                            <span class="badge bg-<?= $plan->status === 'Completed' ? 'success' : ($plan->status === 'In Progress' ? 'warning' : 'secondary') ?>">
                                <?= Html::encode($plan->status) ?>
                            </span>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Progress: <?= number_format($plan->progress, 1) ?>%</small>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar" role="progressbar" style="width: <?= $plan->progress ?>%">
                                    <?= number_format($plan->progress, 0) ?>%
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-auto">
                            <small class="text-muted d-block mb-2">
                                <strong>Start:</strong> <?= Yii::$app->formatter->asDate($plan->start_date) ?><br>
                                <strong>End:</strong> <?= Yii::$app->formatter->asDate($plan->end_date) ?>
                            </small>
                        </div>
                    </div>
                    <div class="card-footer bg-white" style="border-radius: 0 0 15px 15px;">
                        <div class="btn-group w-100" role="group">
                            <?= Html::a('View', ['view', 'id' => $plan->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                            <?= Html::a('Tasks', ['task/index', 'plan_id' => $plan->id], ['class' => 'btn btn-sm btn-outline-info']) ?>
                            <?= Html::a('Edit', ['update', 'id' => $plan->id], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                            <?= Html::a('Delete', ['delete', 'id' => $plan->id], [
                                'class' => 'btn btn-sm btn-outline-danger',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this plan?',
                                    'method' => 'post',
                                ],
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (empty($plans)): ?>
        <div class="text-center py-5">
            <h3 class="text-muted">No plans yet</h3>
            <p class="text-muted">Start planning your year by creating your first plan!</p>
            <?= Html::a('Create Your First Plan', ['create'], ['class' => 'btn btn-primary btn-lg']) ?>
        </div>
    <?php endif; ?>
</div>

