<?php

/* @var $this yii\web\View */
/* @var $plans common\models\Plan[] */

use yii\helpers\Html;

$this->title = 'All Plans';
$this->params['breadcrumbs'][] = ['label' => 'Admin', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-plans">
    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

    <div class="card shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-white">
            <h5 class="mb-0">Plan List</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>User</th>
                            <th>Category</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($plans as $plan): ?>
                            <tr>
                                <td><?= $plan->id ?></td>
                                <td><?= Html::encode($plan->title) ?></td>
                                <td><?= Html::encode($plan->user->username) ?></td>
                                <td>
                                    <span class="badge bg-info"><?= Html::encode($plan->category) ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $plan->priority === 'High' ? 'danger' : ($plan->priority === 'Medium' ? 'warning' : 'secondary') ?>">
                                        <?= Html::encode($plan->priority) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $plan->status === 'Completed' ? 'success' : ($plan->status === 'In Progress' ? 'warning' : 'secondary') ?>">
                                        <?= Html::encode($plan->status) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="progress" style="width: 100px; height: 20px;">
                                        <div class="progress-bar" role="progressbar" style="width: <?= $plan->progress ?>%">
                                            <?= number_format($plan->progress, 0) ?>%
                                        </div>
                                    </div>
                                </td>
                                <td><?= Yii::$app->formatter->asDatetime($plan->created_at) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

