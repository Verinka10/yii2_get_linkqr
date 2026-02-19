<?php

namespace app\models\link;

/**
 * This is the ActiveQuery class for [[LinkLog]].
 *
 * @see LinkLog
 */
class LinkLogQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return LinkLog[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return LinkLog|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
