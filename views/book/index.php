<?php
use yii\helpers\Html;

$this->title = "Книжный каталог";
?>

<div class="books">
    <h1>Страница - <?= Html::encode($this->title) ?></h1>

    <p><?= Html::a('Добавить книгу', ['book/create'], ['class' => 'btn btn-success']) ?></p>

    <?= $this->render('_grid', [
        'dataProvider' => $dataProvider,
    ]) ?>
</div>
