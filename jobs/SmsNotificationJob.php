<?php
namespace app\jobs;

use yii\base\BaseObject;
use yii\queue\JobInterface;
use app\components\messages\Sms\Sms;

class SmsNotificationJob extends BaseObject implements JobInterface{
    public string $message;
    public string $to;

    public function execute($queue)
    {
        $sms = new Sms();
        $sms->buildMessage($this->to, $this->message);
        $sms->send();
    }
}