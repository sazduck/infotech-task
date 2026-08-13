<?php

namespace app\controllers;

use Yii;
use yii\db\Expression;
use yii\filters\AccessControl;
use yii\web\Controller;
use app\models\Author;

/**
 * Отчёт TOP-10 авторов по количеству книг за год.
 */
class ReportController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index'],
                        'allow' => true,
                        'roles' => ['?', '@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return string
     */
    public function actionIndex(): string
    {
        $year = (int) Yii::$app->request->get('year', date('Y'));

        if ($year < 1000 || $year > 2100) {
            $year = (int) date('Y');
        }

        $authors = Author::find()
            ->select([
                'author.id',
                'author.full_name',
                new Expression('COUNT({{%book_author}}.[[book_id]]) as books_count'),
            ])
            ->innerJoin('{{%book_author}}', '{{%book_author}}.[[author_id]] = {{%author}}.[[id]]')
            ->innerJoin('{{%book}}', '{{%book}}.[[id]] = {{%book_author}}.[[book_id]]')
            ->andWhere(['{{%book}}.[[year]]' => $year])
            ->groupBy(['{{%author}}.[[id]]'])
            ->orderBy(['books_count' => SORT_DESC])
            ->limit(10)
            ->asArray()
            ->all();

        return $this->render('index', [
            'authors' => $authors,
            'year' => $year,
        ]);
    }
}
