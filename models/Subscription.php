<?php
namespace app\models;

use yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

class Subscription extends ActiveRecord{
    public static function tableName(): string{
        return '{{%subscription}}';
    }

    public function validateUserOrGuest(string $attr, $params): void{
        if(empty($this->user_id) && empty($this->phone)){
            $this->addError($attr, 'У не авторизованого пользователя должен быть указан номер телефона');
        }
    }

    public function rules(): array
    {
        return [
            [['author_id'], 'required'],
            ['phone', 'match', 'pattern' => '/^[0-9+\-\s\(\)]+$/', 'message' => 'Неверный формат телефонного номера'],
            ['user_id', 'validateUserOrGuest'],
            ['token', 'string', 'max' => 128],
            ['token', 'required'],
            ['token', 'unique'],
            ['active', 'boolean'],
            [['created_at', 'updated_at', 'author_id', 'user_id'], 'integer'],
        ];
    }

    public function getAuthor(): ActiveQuery{
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

    public function getUser(): ActiveQuery{
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function beforeValidate(): bool{
        if(!parent::beforeValidate()) return false;

            if(empty($this->token)){
                $this->token = bin2hex(random_bytes(16));
            }

            $nowTime = time();

            if($this->isNewRecord){
                $this->created_at = $nowTime;
            }

            $this->updated_at = $nowTime;

            return true;
    }
}