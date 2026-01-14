<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
/* @var $plans common\models\Plan[] */
/* @var $tasks common\models\Task[] */
/* @var $stats array */
/* @var $plansByCategory array */
/* @var $progressData array */

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Dashboard';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-dashboard">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-4">Welcome, <?= Html::encode($user->username) ?>! 🎯</h1>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary shadow-lg" style="border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase mb-2">Total Plans</h6>
                            <h2 class="mb-0"><?= $stats['totalPlans'] ?></h2>
                        </div>
                        <div style="font-size: 3rem;">📋</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-info shadow-lg" style="border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase mb-2">Active Plans</h6>
                            <h2 class="mb-0"><?= $stats['activePlans'] ?></h2>
                        </div>
                        <div style="font-size: 3rem;">🚀</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success shadow-lg" style="border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase mb-2">Completed</h6>
                            <h2 class="mb-0"><?= $stats['completedPlans'] ?></h2>
                        </div>
                        <div style="font-size: 3rem;">✅</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning shadow-lg" style="border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase mb-2">Total Tasks</h6>
                            <h2 class="mb-0"><?= $stats['totalTasks'] ?></h2>
                        </div>
                        <div style="font-size: 3rem;">📝</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Plans -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
                    <h5 class="card-title mb-0">Recent Plans</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($plans)): ?>
                        <p class="text-muted">No plans yet. <?= Html::a('Create your first plan', ['plan/create'], ['class' => 'btn btn-primary btn-sm']) ?></p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($plans as $plan): ?>
                                <div class="list-group-item border-0 px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><?= Html::a(Html::encode($plan->title), ['plan/view', 'id' => $plan->id], ['class' => 'text-decoration-none']) ?></h6>
                                            <small class="text-muted">
                                                <span class="badge bg-<?= $plan->priority === 'High' ? 'danger' : ($plan->priority === 'Medium' ? 'warning' : 'secondary') ?>">
                                                    <?= Html::encode($plan->priority) ?>
                                                </span>
                                                <span class="badge bg-info"><?= Html::encode($plan->category) ?></span>
                                            </small>
                                        </div>
                                        <div class="text-end">
                                            <div class="progress" style="width: 100px; height: 8px;">
                                                <div class="progress-bar" role="progressbar" style="width: <?= $plan->progress ?>%"></div>
                                            </div>
                                            <small class="text-muted"><?= number_format($plan->progress, 1) ?>%</small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-3">
                            <?= Html::a('View All Plans →', ['plan/index'], ['class' => 'btn btn-outline-primary btn-sm']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Plans by Category Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
                    <h5 class="card-title mb-0">Plans by Category</h5>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Tasks -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
                    <h5 class="card-title mb-0">Recent Tasks</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($tasks)): ?>
                        <p class="text-muted">No tasks yet.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Task</th>
                                        <th>Plan</th>
                                        <th>Status</th>
                                        <th>Progress</th>
                                        <th>Due Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($tasks as $task): ?>
                                        <tr>
                                            <td><?= Html::encode($task->title) ?></td>
                                            <td><?= Html::a(Html::encode($task->plan->title), ['plan/view', 'id' => $task->plan_id]) ?></td>
                                            <td>
                                                <span class="badge bg-<?= $task->status === 'Completed' ? 'success' : ($task->status === 'In Progress' ? 'warning' : 'secondary') ?>">
                                                    <?= Html::encode($task->status) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="progress" style="width: 100px; height: 20px;">
                                                    <div class="progress-bar" role="progressbar" style="width: <?= $task->progress ?>%">
                                                        <?= number_format($task->progress, 0) ?>%
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?= $task->due_date ? Yii::$app->formatter->asDate($task->due_date) : '-' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryData = <?= json_encode($plansByCategory) ?>;
    const labels = categoryData.map(item => item.category);
    const data = categoryData.map(item => parseInt(item.count));
    
    const ctx = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: [
                    '#667eea',
                    '#764ba2',
                    '#f093fb',
                    '#4facfe',
                    '#00f2fe',
                    '#43e97b',
                    '#fa709a',
                    '#fee140'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>

