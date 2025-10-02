<?php
use yii\helpers\Html;

/** @var int $year */
/** @var array $authors */

$this->title = "ТОП-10 авторов за {$year}";
?>
<div class="report">
    <h1><?= Html::encode($this->title) ?></h1>

    <form method="get">
        <label>Год:</label>
        <input type="number" name="year" value="<?= Html::encode($year) ?>" class="form-control" style="width:150px;display:inline-block;">
        <button type="submit" class="btn btn-primary">Показать</button>
    </form>

    <table class="table table-bordered table-striped" style="margin-top:15px;">
        <thead>
        <tr>
            <th>#</th>
            <th>Автор</th>
            <th>Количество книг</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($authors as $index => $author): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= Html::encode($author['name']) ?></td>
                <td><?= Html::encode($author['books_count']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
