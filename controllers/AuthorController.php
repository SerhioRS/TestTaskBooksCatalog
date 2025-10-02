<?php
namespace app\controllers;

use app\components\services\AuthorService;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use Yii;
use app\dto\AuthorDto;

class AuthorController extends Controller
{
    private readonly AuthorService $authorService;

    public function __construct($id, $module, $config = [])
    {
        parent::__construct($id, $module, $config);
        $this->authorService = new AuthorService();
    }

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['@', '?'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['@'],
                        'matchCallback' => function () {
                            return Yii::$app->user->identity->role === 'user';
                        }
                    ]
                ]
            ]
        ];
    }



    public function actionIndex()
    {
        $dataProvider = $this->authorService->showList();
        return [
            'status' => true,
            'data' => $dataProvider->getModels(),
            'totalCount' => $dataProvider->getTotalCount()
        ];
    }

    public function actionView(int $id)
    {
        $author = $this->authorService->getById($id);
        if (!$author) {
            throw new NotFoundHttpException("Автор не найден");
        }
        return [
            'status' => true,
            'data' => $author
        ];
    }

    public function actionCreate()
    {
        if (!Yii::$app->request->isPost) {
            return ['status' => false, 'message' => 'Только POST-запрос'];
        }

        $dto = new AuthorDto();
        $dto->load(Yii::$app->request->post(), '');

        return $this->authorService->create($dto);
    }

    public function actionUpdate(int $id)
    {
        if (!Yii::$app->request->isPost) {
            return ['status' => false, 'message' => 'Только POST-запрос'];
        }

        $dto = new AuthorDto();
        $dto->load(Yii::$app->request->post(), '');

        return $this->authorService->update($id, $dto);
    }

    public function actionDelete(int $id)
    {
        return $this->authorService->delete($id);
    }
}
