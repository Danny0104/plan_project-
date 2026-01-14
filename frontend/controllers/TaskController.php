<?php

namespace frontend\controllers;

use common\models\Task;
use common\models\Plan;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * TaskController implements the CRUD actions for Task model.
 */
class TaskController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Task models for a plan.
     * @param integer $plan_id
     * @return mixed
     */
    public function actionIndex($plan_id)
    {
        $plan = Plan::findOne($plan_id);
        if (!$plan || $plan->user_id != Yii::$app->user->id) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        $tasks = Task::find()
            ->where(['plan_id' => $plan_id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('index', [
            'plan' => $plan,
            'tasks' => $tasks,
        ]);
    }

    /**
     * Displays a single Task model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Ensure user owns the plan this task belongs to
        if ($model->plan->user_id != Yii::$app->user->id) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new Task model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @param integer $plan_id
     * @return mixed
     */
    public function actionCreate($plan_id)
    {
        $plan = Plan::findOne($plan_id);
        if (!$plan || $plan->user_id != Yii::$app->user->id) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        $model = new Task();
        $model->plan_id = $plan_id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Task created successfully!');
            return $this->redirect(['index', 'plan_id' => $plan_id]);
        }

        return $this->render('create', [
            'model' => $model,
            'plan' => $plan,
        ]);
    }

    /**
     * Updates an existing Task model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Ensure user owns the plan this task belongs to
        if ($model->plan->user_id != Yii::$app->user->id) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Task updated successfully!');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Task model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Ensure user owns the plan this task belongs to
        if ($model->plan->user_id != Yii::$app->user->id) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        $planId = $model->plan_id;
        $model->delete();
        Yii::$app->session->setFlash('success', 'Task deleted successfully!');

        return $this->redirect(['index', 'plan_id' => $planId]);
    }

    /**
     * Finds the Task model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Task the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Task::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}

