<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Category Entity
 *
 * @property int $id
 * @property int $restaurant_id
 * @property string $name
 *
 * @property \App\Model\Entity\Restaurant $restaurant
 * @property \App\Model\Entity\Menu[] $menus
 */
class Category extends Entity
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
        'name' => true,
        'restaurant' => true,
        'menus' => true,
    ];
}
