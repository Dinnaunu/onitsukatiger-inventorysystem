<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Recalculates and syncs stock_quantity for every product from its full
 * inventory_transaction history.
 *
 * Formula (per product):
 *   stock_quantity = MAX(0, SUM(Stock_In quantities) - SUM(Stock_Out quantities))
 *
 * Products that have no transaction history are set to 0.
 *
 * The down() method intentionally does NOT attempt to restore the old values
 * because those values were already corrupted by the previous controller bug —
 * there is no correct "before" state to roll back to.
 */
class ResyncProductStockFromTransactionHistory extends BaseMigration
{
    /**
     * Recalculate stock_quantity for all products in a single atomic UPDATE.
     *
     * The SQL works as follows:
     *  1. A subquery (aliased `recalc`) aggregates SUM(Stock_In) and
     *     SUM(Stock_Out) per product_id from inventory_transaction.
     *  2. COALESCE(..., 0) ensures products with no history at all are treated
     *     as 0 rather than NULL.
     *  3. GREATEST(0, ...) prevents stock from going below zero.
     *  4. The UPDATE joins product directly to that subquery so the whole
     *     operation runs in one round-trip and is fully atomic.
     *
     * @return void
     */
    public function up(): void
    {
        $sql = <<<SQL
UPDATE `product` p
INNER JOIN (
    SELECT
        product_id,
        GREATEST(
            0,
            COALESCE(SUM(CASE WHEN transaction_type = 'Stock_In'  THEN quantity ELSE 0 END), 0) -
            COALESCE(SUM(CASE WHEN transaction_type = 'Stock_Out' THEN quantity ELSE 0 END), 0)
        ) AS calculated_stock
    FROM `inventory_transaction`
    GROUP BY product_id
) AS recalc ON p.product_id = recalc.product_id
SET p.stock_quantity = recalc.calculated_stock;
SQL;

        $this->execute($sql);

        // Products that have zero transaction history should be zeroed out as
        // well (they may have been given a non-zero value via the old buggy path
        // or a manual edit and are now orphaned from the log).
        $zeroOrphansSql = <<<SQL
UPDATE `product`
SET stock_quantity = 0
WHERE product_id NOT IN (
    SELECT DISTINCT product_id FROM `inventory_transaction`
);
SQL;

        $this->execute($zeroOrphansSql);
    }

    /**
     * Intentional no-op.
     *
     * The previous stock values were corrupted by the controller bug.
     * Rolling back to corrupt data would be worse than keeping the
     * recalculated figures. Use a database backup if a true rollback
     * is required.
     *
     * @return void
     */
    public function down(): void
    {
        // No-op — see class docblock.
    }
}
