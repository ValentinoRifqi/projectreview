<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Menu Entity
 *
 * @property int $id
 * @property int $restaurant_id
 * @property int $category_id
 * @property string $name
 * @property string $description
 * @property string $price
 * @property string $photo
 *
 * @property \App\Model\Entity\Restaurant $restaurant
 * @property \App\Model\Entity\Category $category
 * @property \App\Model\Entity\OrderItem[] $order_items
 */
class Menu extends Entity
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
        'restaurant_id' => true,
        'category_id' => true,
        'name' => true,
        'description' => true,
        'price' => true,
        'photo' => true,
        'restaurant' => true,
        'category' => true,
        'order_items' => true,
    ];
}
