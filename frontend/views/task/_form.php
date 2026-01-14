<?php

/* @var $this yii\web\View */
/* @var $model common\models\Task */
/* @var $plan common\models\Plan */
/* @var $form yii\bootstrap5\ActiveForm */

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

?>

<div class="task-form">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'placeholder' => 'Enter task title']) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6, 'placeholder' => 'Describe the task...']) ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'status')->dropDownList(
                \common\models\Task::getStatusOptions(),
                ['prompt' => 'Select Status']
            ) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'progress')->textInput(['type' => 'number', 'step' => '0.01', 'min' => 0, 'max' => 100]) ?>
        </div>
    </div>

    <?= $form->field($model, 'due_date')->input('date') ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['index', 'plan_id' => $plan->id], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

