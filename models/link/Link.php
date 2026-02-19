<?php

namespace app\models\link;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;
use PhpParser\Node\Stmt\Expression;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use yii\helpers\Url;
use chillerlan\QRCode\QRCode;


/**
 * This is the model class for table "link".
 *
 * @property int $id
 * @property int $is_active
 * @property string $url
 * @property string $short
 * @property string $created_at
 * @property string $updated_at
 *
 * @property LinkLog[] $linkLogs
 */
class Link extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'link';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['is_active'], 'default', 'value' => 1],
            [['is_active'], 'integer'],
            [['url'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['url', 'short'], 'string', 'max' => 255],
            //
            [['url'], 'filter', 'filter' => fn($_)=>rtrim($_,'\\/')],
            [['url'], 'url'],
            [['url'], 'validateAvailable'],
        ];
    }


    public function validateAvailable()
    {
        $client = new Client(['timeout' => 5]);
        try {
            $response = $client->head($this->url, ['http_errors' => true]);
            return $response->getStatusCode() >= 200 && $response->getStatusCode() < 300;
            
        } catch (ConnectException $e) {
            $this->addError('url', "Connection error: " . $e->getMessage());
            return false;
            
        } catch (RequestException $e) {
            // Handle other HTTP errors (e.g., 404 Not Found, 500 Server Error)
            if ($e->hasResponse()) {
                $this->addError('url', "HTTP error: " . $e->getResponse()->getStatusCode());
                return $e->getResponse()->getStatusCode() >= 200 && $e->getResponse()->getStatusCode() < 300;
            }
            $this->addError('url', "Request error: " . $e->getMessage());
            return false;

        } catch (\Exception $e) {
            $this->addError('url', "An unexpected error occurred: " . $e->getMessage());
            return false;
        }
    }
    

    public function beforeSave($insert)
    {
        if ($insert) {
            //$this->short =  Yii::$app->urlManager->createAbsoluteUrl(['/away/' . Yii::$app->security->generateRandomString(10)]);
            $this->short =  Url::to(['/away/to/' . Yii::$app->security->generateRandomString(10)]);
        }
        return parent::beforeSave($insert);
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'is_active' => 'Is Active',
            'url' => 'Url',
            'short' => 'Short',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[LinkLogs]].
     *
     * @return \yii\db\ActiveQuery|LinkLogQuery
     */
    public function getLinkLogs()
    {
        return $this->hasMany(LinkLog::class, ['link_id' => 'id']);
    }

    /**
     * {@inheritdoc}
     * @return LinkQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new LinkQuery(get_called_class());
    }
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'timestampBehavior' => [
                'class' => TimestampBehavior::class,
                'value' => date("Y-m-d H:i:s"),
                //'value' => new Expression('NOW()'),
            ],
        ];
    }


    public function getQr()
    {
        return (new QRCode)->render($this->short);
    }


    public function fields()
    {
        return ['short', 'qr'];
    }
}
