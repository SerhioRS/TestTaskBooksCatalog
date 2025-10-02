<?php
use yii\helpers\Html;

$this->title = $book->title;
?>

<div class="books">
    <h1>Книга - <?= Html::encode($book->title) ?></h1>

    <p><?= Html::a('Редактировать', ['book/update'], ['class' => 'btn btn-success']) ?></p>
    <p><?= Html::a('Удалить', ['book/delete'], ['class' => 'btn btn-success']) ?></p>

    <img src="<?=$book->cover?>" alt="<?=$book->title?>">
    <?foreach ($book->authors as $author):?>
        <li><?=$author->name?></li>
    <?endforeach;?>
</div>
