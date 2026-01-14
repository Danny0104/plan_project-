<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%plan}}`.
 */
class m240101_110000_create_plan_table extends Migration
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

        $this->createTable('{{%plan}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'title' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'start_date' => $this->date()->notNull(),
            'end_date' => $this->date()->notNull(),
            'priority' => $this->string(20)->notNull()->defaultValue('Medium'),
            'category' => $this->string(50)->notNull()->defaultValue('Personal'),
            'status' => $this->string(20)->notNull()->defaultValue('Not Started'),
            'progress' => $this->decimal(5, 2)->defaultValue(0),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex(
            '{{%idx-plan-user_id}}',
            '{{%plan}}',
            'user_id'
        );

        $this->addForeignKey(
            '{{%fk-plan-user_id}}',
            '{{%plan}}',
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
        $this->dropForeignKey('{{%fk-plan-user_id}}', '{{%plan}}');
        $this->dropIndex('{{%idx-plan-user_id}}', '{{%plan}}');
        $this->dropTable('{{%plan}}');
    }
}

