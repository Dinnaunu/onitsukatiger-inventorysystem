<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * InventoryTransaction Entity
 *
 * @property int $transaction_id
 * @property int $product_id
 * @property int $staff_id
 * @property int|null $supplier_id
 * @property string $transaction_type
 * @property int $quantity
 * @property \Cake\I18n\DateTime|null $transaction_date
 * @property string|null $remarks
 *
 * @property \App\Model\Entity\Product $product
 * @property \App\Model\Entity\Staff $staff
 * @property \App\Model\Entity\Supplier $supplier
 */
class InventoryTransaction extends Entity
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
    protected array $_accessible = [
        'product_id' => true,
        'staff_id' => true,
        'supplier_id' => true,
        'transaction_type' => true,
        'quantity' => true,
        'transaction_date' => true,
        'remarks' => true,
        'product' => true,
        'staff' => true,
        'supplier' => true,
    ];
}
