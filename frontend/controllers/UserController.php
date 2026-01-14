<?php

namespace frontend\controllers;

use common\models\User;
use common\models\UserProfile;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * UserController handles user profile operations.
 */
class UserController extends Controller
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
            ],
        ];
    }

    /**
     * Displays user profile.
     * @return mixed
     */
    public function actionProfile()
    {
        $user = Yii::$app->user->identity;
        $profile = $user->profile;
        
        if (!$profile) {
            $profile = new UserProfile();
            $profile->user_id = $user->id;
            $profile->save(false);
        }

        if ($profile->load(Yii::$app->request->post()) && $profile->save()) {
            Yii::$app->session->setFlash('success', 'Profile updated successfully!');
            return $this->refresh();
        }

        return $this->render('profile', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }
}

