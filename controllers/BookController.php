<?php
namespace app\controllers;

use app\components\services\BookService;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use Yii;
use app\dto\BookDto;

class BookController extends Controller
{
    private readonly BookService $bookService;

    public function __construct($id, $module, $config = [])
    {
        parent::__construct($id, $module, $config);
        $this->bookService = new BookService();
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
        $dataProvider = $this->bookService->showList();
        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    public function actionView(int $id)
    {
        $book = $this->bookService->getByIdWithAuthors($id);
        if (!$book) {
            throw new NotFoundHttpException("Книга не найдена");
        }

        return $this->render('view', ['book' => $book]);
    }

    public function actionCreate()
    {
        if (!Yii::$app->request->isPost) {
            return ['status' => false, 'message' => 'Только POST-запрос'];
        }

        $dto = new BookDto();
        $dto->load(Yii::$app->request->post(), '');

        return $this->bookService->create($dto);
    }

    public function actionUpdate(int $id)
    {
        if (!Yii::$app->request->isPost) {
            return ['status' => false, 'message' => 'Только POST-запрос'];
        }

        $dto = new BookDto();
        $dto->load(Yii::$app->request->post(), '');

        return $this->bookService->update($id, $dto);
    }

    public function actionDelete(int $id)
    {
        return $this->bookService->delete($id);
    }
}
