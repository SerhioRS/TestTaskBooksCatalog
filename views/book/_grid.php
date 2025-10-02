<?php
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;

/** @var yii\data\ActiveDataProvider $dataProvider */
?>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],

        'id',
        'title',
        [
            'label' => 'Авторы',
            'value' => function($model) {
                return implode(', ', \yii\helpers\ArrayHelper::getColumn($model->authors, 'name'));
            }
        ],
        'isbn',

        [
            'class' => 'yii\grid\ActionColumn',
            'header' => 'Действия',
            'template' => '{view} {update} {delete} {subscribe}',
            'buttons' => [
                'view' => fn($url, $model) => Html::a('Просмотр', $url, ['class' => 'btn btn-primary btn-sm']),
                'update' => fn($url, $model) => Html::a('Редактировать', $url, ['class' => 'btn btn-warning btn-sm']),
                'delete' => fn($url, $model) => Html::a('Удалить', $url, [
                    'class' => 'btn btn-danger btn-sm',
                    'data' => [
                        'confirm' => 'Точно удалить?',
                        'method' => 'post',
                    ],
                ]),
                'subscribe' => function ($url, $model) {
                    return Html::a('Подписаться', ['subscription/create', 'book_id' => $model->id], [
                        'class' => 'btn btn-success btn-sm',
                        'data' => [
                            'method' => 'post',
                        ],
                    ]);
                },
            ],
        ],
    ],
]); ?>

