<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ProductFixture
 */
class ProductFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'product';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'product_id' => 1,
                'category_id' => 1,
                'product_name' => 'Lorem ipsum dolor sit amet',
                'sku_code' => 'Lorem ipsum dolor sit amet',
                'size' => 1.5,
                'color' => 'Lorem ipsum dolor sit amet',
                'price' => 1.5,
                'stock_quantity' => 1,
            ],
        ];
        parent::init();
    }
}
