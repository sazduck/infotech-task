<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $authors */
/** @var int $year */

$this->title = 'Топ 10 авторов';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="report-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <form method="get" action="<?= Url::to(['report/index']) ?>" class="form-inline" style="margin-bottom: 20px;">
        <div class="form-group">
            <label for="year" style="margin-right: 10px;">Год:</label>
            <input type="number" id="year" name="year" value="<?= Html::encode($year) ?>" min="1000" max="2100" class="form-control" style="width: 100px; display: inline-block;">
            <button type="submit" class="btn btn-primary" style="margin-left: 10px;">Show</button>
        </div>
    </form>

    <?php if (empty($authors)): ?>
        <p>Нет данных за <?= Html::encode($year) ?>.</p>
    <?php else: ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Author</th>
                    <th>Books Count</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($authors as $index => $author): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= Html::encode($author['full_name']) ?></td>
                        <td><?= Html::encode($author['books_count']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>
