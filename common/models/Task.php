<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "{{%task}}".
 *
 * @property int $id
 * @property int $plan_id
 * @property string $title
 * @property string|null $description
 * @property string $status
 * @property float $progress
 * @property string|null $due_date
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Plan $plan
 */
class Task extends ActiveRecord
{
    const STATUS_NOT_STARTED = 'Not Started';
    const STATUS_IN_PROGRESS = 'In Progress';
    const STATUS_COMPLETED = 'Completed';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%task}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['plan_id', 'title'], 'required'],
            [['plan_id', 'created_at', 'updated_at'], 'integer'],
            [['description'], 'string'],
            [['due_date'], 'safe'],
            [['progress'], 'number', 'min' => 0, 'max' => 100],
            [['title'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 20],
            [['status'], 'in', 'range' => [self::STATUS_NOT_STARTED, self::STATUS_IN_PROGRESS, self::STATUS_COMPLETED]],
            [['plan_id'], 'exist', 'skipOnError' => true, 'targetClass' => Plan::class, 'targetAttribute' => ['plan_id' => 'id']],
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
            'title' => 'Title',
            'description' => 'Description',
            'status' => 'Status',
            'progress' => 'Progress (%)',
            'due_date' => 'Due Date',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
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
     * After save, update plan progress
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        if ($this->plan) {
            $this->plan->calculateProgress();
        }
    }

    /**
     * After delete, update plan progress
     */
    public function afterDelete()
    {
        parent::afterDelete();
        if ($this->plan) {
            $this->plan->calculateProgress();
        }
    }

    /**
     * Get status options
     * @return array
     */
    public static function getStatusOptions()
    {
        return [
            self::STATUS_NOT_STARTED => 'Not Started',
            self::STATUS_IN_PROGRESS => 'In Progress',
            self::STATUS_COMPLETED => 'Completed',
        ];
    }
}

