<?php

namespace backend\controllers;

use common\models\User;
use common\models\Plan;
use common\models\Task;
use common\models\Achievement;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;

/**
 * AdminController handles admin panel operations.
 */
class AdminController extends Controller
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
                        'matchCallback' => function ($rule, $action) {
                            return !Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin();
                        },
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
     * Displays admin dashboard with statistics.
     * @return mixed
     */
    public function actionIndex()
    {
        $stats = [
            'totalUsers' => User::find()->count(),
            'totalPlans' => Plan::find()->count(),
            'totalTasks' => Task::find()->count(),
            'totalAchievements' => Achievement::find()->count(),
            'activePlans' => Plan::find()->where(['status' => Plan::STATUS_IN_PROGRESS])->count(),
            'completedPlans' => Plan::find()->where(['status' => Plan::STATUS_COMPLETED])->count(),
        ];

        // Get recent users
        $recentUsers = User::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(10)
            ->all();

        // Get recent plans
        $recentPlans = Plan::find()
            ->with('user')
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(10)
            ->all();

        // Get plans by category
        $plansByCategory = Plan::find()
            ->select(['category', 'COUNT(*) as count'])
            ->groupBy('category')
            ->asArray()
            ->all();

        // Get plans by status
        $plansByStatus = Plan::find()
            ->select(['status', 'COUNT(*) as count'])
            ->groupBy('status')
            ->asArray()
            ->all();

        return $this->render('index', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'recentPlans' => $recentPlans,
            'plansByCategory' => $plansByCategory,
            'plansByStatus' => $plansByStatus,
        ]);
    }

    /**
     * Lists all users.
     * @return mixed
     */
    public function actionUsers()
    {
        $users = User::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('users', [
            'users' => $users,
        ]);
    }

    /**
     * Lists all plans.
     * @return mixed
     */
    public function actionPlans()
    {
        $plans = Plan::find()
            ->with('user')
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('plans', [
            'plans' => $plans,
        ]);
    }
}

