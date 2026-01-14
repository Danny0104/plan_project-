<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%achievement}}`.
 */
class m240101_130000_create_achievement_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%achievement}}', [
            'id' => $this->primaryKey(),
            'plan_id' => $this->integer()->notNull(),
            'task_id' => $this->integer(),
            'user_id' => $this->integer()->notNull(),
            'title' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'achieved_at' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex(
            '{{%idx-achievement-plan_id}}',
            '{{%achievement}}',
            'plan_id'
        );

        $this->createIndex(
            '{{%idx-achievement-task_id}}',
            '{{%achievement}}',
            'task_id'
        );

        $this->createIndex(
            '{{%idx-achievement-user_id}}',
            '{{%achievement}}',
            'user_id'
        );

        $this->addForeignKey(
            '{{%fk-achievement-plan_id}}',
            '{{%achievement}}',
            'plan_id',
            '{{%plan}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            '{{%fk-achievement-task_id}}',
            '{{%achievement}}',
            'task_id',
            '{{%task}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            '{{%fk-achievement-user_id}}',
            '{{%achievement}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('{{%fk-achievement-user_id}}', '{{%achievement}}');
        $this->dropForeignKey('{{%fk-achievement-task_id}}', '{{%achievement}}');
        $this->dropForeignKey('{{%fk-achievement-plan_id}}', '{{%achievement}}');
        $this->dropIndex('{{%idx-achievement-user_id}}', '{{%achievement}}');
        $this->dropIndex('{{%idx-achievement-task_id}}', '{{%achievement}}');
        $this->dropIndex('{{%idx-achievement-plan_id}}', '{{%achievement}}');
        $this->dropTable('{{%achievement}}');
    }
}

