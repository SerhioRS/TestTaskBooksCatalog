<?php
namespace app\models;

use Yii;
use yii\base\Model;

class SignupForm extends Model
{
    public string $username;
    public string $password;

    public function rules(): array
    {
        return [
            [['username', 'password'], 'required'],
            ['username', 'string', 'min' => 3, 'max' => 50],
            ['username', 'unique', 'targetClass' => User::class, 'message' => 'Такой пользователь уже есть'],
            ['password', 'string', 'min' => 6],
        ];
    }

    public function signup(): ?User
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new User();
        $user->username = $this->username;
        $user->password_hash = Yii::$app->security->generatePasswordHash($this->password);
        $user->auth_key = Yii::$app->security->generateRandomString();
        $user->created_at = time();
        $user->updated_at = time();

        return $user->save() ? $user : null;
    }
}
