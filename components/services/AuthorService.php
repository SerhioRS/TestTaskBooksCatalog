<?php
namespace app\components\services;

use app\models\Author;
use yii\db\Query;

class AuthorService extends BaseCrud implements IBaseCrud{
    protected string $modelClass = Author::class;

    public function getTopAuthorsByYear(int $year, bool $sortDesc = true): array{
        $query = new Query();
        return $query->select([
            'a.id',
            'a.name',
            'COUNT(b.id) AS books_count'
        ])->from('authors a')
            ->innerJoin('authors_has_books ab', 'ab.author_id = a.id')
            ->innerJoin('book b', 'b.id = ab.book_id')
            ->where(['b.year' => $year])
            ->groupBy(['a.id', 'a.name'])
            ->orderBy(['books_count' => $sortDesc ? SORT_DESC : SORT_ASC])
            ->limit(10)
            ->all();

    }
}
