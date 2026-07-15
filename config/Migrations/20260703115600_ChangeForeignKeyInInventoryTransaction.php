<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class ChangeForeignKeyInInventoryTransaction extends BaseMigration
{
    /**
     * Change fk_transaction_product on inventory_transaction to ON DELETE CASCADE.
     *
     * @return void
     */
    public function up(): void
    {
        $table = $this->table('inventory_transaction');
        
        // Drop the existing foreign key
        $table->dropForeignKey('product_id', 'fk_transaction_product')
              ->update();

        // Add the foreign key with ON DELETE CASCADE
        $table->addForeignKey('product_id', 'product', 'product_id', [
            'delete' => 'CASCADE',
            'update' => 'CASCADE',
            'constraint' => 'fk_transaction_product'
        ])->update();
    }

    /**
     * Revert the change.
     *
     * @return void
     */
    public function down(): void
    {
        $table = $this->table('inventory_transaction');
        
        // Drop the cascade foreign key
        $table->dropForeignKey('product_id', 'fk_transaction_product')
              ->update();

        // Recreate the foreign key with ON DELETE RESTRICT
        $table->addForeignKey('product_id', 'product', 'product_id', [
            'delete' => 'RESTRICT',
            'update' => 'CASCADE',
            'constraint' => 'fk_transaction_product'
        ])->update();
    }
}
