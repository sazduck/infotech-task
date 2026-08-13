<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\Author;

/** @var yii\web\View $this */
/** @var app\models\Book $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="book-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Удалить книгу?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'year',
            'description:ntext',
            'isbn',
            [
                'label' => 'Изображения',
                'format' => 'raw',
                'value' => $model->image
                    ? Html::img($model->image, ['width' => '200', 'alt' => Html::encode($model->title)])
                    : 'Нет изображения',
            ],
            [
                'label' => 'Авторы',
                'value' => $model->authors
                    ? implode(', ', array_map(fn(Author $author): string => $author->full_name, $model->authors))
                    : 'Нет автора',
            ],
        ],
    ]) ?>

</div>
