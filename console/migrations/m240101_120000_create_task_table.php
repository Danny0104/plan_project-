<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%task}}`.
 */
class m240101_120000_create_task_table extends Migration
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

        $this->createTable('{{%task}}', [
            'id' => $this->primaryKey(),
            'plan_id' => $this->integer()->notNull(),
            'title' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'status' => $this->string(20)->notNull()->defaultValue('Not Started'),
            'progress' => $this->decimal(5, 2)->defaultValue(0),
            'due_date' => $this->date(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex(
            '{{%idx-task-plan_id}}',
            '{{%task}}',
            'plan_id'
        );

        $this->addForeignKey(
            '{{%fk-task-plan_id}}',
            '{{%task}}',
            'plan_id',
            '{{%plan}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('{{%fk-task-plan_id}}', '{{%task}}');
        $this->dropIndex('{{%idx-task-plan_id}}', '{{%task}}');
        $this->dropTable('{{%task}}');
    }
}

