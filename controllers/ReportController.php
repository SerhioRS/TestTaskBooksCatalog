<?php
namespace app\controllers;

use yii\web\Controller;
use app\components\services\AuthorService;

class ReportController  extends Controller {
    private readonly AuthorService $authorService;
    public function __construct($id, $module, $config = [])
    {
        parent::__construct($id, $module, $config);
        $this->authorService = new AuthorService();
    }

    public function actionTopAuthorsByYear(?int $year = null, bool $sortDesc = true): string
    {
        if(is_null($year)){
            $year = date('Y');
        }

        $authors = $this->authorService->getTopAuthorsByYear($year, $sortDesc);

        return $this->render('top-authors-by-year', [
            'year' => $year,
            'authors' => $authors,
        ]);
    }
}