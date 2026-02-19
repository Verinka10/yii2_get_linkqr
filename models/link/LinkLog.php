<?php

namespace app\models\link;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "link_log".
 *
 * @property int $id
 * @property string $ip
 * @property int $link_id
 * @property int $count
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Link $link
 */
class LinkLog extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'link_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ip', 'link_id', 'count', 'created_at', 'updated_at'], 'required'],
            [['link_id', 'count'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['ip'], 'string', 'max' => 45],
            [['ip'], 'unique'],
            [['link_id'], 'exist', 'skipOnError' => true, 'targetClass' => Link::class, 'targetAttribute' => ['link_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ip' => 'Ip',
            'link_id' => 'Link ID',
            'count' => 'Count',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Link]].
     *
     * @return \yii\db\ActiveQuery|LinkQuery
     */
    public function getLink()
    {
        return $this->hasOne(Link::class, ['id' => 'link_id']);
    }

    /**
     * {@inheritdoc}
     * @return LinkLogQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new LinkLogQuery(get_called_class());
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
}
