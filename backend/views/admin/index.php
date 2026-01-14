<?php

/* @var $this yii\web\View */
/* @var $stats array */
/* @var $recentUsers common\models\User[] */
/* @var $recentPlans common\models\Plan[] */
/* @var $plansByCategory array */
/* @var $plansByStatus array */

use yii\helpers\Html;

$this->title = 'Admin Dashboard';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-index">
    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary shadow-lg" style="border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase mb-2">Total Users</h6>
                            <h2 class="mb-0"><?= $stats['totalUsers'] ?></h2>
                        </div>
                        <div style="font-size: 3rem;">👥</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-info shadow-lg" style="border-radius: 15px;">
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
            <div class="card text-white bg-success shadow-lg" style="border-radius: 15px;">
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
        <!-- Plans by Category Chart -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Plans by Category</h5>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Plans by Status Chart -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Plans by Status</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Users -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Recent Users</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentUsers as $user): ?>
                                    <tr>
                                        <td><?= Html::encode($user->username) ?></td>
                                        <td><?= Html::encode($user->email) ?></td>
                                        <td>
                                            <span class="badge bg-<?= $user->role === 'admin' ? 'danger' : 'primary' ?>">
                                                <?= Html::encode(ucfirst($user->role)) ?>
                                            </span>
                                        </td>
                                        <td><?= Yii::$app->formatter->asDate($user->created_at) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?= Html::a('View All Users →', ['users'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                </div>
            </div>
        </div>

        <!-- Recent Plans -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Recent Plans</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentPlans as $plan): ?>
                            <div class="list-group-item border-0 px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1"><?= Html::encode($plan->title) ?></h6>
                                        <small class="text-muted">By: <?= Html::encode($plan->user->username) ?></small>
                                        <br>
                                        <small>
                                            <span class="badge bg-<?= $plan->priority === 'High' ? 'danger' : ($plan->priority === 'Medium' ? 'warning' : 'secondary') ?>">
                                                <?= Html::encode($plan->priority) ?>
                                            </span>
                                            <span class="badge bg-info"><?= Html::encode($plan->category) ?></span>
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <div class="progress mb-1" style="width: 80px; height: 8px;">
                                            <div class="progress-bar" role="progressbar" style="width: <?= $plan->progress ?>%"></div>
                                        </div>
                                        <small class="text-muted"><?= number_format($plan->progress, 1) ?>%</small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?= Html::a('View All Plans →', ['plans'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Category Chart
    const categoryData = <?= json_encode($plansByCategory) ?>;
    const categoryLabels = categoryData.map(item => item.category);
    const categoryValues = categoryData.map(item => parseInt(item.count));
    
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: categoryLabels,
            datasets: [{
                data: categoryValues,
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

    // Status Chart
    const statusData = <?= json_encode($plansByStatus) ?>;
    const statusLabels = statusData.map(item => item.status);
    const statusValues = statusData.map(item => parseInt(item.count));
    
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'bar',
        data: {
            labels: statusLabels,
            datasets: [{
                label: 'Plans',
                data: statusValues,
                backgroundColor: [
                    '#667eea',
                    '#764ba2',
                    '#f093fb',
                    '#4facfe'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>

