<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\components\services\AuthService;
use app\dto\SignupDto;
use app\dto\LoginDto;

class AuthController extends Controller
{
    private readonly AuthService $authService;

    public function __construct($id, $module, $config = [])
    {
        parent::__construct($id, $module, $config);
        $this->authService = new AuthService();
    }

    public function actionSignup()
    {
        $dto = new SignupDto();

        if ($dto->load(Yii::$app->request->post())) {
            $result = $this->authService->signup($dto);

            if ($result['status']) {
                Yii::$app->session->setFlash('success', $result['message']);
                return $this->redirect(['auth/login']);
            }

            Yii::$app->session->setFlash('error', $result['message']);
        }

        return $this->render('signup', [
            'model' => $dto
        ]);
    }

    public function actionLogin()
    {
        $dto = new LoginDto();

        if ($dto->load(Yii::$app->request->post())) {
            $result = $this->authService->login($dto);

            if ($result['status']) {
                Yii::$app->session->setFlash('success', $result['message']);
                return $this->goHome();
            }

            Yii::$app->session->setFlash('error', $result['message']);
        }

        return $this->render('login', [
            'model' => $dto
        ]);
    }

    public function actionLogout()
    {
        $result = $this->authService->logout();
        Yii::$app->session->setFlash('success', $result['message']);
        return $this->redirect(['auth/login']);
    }
}
