<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
/* @var $profile common\models\UserProfile */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\DetailView;

$this->title = 'My Profile';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="user-profile">
    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4" style="border-radius: 15px;">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div style="width: 150px; height: 150px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 4rem; color: white;">
                            <?= strtoupper(substr($profile->first_name ?: $user->username, 0, 1)) ?>
                        </div>
                    </div>
                    <h4><?= Html::encode($profile->fullName) ?></h4>
                    <p class="text-muted">@<?= Html::encode($user->username) ?></p>
                    <p class="text-muted"><?= Html::encode($user->email) ?></p>
                </div>
            </div>

            <div class="card shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Account Information</h5>
                </div>
                <div class="card-body">
                    <?= DetailView::widget([
                        'model' => $user,
                        'attributes' => [
                            'username',
                            'email',
                            [
                                'attribute' => 'role',
                                'value' => function($model) {
                                    return Html::tag('span', ucfirst($model->role), ['class' => 'badge bg-primary']);
                                },
                                'format' => 'raw',
                            ],
                            'created_at:datetime',
                        ],
                    ]) ?>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
                    <h5 class="mb-0">Edit Profile</h5>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($profile, 'first_name')->textInput(['maxlength' => true]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($profile, 'last_name')->textInput(['maxlength' => true]) ?>
                        </div>
                    </div>

                    <?= $form->field($profile, 'bio')->textarea(['rows' => 6]) ?>

                    <div class="form-group">
                        <?= Html::submitButton('Update Profile', ['class' => 'btn btn-primary']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

