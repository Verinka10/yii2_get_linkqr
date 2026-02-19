<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\link\Link;
use yii\helpers\Url;
use yii\web\NotFoundHttpException;
use app\models\link\LinkLog;

class AwayController extends Controller
{
    /**
     * Redirect to remote host.
     *
     * @return string
     */
    public function actionTo($short)
    {
        if (!$link = Link::findOne(['short' => Url::to(['/away/to/' . $short])])) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        $ip = Yii::$app->request->remoteIP;
        if (!$log = $link->getLinkLogs()->where(['ip' => $ip])->one()) {
            $log = new LinkLog();
            $log->ip = $ip;
            $log->count = 0;
        }
        $log->count++;
        $log->link('link', $link);
        $log->save();

        return $this->redirect($link->url);
    }
}
