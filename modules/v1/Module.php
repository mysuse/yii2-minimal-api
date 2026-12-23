<?php

namespace app\modules\v1;
use Yii;
use yii\web\Response;
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'app\modules\v1\controllers';

    public function init()
    {
        parent::init();
        // custom initialization code goes here
        // Force all responses in this module to be JSON
        Yii::$app->response->format = Response::FORMAT_JSON;
    }
}