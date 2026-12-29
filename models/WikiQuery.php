<?php

namespace app\models;

use yii\db\ActiveQuery;

/**
 * Class WikiQuery
 *
 * @template T of Wiki|array<array-key, mixed> = Wiki
 * @extends ActiveQuery<T>
 *
 * @see Wiki
 */
class WikiQuery extends ActiveQuery
{
    /**
     * @return $this
     */
    public function latest()
        {
            return $this
                ->andWhere(['status' => Wiki::STATUS_PUBLISHED])
                ->orderBy(['created_at' => SORT_DESC]);
        }

    /**
     * @return $this
     */
    public function active()
    {
        return $this->andWhere(['status' => Wiki::STATUS_PUBLISHED]);
    }
}
