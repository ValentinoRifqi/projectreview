<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Order Entity
 *
 * @property int $id
 * @property int $user_id
 * @property int $restaurant_id
 * @property \Cake\I18n\FrozenDate $order_date
 * @property int $total
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Restaurant $restaurant
 * @property \App\Model\Entity\OrderItem[] $order_items
 * @property \App\Model\Entity\Review[] $reviews
 */
class Order extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'user_id' => true,
        'restaurant_id' => true,
        'order_date' => true,
        'total' => true,
        'user' => true,
        'restaurant' => true,
        'order_items' => true,
        'reviews' => true,
    ];
}
