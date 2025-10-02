<?php
namespace app\controllers;

use app\components\services\SubscriptionService;
use app\dto\SubscriptionDto;
use Yii;
use yii\web\Controller;
use yii\web\Response;

class SubscriptionController extends Controller
{
    private readonly SubscriptionService $subService;

    public function __construct($id, $module, $config = [])
    {
        parent::__construct($id, $module, $config);
        $this->subService = new SubscriptionService();
    }

    public function actionCreate()
    {
        $request = Yii::$app->request;

        if (!$request->isPost) {
            return ['status' => false, 'message' => 'Только POST-запрос'];
        }

        $dto = new SubscriptionDto();
        $dto->load($request->post(), '');

        return $this->subService->addSubscribe($dto);
    }
}
