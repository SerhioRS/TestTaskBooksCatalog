<?php
namespace app\components\services;

use app\dto\BaseDto;
use app\dto\IDto;
use yii\data\ActiveDataProvider;
use yii\db\ActiveRecord;
interface IBaseCrud
{
    public function showList(int $pageSize = 20, int $step = 1): ActiveDataProvider;
    public function getById(int $id): ?ActiveRecord;
    public function create(IDto $dto): array;
    public function update(int $id, IDto $dto): array;
    public function delete(int $id): array;

}