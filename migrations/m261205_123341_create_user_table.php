<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user}}`.
 */
class m261205_123341_create_user_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string(32)->notNull()->unique(),
            'name' => $this->string(64)->notNull(),
            'password_hash' => $this->string(255)->notNull(),
            'email' => $this->string(255)->notNull()->unique(),
            'created_at' => $this->integer()->notNull(),
            'is_admin' => $this->boolean()->notNull()->defaultValue(false),
        ]);


        $this->createIndex('idx-user-email', '{{%user}}', 'email');
    }

    public function safeDown()
    {
        $this->dropTable('{{%user}}');
    }
}
