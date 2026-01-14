<?php

namespace console\controllers;

use common\models\User;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

/**
 * User management console commands
 */
class UserController extends Controller
{
    /**
     * Creates an admin user
     * Usage: php yii user/create-admin [username] [password] [email]
     */
    public function actionCreateAdmin($username = 'admin', $password = 'password', $email = 'admin@example.com')
    {
        // Check if user already exists
        $user = User::find()->where(['username' => $username])->one();
        
        if ($user) {
            $this->stdout("User '$username' already exists. Updating to admin...\n", \yii\helpers\Console::FG_YELLOW);
            $user->role = User::ROLE_ADMIN;
            $user->status = User::STATUS_ACTIVE;
            $user->setPassword($password);
            if ($user->save()) {
                $this->stdout("User '$username' updated to admin successfully!\n", \yii\helpers\Console::FG_GREEN);
                return ExitCode::OK;
            } else {
                $this->stdout("Failed to update user. Errors: " . print_r($user->errors, true) . "\n", \yii\helpers\Console::FG_RED);
                return ExitCode::DATAERR;
            }
        }

        // Create new user
        $user = new User();
        $user->username = $username;
        $user->email = $email;
        $user->status = User::STATUS_ACTIVE;
        $user->role = User::ROLE_ADMIN;
        $user->setPassword($password);
        $user->generateAuthKey();

        if ($user->save()) {
            $this->stdout("Admin user '$username' created successfully!\n", \yii\helpers\Console::FG_GREEN);
            $this->stdout("Username: $username\n", \yii\helpers\Console::FG_CYAN);
            $this->stdout("Password: $password\n", \yii\helpers\Console::FG_CYAN);
            $this->stdout("Email: $email\n", \yii\helpers\Console::FG_CYAN);
            return ExitCode::OK;
        } else {
            $this->stdout("Failed to create user. Errors: " . print_r($user->errors, true) . "\n", \yii\helpers\Console::FG_RED);
            return ExitCode::DATAERR;
        }
    }

    /**
     * Creates a generic user
     * Usage: php yii user/create-user [username] [password] [email] [role=user]
     */
    public function actionCreateUser($username, $password, $email, $role = User::ROLE_USER)
    {
        $existing = User::find()->where(['username' => $username])->one();
        if ($existing) {
            $this->stdout("User '$username' already exists.\n", \yii\helpers\Console::FG_YELLOW);
            return ExitCode::DATAERR;
        }

        $user = new User();
        $user->username = $username;
        $user->email = $email;
        $user->status = User::STATUS_ACTIVE;
        $user->role = $role;
        $user->setPassword($password);
        $user->generateAuthKey();

        if ($user->save()) {
            $this->stdout("User '$username' created successfully!\n", \yii\helpers\Console::FG_GREEN);
            $this->stdout("Username: $username\nPassword: $password\nEmail: $email\nRole: $role\n", \yii\helpers\Console::FG_CYAN);
            return ExitCode::OK;
        }

        $this->stdout("Failed to create user. Errors: " . print_r($user->errors, true) . "\n", \yii\helpers\Console::FG_RED);
        return ExitCode::DATAERR;
    }
}

