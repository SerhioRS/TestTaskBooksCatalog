<?php
namespace app\models;

use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

class Book extends ActiveRecord {

    public array $authorsIds = [];
    public static function tableName() {
        return '{{%book}}';
    }

    public function rules(): array{
        return [
            [['title', 'year', 'isbn'], 'required'],
            ['description', 'string'],
            ['year', 'integer'],
            ['isbn', 'string', 'max' => 13],
            ['cover', 'string', 'max' => 1024],
        ];
    }

    public function getAuthors(): ActiveQuery{
        return $this->hasMany(Author::class, ['id' => 'author_id'])->viaTable('{{%authors_has_books}}', ['book_id' => 'id']);
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if (!empty($this->authorsIds)) {
            Yii::$app->db->transaction(function (){
               AuthorsHasBooks::deleteAll(['book_id' => $this->id]);

               foreach ($this->authorsIds as $authorId) {
                   $rest = new AuthorsHasBooks([
                       'book_id' => $this->id,
                       'author_id' => $authorId
                   ]);
               }
               if(!$rest->save(false)){
                   throw new \RuntimeException('Транзакция неудачна');
               }
            });





            Yii::$app->db->createCommand()
                ->delete('{{%authors_has_books}}', ['book_id' => $this->id])
                ->execute();

            foreach ($this->authorsIds as $authorId) {
                Yii::$app->db->createCommand()->insert('{{%authors_has_books}}', [
                    'author_id' => $authorId,
                    'book_id'   => $this->id,
                ])->execute();
            }
        }
    }
}
