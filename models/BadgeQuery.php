<?php

namespace app\models;

use yii\db\ActiveQuery;

/**
 * Class BadgeQuery
 *
 * @template T of Badge|array<array-key, mixed> = Badge
 * @extends ActiveQuery<T>
 *
 * @see Badge
 */
class BadgeQuery extends ActiveQuery
{
    /**
     * @return $this
     */
    public function active()
    {
        return $this->andWhere(['active' => 1]);
    }
}
