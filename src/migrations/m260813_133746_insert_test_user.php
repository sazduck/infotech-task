<?php

use yii\db\Migration;

class m260813_133746_insert_test_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->delete('user', ['username' => 'sergei']);

        $this->insert('user', [
            'username' => 'sergei',
            'auth_key' => Yii::$app->security->generateRandomString(),
            'password_hash' => Yii::$app->security->generatePasswordHash('infotech42'),
            'email' => 'sergei@example.com',
            'status' => 10,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('user', [
            'username' => 'sergei',
        ]);
    }

}
