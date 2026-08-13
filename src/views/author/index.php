<?php

use app\models\Author;
use yii\helpers\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\AuthorSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Авторы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить автора', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'full_name',
            [
                'label' => 'Действия',
                'format' => 'raw',
                'value' => function (Author $model): string {
                    $buttons = Html::a('Подробнее', ['view', 'id' => $model->id], ['class' => 'btn btn-primary btn-xs']);

                    if (Yii::$app->user->isGuest) {
                        $buttons .= ' ' . Html::a('Подписаться', ['subscribe', 'id' => $model->id], ['class' => 'btn btn-success btn-xs']);
                    }

                    if (!Yii::$app->user->isGuest) {
                        $buttons .= ' ' . Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-warning btn-xs']);
                        $buttons .= ' ' . Html::a('Удалить', ['delete', 'id' => $model->id], [
                            'class' => 'btn btn-danger btn-xs',
                            'data' => [
                                'confirm' => 'Удалить автора?',
                                'method' => 'post',
                            ],
                        ]);
                    }

                    return $buttons;
                },
            ],
        ],
    ]); ?>




</div>
