<?php
namespace app\components\services;

use app\components\messages\Sms\Sms;
use app\dto\SubscriptionDto;
use app\models\Author;
use app\models\Subscription;
use Yii;

class SubscriptionService{
    public function addSubscribe(SubscriptionDto $dto): array {
        if (!$dto->validate()) {
            return [
                'status' => false,
                'errors' => $dto->getErrors(),
                'message' => 'Ошибка валидации DTO',
            ];
        }

        $author = Author::findOne($dto->author_id);

        if(!$author){
            return [
                'status' => false,
                'message' => 'нет такого автора'
            ];
        }

        $sub = new Subscription();
        $sub->author_id = $dto->author_id;

        if(!Yii::$app->user->isGuest){
            $sub->user_id = Yii::$app->user->getId();
        }
        else{
            if(is_null($dto->phone)) {
                return [
                    'status' => false,
                    'message' => 'Необходимо указать номер телефона'
                ];
            }

            $sub->phone = $dto->phone;
        }

        if(!$sub->save()){
            return [
                'status' => false,
                'message' => 'Ошибка при сохранении записи'
            ];
        }

        return [
            'status' => true,
            'message' => 'подписка успешно оформлена'
        ];
    }

    private  function getAllByAuthorId(int $authorId){
        return Subscription::find()->where(['author_id' => $authorId])->all();
    }

    public function sendSubNotifications(int $authorId, string $textMessage): void
    {
        $subs = $this->getAllByAuthorId($authorId);

        foreach ($subs as $sub) {
            if (!empty($sub->phone)) {
                Yii::$app->queue->push(new \app\jobs\SmsNotificationJob([
                    'message' => $textMessage,
                    'to' => $sub->phone,
                ]));
            }
        }
    }


}