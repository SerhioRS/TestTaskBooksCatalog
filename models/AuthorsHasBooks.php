<?php
namespace app\models;

use app\components\services\SubscriptionService;
use yii\db\ActiveRecord;
use Yii;

class AuthorsHasBooks extends ActiveRecord
{
    private SubscriptionService $subscriptionService;

    public function __construct($config = [], SubscriptionService $subscriptionService = null)
    {
        parent::__construct($config);
        $this->subscriptionService = $subscriptionService ?? new SubscriptionService();
    }

    public static function tableName(): string
    {
        return '{{%authors_has_books}}';
    }

    public function init(): void
    {
        parent::init();
        $this->on(self::EVENT_AFTER_INSERT, [$this, 'afterInsertHandler']);
    }

    public function getBook()
    {
        return $this->hasOne(Book::class, ['id' => 'book_id']);
    }

    public function getAuthor()
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

    public function afterInsertHandler($event): void
    {
        $message = "У {$this->author->name} вышла новая книга: {$this->book->title}!";
        $this->subscriptionService->sendSubNotifications((int)$this->author_id, $message);
    }
}
