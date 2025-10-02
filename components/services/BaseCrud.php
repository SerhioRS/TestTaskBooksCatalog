<?php
namespace app\components\services;

use app\dto\IDto;
use yii\data\ActiveDataProvider;
use yii\db\ActiveRecord;

abstract class BaseCrud implements IBaseCrud
{
    protected string $modelClass;

    public function showList(int $pageSize = 20, int $step = 1): ActiveDataProvider
    {
        $query = $this->modelClass::find();

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $pageSize,
                'page' => max(0, $step - 1)
            ]
        ]);
    }

    public function getById(int $id): ?ActiveRecord
    {
        return $this->modelClass::findOne($id);
    }

    public function create(IDto $dto): array
    {
        if (!$dto->validate()) {
            return [
                'status' => false,
                'errors' => $dto->errors,
                'message' => "Ошибка валидации DTO"
            ];
        }

        /** @var ActiveRecord $model */
        $model = new $this->modelClass();
        $model->attributes = $dto->getAttributes();

        if (!$model->save()) {
            return [
                'status' => false,
                'errors' => $model->errors,
                'message' => "Ошибка при создании"
            ];
        }

        return [
            'status' => true,
            'data' => $model,
            'message' => "Успешно создано"
        ];
    }

    public function update(int $id, IDto $dto): array
    {
        if (!$dto->validate()) {
            return [
                'status' => false,
                'errors' => $dto->errors,
                'message' => "Ошибка валидации DTO"
            ];
        }

        $model = $this->getById($id);

        if (!$model) {
            return [
                'status' => false,
                'message' => "Запись с id {$id} не найдена"
            ];
        }

        $model->attributes = $dto->getAttributes();

        if (!$model->save()) {
            return [
                'status' => false,
                'errors' => $model->errors,
                'message' => "Ошибка при обновлении"
            ];
        }

        return [
            'status' => true,
            'data' => $model,
            'message' => "Успешно обновлено"
        ];
    }

    public function delete(int $id): array
    {
        $model = $this->getById($id);

        if (!$model) {
            return [
                'status' => false,
                'message' => "Запись с id {$id} не найдена"
            ];
        }

        if ($model->delete() === false) {
            return [
                'status' => false,
                'errors' => $model->errors,
                'message' => "Ошибка при удалении"
            ];
        }

        return [
            'status' => true,
            'data' => $id,
            'message' => "Успешно удалено"
        ];
    }
}
