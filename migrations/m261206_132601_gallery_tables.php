<?php

use yii\db\Migration;

class m261206_132601_gallery_tables extends Migration
{
    public function safeUp()
    {

        $this->createTable('{{%category}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'name' => $this->string(64)->notNull(),
            'created_at' => $this->integer()->notNull(),
        ]);


        $this->createIndex('idx-category-user', '{{%category}}', 'user_id');


        $this->addForeignKey(
            'fk-category-user',
            '{{%category}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE'
        );


        $this->createTable('{{%image}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'category_id' => $this->integer()->null(),
            'title' => $this->string(255)->notNull(),
            'filename' => $this->string(255)->notNull(),
            'is_public' => $this->boolean()->notNull()->defaultValue(false),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-image-user', '{{%image}}', 'user_id');
        $this->createIndex('idx-image-category', '{{%image}}', 'category_id');

        $this->addForeignKey(
            'fk-image-user',
            '{{%image}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE'
        );


        $this->addForeignKey(
            'fk-image-category',
            '{{%image}}',
            'category_id',
            '{{%category}}',
            'id',
            'SET NULL'
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%image}}');
        $this->dropTable('{{%category}}');
    }
}
