<?php

namespace app\modules\v1\controllers;

use yii\rest\Controller;
use yii\filters\ContentNegotiator;
use yii\web\Response;

class SiteController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator'] = [
            'class' => ContentNegotiator::class,
            'formats' => [
                'application/json' => Response::FORMAT_JSON,
            ],
        ];
        return $behaviors;
    }

    public function actionIndex()
    {
        return [
            'success' => true,
            'message' => 'Welcome to My API',
            'version' => '1.0',
        ];
    }

    public function actionHealth()
    {
        return [
            'success' => true,
            'status' => 'OK',
            'timestamp' => date('c'),
        ];
    }
}