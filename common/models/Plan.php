<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "{{%plan}}".
 *
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string|null $description
 * @property string $start_date
 * @property string $end_date
 * @property string $priority
 * @property string $category
 * @property string $status
 * @property float $progress
 * @property int $created_at
 * @property int $updated_at
 *
 * @property User $user
 * @property Task[] $tasks
 */
class Plan extends ActiveRecord
{
    const PRIORITY_HIGH = 'High';
    const PRIORITY_MEDIUM = 'Medium';
    const PRIORITY_LOW = 'Low';

    const STATUS_NOT_STARTED = 'Not Started';
    const STATUS_IN_PROGRESS = 'In Progress';
    const STATUS_COMPLETED = 'Completed';
    const STATUS_CANCELLED = 'Cancelled';

    const CATEGORY_WORK = 'Work';
    const CATEGORY_PERSONAL = 'Personal';
    const CATEGORY_FITNESS = 'Fitness';
    const CATEGORY_EDUCATION = 'Education';
    const CATEGORY_HEALTH = 'Health';
    const CATEGORY_FINANCE = 'Finance';
    const CATEGORY_TRAVEL = 'Travel';
    const CATEGORY_OTHER = 'Other';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%plan}}';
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
            [['user_id', 'title', 'start_date', 'end_date'], 'required'],
            [['user_id', 'created_at', 'updated_at'], 'integer'],
            [['description'], 'string'],
            [['start_date', 'end_date'], 'safe'],
            [['progress'], 'number', 'min' => 0, 'max' => 100],
            [['title'], 'string', 'max' => 255],
            [['priority', 'status'], 'string', 'max' => 20],
            [['category'], 'string', 'max' => 50],
            [['priority'], 'in', 'range' => [self::PRIORITY_HIGH, self::PRIORITY_MEDIUM, self::PRIORITY_LOW]],
            [['status'], 'in', 'range' => [self::STATUS_NOT_STARTED, self::STATUS_IN_PROGRESS, self::STATUS_COMPLETED, self::STATUS_CANCELLED]],
            [['end_date'], 'compare', 'compareAttribute' => 'start_date', 'operator' => '>='],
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
            'user_id' => 'User ID',
            'title' => 'Title',
            'description' => 'Description',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'priority' => 'Priority',
            'category' => 'Category',
            'status' => 'Status',
            'progress' => 'Progress (%)',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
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
     * Gets query for [[Tasks]].
     *
     * @return ActiveQuery
     */
    public function getTasks()
    {
        return $this->hasMany(Task::class, ['plan_id' => 'id']);
    }

    /**
     * Calculate progress based on tasks
     */
    public function calculateProgress()
    {
        $tasks = $this->tasks;
        if (empty($tasks)) {
            return $this->progress;
        }

        $totalProgress = 0;
        foreach ($tasks as $task) {
            $totalProgress += $task->progress;
        }

        $this->progress = round($totalProgress / count($tasks), 2);
        $this->save(false);
        return $this->progress;
    }

    /**
     * Get priority options
     * @return array
     */
    public static function getPriorityOptions()
    {
        return [
            self::PRIORITY_HIGH => 'High',
            self::PRIORITY_MEDIUM => 'Medium',
            self::PRIORITY_LOW => 'Low',
        ];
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
            self::STATUS_CANCELLED => 'Cancelled',
        ];
    }

    /**
     * Get category options
     * @return array
     */
    public static function getCategoryOptions()
    {
        return [
            self::CATEGORY_WORK => 'Work',
            self::CATEGORY_PERSONAL => 'Personal',
            self::CATEGORY_FITNESS => 'Fitness',
            self::CATEGORY_EDUCATION => 'Education',
            self::CATEGORY_HEALTH => 'Health',
            self::CATEGORY_FINANCE => 'Finance',
            self::CATEGORY_TRAVEL => 'Travel',
            self::CATEGORY_OTHER => 'Other',
        ];
    }
}

