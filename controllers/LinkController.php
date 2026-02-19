<?php

namespace app\controllers;

use Yii;
use yii\helpers\Json;
use app\models\link\Link;

class LinkController extends \yii\rest\Controller
{
    /**
     * {@inheritDoc}
     * @see \yii\base\Controller::init()
     */
    public function init()
    {
        parent::init();
        \Yii::$app->user->enableSession = false;
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    }


    public function actionLoadUrl()
    {
        $model = new Link();
        $model->url = $this->getParam('url');
        if (!$model->save()) {
            return ['success' => false, 'errors' => $model->errors];
        }
        return ['success' => true, 'model' => $model]; 
    }


    protected function getJson()
    {
        return Json::decode($this->request->getRawBody());
    }


    protected function getParam($name, $default = null)
    {
        return $this->getJson()[ $name ] ?? $default;
    }
}
