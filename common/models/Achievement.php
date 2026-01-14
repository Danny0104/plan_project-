<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "{{%achievement}}".
 *
 * @property int $id
 * @property int $plan_id
 * @property int|null $task_id
 * @property int $user_id
 * @property string $title
 * @property string|null $description
 * @property int $achieved_at
 * @property int $created_at
 *
 * @property Plan $plan
 * @property Task $task
 * @property User $user
 */
class Achievement extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%achievement}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['plan_id', 'user_id', 'title', 'achieved_at'], 'required'],
            [['plan_id', 'task_id', 'user_id', 'achieved_at', 'created_at'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['plan_id'], 'exist', 'skipOnError' => true, 'targetClass' => Plan::class, 'targetAttribute' => ['plan_id' => 'id']],
            [['task_id'], 'exist', 'skipOnError' => true, 'targetClass' => Task::class, 'targetAttribute' => ['task_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'plan_id' => 'Plan ID',
            'task_id' => 'Task ID',
            'user_id' => 'User ID',
            'title' => 'Title',
            'description' => 'Description',
            'achieved_at' => 'Achieved At',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Plan]].
     *
     * @return ActiveQuery
     */
    public function getPlan()
    {
        return $this->hasOne(Plan::class, ['id' => 'plan_id']);
    }

    /**
     * Gets query for [[Task]].
     *
     * @return ActiveQuery
     */
    public function getTask()
    {
        return $this->hasOne(Task::class, ['id' => 'task_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * Before save, set achieved_at to current timestamp if not set
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord && empty($this->achieved_at)) {
                $this->achieved_at = time();
            }
            return true;
        }
        return false;
    }
}

