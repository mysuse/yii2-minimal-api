<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%users}}`.
 */
class m261223_061157_create_users_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    { 
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            // http://stackoverflow.com/questions/766809/whats-the-difference-between-utf8-general-ci-and-utf8-unicode-ci
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

       $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string()->notNull()->unique(),
            'auth_key' => $this->string(255)->notNull(),
            'password_hash' => $this->string(255)->notNull(),
            'password_reset_token' => $this->string(255)->unique(),
            'verification_token' => $this->string()->defaultValue(null),
            'email' => $this->string()->notNull()->unique(),
            'isbackend'=>$this->boolean()->notNull()->defaultValue(false),
            'accesslevel'=>$this->smallInteger()->notNull()->defaultValue(3), //0-Admin,1=Kasir,2=>Logistik
            'isadmin'=>$this->boolean()->notNull()->defaultValue(false),
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),


        ], $tableOptions);

        $this->insert('user', [
            'id' => 1,
            'username'=>'admin',
            'email' => 'admin@localhost.com',
            'isbackend'=>true,
            'isadmin'=>true,
            'accesslevel'=>0,
            'password_hash'=>\Yii::$app->getSecurity()->generatePasswordHash('admin'),
            'password_reset_token'=>\Yii::$app->getSecurity()->generatePasswordHash('admin'),
            'status'=>10,
            'auth_key'=>\Yii::$app->security->generateRandomString(),
        ]);

        $this->insert('user', [
                'id' => 2,
                'username'=>'kasir',
                'email' => 'operator@localhost.com',
                'isbackend'=>false,
                'isadmin'=>false,
                'accesslevel'=>2,
                'password_hash'=>\Yii::$app->getSecurity()->generatePasswordHash('kasir'),
                'password_reset_token'=>\Yii::$app->getSecurity()->generatePasswordHash('kasir'),
                'status'=>10,
                'auth_key'=>\Yii::$app->security->generateRandomString(),
        ]);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%users}}');
    }
}
