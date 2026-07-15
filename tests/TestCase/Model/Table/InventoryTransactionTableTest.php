<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\InventoryTransactionTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\InventoryTransactionTable Test Case
 */
class InventoryTransactionTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\InventoryTransactionTable
     */
    protected $InventoryTransaction;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.InventoryTransaction',
        'app.Products',
        'app.Staffs',
        'app.Suppliers',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('InventoryTransaction') ? [] : ['className' => InventoryTransactionTable::class];
        $this->InventoryTransaction = $this->getTableLocator()->get('InventoryTransaction', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->InventoryTransaction);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\InventoryTransactionTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\InventoryTransactionTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
