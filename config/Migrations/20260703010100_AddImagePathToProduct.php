<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddImagePathToProduct extends BaseMigration
{
    /**
     * Add a nullable relative image path for uploaded product media.
     *
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('product');

        if (!$table->hasColumn('image_path')) {
            $table
                ->addColumn('image_path', 'string', [
                    'limit' => 255,
                    'null' => true,
                    'default' => null,
                    'after' => 'stock_quantity',
                ])
                ->update();
        }
    }
}
