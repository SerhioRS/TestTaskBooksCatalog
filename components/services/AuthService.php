<?php
namespace app\components\services;

use app\dto\SignupDto;
use app\dto\LoginDto;
use app\models\User;
use Yii;

class AuthService
{
    public function signup(SignupDto $dto): array
    {
        if (!$dto->validate()) {
            return [
                'status' => false,
                'message' => 'Ошибка валидации',
                'errors' => $dto->getErrors(),
            ];
        }

        $user = new User();
        $user->username = $dto->username;
        $user->setPassword($dto->password);
        $user->generateAuthKey();

        if (!$user->save()) {
            return [
                'status' => false,
                'message' => 'Ошибка сохранения пользователя',
                'errors' => $user->errors,
            ];
        }

        return [
            'status' => true,
            'message' => "Пользователь {$user->username} успешно зарегистрирован!",
            'data' => ['id' => $user->id, 'username' => $user->username],
        ];
    }

    public function login(LoginDto $dto): array
    {
        if (!$dto->validate()) {
            return [
                'status' => false,
                'message' => 'Ошибка валидации',
                'errors' => $dto->getErrors(),
            ];
        }

        $user = User::findByUsername($dto->username);

        if (!$user || !$user->validatePassword($dto->password)) {
            return [
                'status' => false,
                'message' => 'Неверный логин или пароль',
            ];
        }

        Yii::$app->user->login($user);

        return [
            'status' => true,
            'message' => "Добро пожаловать, {$user->username}!",
            'data' => ['id' => $user->id, 'username' => $user->username],
        ];
    }

    public function logout(): array
    {
        Yii::$app->user->logout();
        return [
            'status' => true,
            'message' => 'Вы вышли из системы.',
        ];
    }
}
