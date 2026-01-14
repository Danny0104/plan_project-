<?php

/* @var $this yii\web\View */
/* @var $users common\models\User[] */

use yii\helpers\Html;

$this->title = 'All Users';
$this->params['breadcrumbs'][] = ['label' => 'Admin', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-users">
    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

    <div class="card shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-white">
            <h5 class="mb-0">User List</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= $user->id ?></td>
                                <td><?= Html::encode($user->username) ?></td>
                                <td><?= Html::encode($user->email) ?></td>
                                <td>
                                    <span class="badge bg-<?= $user->role === 'admin' ? 'danger' : 'primary' ?>">
                                        <?= Html::encode(ucfirst($user->role)) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $user->status === 10 ? 'success' : 'secondary' ?>">
                                        <?= $user->status === 10 ? 'Active' : 'Inactive' ?>
                                    </span>
                                </td>
                                <td><?= Yii::$app->formatter->asDatetime($user->created_at) ?></td>
                                <td>-</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

