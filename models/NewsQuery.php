<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[News]].
 *
 * @template T of News|array<array-key, mixed> = News
 * @extends \yii\db\ActiveQuery<T>
 *
 * @see News
 */
class NewsQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @return $this
     */
    public function latest()
    {
        return $this
            ->orderBy(['news_date' => SORT_DESC, 'id' => SORT_DESC]);
    }

    /**
     * @return $this
     */
    public function published()
    {
        return $this
            ->andWhere(['status' => News::STATUS_PUBLISHED]);
    }
}
