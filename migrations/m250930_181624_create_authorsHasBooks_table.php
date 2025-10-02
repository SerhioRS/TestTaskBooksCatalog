<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%authors_has_books}}`.
 */
class m250930_181624_create_authorsHasBooks_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%authors_has_books}}', [
            'book_id' => $this->integer()->notNull(),
            'author_id' => $this->integer()->notNull(),
        ]);

        $this->addPrimaryKey('pk-authors_has_books','{{%authors_has_books}}', ['book_id', 'author_id']);
        $this->createIndex('index-authors_has_books-book_id', '{{%authors_has_books}}', 'book_id');
        $this->createIndex('index-authors_has_books-author_id', '{{%authors_has_books}}', 'author_id');
        $this->addForeignKey('fk-authors_has_books-book_id', '{{%authors_has_books}}', 'book_id', '{{%book}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-authors_has_books-author_id', '{{%authors_has_books}}', 'author_id', '{{%authors}}', 'id', 'CASCADE', 'CASCADE');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-authors_has_books-book_id', '{{%authors_has_books}}');
        $this->dropForeignKey('fk-authors_has_books-author_id', '{{%authors_has_books}}');

        $this->dropIndex('index-authors_has_books-book_id', '{{%authors_has_books}}');
        $this->dropIndex('index-authors_has_books-author_id', '{{%authors_has_books}}');

        $this->dropTable('{{%authors_has_books}}');
    }
}
