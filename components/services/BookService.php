<?php
namespace app\components\services;

use app\components\isbn\Isbn;
use app\dto\BookDto;
use app\dto\IDto;
use app\models\Book;
use yii\data\ActiveDataProvider;
use Yii;
use yii\db\ActiveRecord;

class BookService extends BaseCrud implements IBaseCrud{

    protected string $modelClass = Book::class;

    public function create(IDto $dto): array {

        /** @var BookDto $dto */
        if (!$dto->validate()) {
            return [
                'status' => false,
                'errors' => $dto->errors,
                'message' => "Ошибка валидации"
            ];
        }

        $book = new Book();
        $book->title = $dto->title;
        $book->description = $dto->description;
        $book->year = $dto->year;
        $book->cover = $dto->cover;
        $book->authorsIds = $dto->authorsIds;
        $book->isbn = Isbn::generate();

        if (!$book->save()) {
            return ['status' => false, 'errors' => $book->errors];
        }

        return ['status' => true, 'data' => $book];
    }

    public function getByIdWithAuthors(int $id): ActiveRecord{
        return Book::find()
            ->where(['id' => $id])
            ->with('authors')
            ->one();
    }

    public function update(int $id, IDto $dto): array
    {
        /** @var BookDto $dto */
        if (!$dto->validate()) {
            return ['status' => false, 'errors' => $dto->errors];
        }

        $book = Book::findOne($id);
        if (!$book) {
            return ['status' => false, 'message' => 'Книга не найдена'];
        }

        $book->title = $dto->title;
        $book->description = $dto->description;
        $book->year = $dto->year;
        $book->cover = $dto->cover;
        $book->authorsIds = $dto->authorsIds;

        if (!$book->save()) {
            return ['status' => false, 'errors' => $book->errors];
        }

        return ['status' => true, 'data' => $book];
    }

}