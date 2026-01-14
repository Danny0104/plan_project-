<?php

use yii\db\Migration;

/**
 * Handles adding role column to table `{{%user}}`.
 */
class m240101_140000_add_role_to_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%user}}', 'role', $this->string(20)->notNull()->defaultValue('user'));
        $this->createIndex('{{%idx-user-role}}', '{{%user}}', 'role');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('{{%idx-user-role}}', '{{%user}}');
        $this->dropColumn('{{%user}}', 'role');
    }
}

