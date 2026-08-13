<?php

use yii\helpers\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\BookSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Книги';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить книгу', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',
            'year',
            'description:ntext',
            'isbn',
            [
                'label' => 'Авторы',
                'format' => 'raw',
                'value' => function (\app\models\Book $model): string {
                    return implode('; ', array_map(
                        fn(\app\models\Author $author) => Html::encode($author->full_name),
                        $model->authors
                    )) ?: 'No authors';
                },
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'value' => function (\app\models\Book $model): string {
                    $buttons = Html::a('Подробнее', ['view', 'id' => $model->id], [
                        'class' => 'btn btn-primary btn-xs',
                    ]);
                    if (!Yii::$app->user->isGuest) {
                        $buttons .= ' ' . Html::a('Изменить', ['update', 'id' => $model->id], [
                            'class' => 'btn btn-warning btn-xs',
                        ]);

                        $buttons .= ' ' . Html::a('Удалить', ['delete', 'id' => $model->id], [
                            'class' => 'btn btn-danger btn-xs',
                            'data' => [
                                'confirm' => 'Удалить?',
                                'method' => 'post',
                            ],
                        ]);
                    }

                    return $buttons;
                },
            ]
        ],
    ]); ?>


</div>
