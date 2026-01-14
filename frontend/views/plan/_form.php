<?php

/* @var $this yii\web\View */
/* @var $model common\models\Plan */
/* @var $form yii\bootstrap5\ActiveForm */

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

?>

<div class="plan-form">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'placeholder' => 'Enter plan title']) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6, 'placeholder' => 'Describe your plan...']) ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'start_date')->input('date') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'end_date')->input('date') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'priority')->dropDownList(
                \common\models\Plan::getPriorityOptions(),
                ['prompt' => 'Select Priority']
            ) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'category')->dropDownList(
                \common\models\Plan::getCategoryOptions(),
                ['prompt' => 'Select Category']
            ) ?>
        </div>
    </div>

    <?= $form->field($model, 'status')->dropDownList(
        \common\models\Plan::getStatusOptions(),
        ['prompt' => 'Select Status']
    ) ?>

    <?= $form->field($model, 'progress')->textInput(['type' => 'number', 'step' => '0.01', 'min' => 0, 'max' => 100]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

