<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%subscription}}`.
 */
class m250930_215800_create_subscription_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%subscription}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'user_id' => $this->integer(),
            'phone' => $this->string(50),
            'token' => $this->string(128)->notNull()->unique(),
            'active' => $this->boolean()->notNull()->defaultValue(true),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey('fk-subscription-author', '{{%subscription}}', 'author_id', '{{%authors}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-subscription-user', '{{%subscription}}', 'user_id', '{{%users}}', 'id', 'CASCADE', 'CASCADE');

        $this->createIndex('index-subscription-author-phone', '{{%subscription}}', ['author_id', 'phone'], true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('index-subscription-author-phone', '{{%subscription}}');
        $this->dropForeignKey('fk-subscription-author', '{{%subscription}}');
        $this->dropForeignKey('fk-subscription-user', '{{%subscription}}');
        $this->dropTable('{{%subscription}}');
    }
}
