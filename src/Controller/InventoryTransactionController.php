<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * InventoryTransaction Controller
 *
 * @property \App\Model\Table\InventoryTransactionTable $InventoryTransaction
 */
class InventoryTransactionController extends AppController
{
    /**
     * Index method
     */
    public function index()
    {
        $query = $this->InventoryTransaction->find()
            ->contain(['Products', 'Staffs', 'Suppliers']);
        $inventoryTransaction = $this->paginate($query);

        $this->set(compact('inventoryTransaction'));
    }

    /**
     * View method
     */
    public function view($id = null)
    {
        $inventoryTransactionEntity = $this->InventoryTransaction->get($id, contain: ['Products', 'Staffs', 'Suppliers']);
        $this->set(compact('inventoryTransactionEntity'));
    }

    /**
     * Add method
     */
    public function add()
    {
        $inventoryTransactionEntity = $this->InventoryTransaction->newEmptyEntity();
        if ($this->request->is('post')) {
            $inventoryTransactionEntity = $this->InventoryTransaction->patchEntity($inventoryTransactionEntity, $this->request->getData());

            $saved = $this->InventoryTransaction->getConnection()->transactional(function () use ($inventoryTransactionEntity) {
                if (!$this->InventoryTransaction->save($inventoryTransactionEntity)) {
                    return false;
                }

                return $this->_updateProductStock(
                    $inventoryTransactionEntity->product_id, 
                    $inventoryTransactionEntity->transaction_type, 
                    $inventoryTransactionEntity->quantity
                );
            });

            if ($saved) {
                $this->Flash->success(__('The inventory transaction has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The inventory transaction could not be saved. Please, try again.'));
        }
        $products = $this->InventoryTransaction->Products->find('list', limit: 200)->all();
        $staffs = $this->InventoryTransaction->Staffs->find('list', limit: 200)->all();
        $suppliers = $this->InventoryTransaction->Suppliers->find('list', limit: 200)->all();
        $this->set(compact('inventoryTransactionEntity', 'products', 'staffs', 'suppliers'));
    }

    /**
     * Edit method
     */
    public function edit($id = null)
    {
        $inventoryTransactionEntity = $this->InventoryTransaction->get($id, contain: []);
        
        if ($this->request->is(['patch', 'post', 'put'])) {
            // Ambil data asal sebelum di-patch untuk pengiraan reverse stok lama
            $oldQuantity = $inventoryTransactionEntity->quantity;
            $oldType = $inventoryTransactionEntity->transaction_type;
            $oldProductId = $inventoryTransactionEntity->product_id;

            $inventoryTransactionEntity = $this->InventoryTransaction->patchEntity($inventoryTransactionEntity, $this->request->getData());
            
            $saved = $this->InventoryTransaction->getConnection()->transactional(function () use ($inventoryTransactionEntity, $oldQuantity, $oldType, $oldProductId) {
                if (!$this->InventoryTransaction->save($inventoryTransactionEntity)) {
                    return false;
                }

                // 1. Undurkan/Reverse kesan stok lama terlebih dahulu
                $reverseType = ($oldType === 'Stock_In') ? 'Stock_Out' : 'Stock_In';
                if (!$this->_updateProductStock($oldProductId, $reverseType, $oldQuantity)) {
                    return false;
                }

                // 2. Terapkan kesan stok baru yang telah dikemas kini
                return $this->_updateProductStock(
                    $inventoryTransactionEntity->product_id, 
                    $inventoryTransactionEntity->transaction_type, 
                    $inventoryTransactionEntity->quantity
                );
            });

            if ($saved) {
                $this->Flash->success(__('The inventory transaction has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The inventory transaction could not be saved. Please, try again.'));
        }
        $products = $this->InventoryTransaction->Products->find('list', limit: 200)->all();
        $staffs = $this->InventoryTransaction->Staffs->find('list', limit: 200)->all();
        $suppliers = $this->InventoryTransaction->Suppliers->find('list', limit: 200)->all();
        $this->set(compact('inventoryTransactionEntity', 'products', 'staffs', 'suppliers'));
    }

    /**
     * Delete method
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $inventoryTransactionEntity = $this->InventoryTransaction->get($id);
        
        $deleted = $this->InventoryTransaction->getConnection()->transactional(function () use ($inventoryTransactionEntity) {
            if (!$this->InventoryTransaction->delete($inventoryTransactionEntity)) {
                return false;
            }
            
            // Apabila transaksi dipadam, undurkan kesan stok (Stock_In jadi Stock_Out, dan sebaliknya)
            $reverseType = ($inventoryTransactionEntity->transaction_type === 'Stock_In') ? 'Stock_Out' : 'Stock_In';
            return $this->_updateProductStock($inventoryTransactionEntity->product_id, $reverseType, $inventoryTransactionEntity->quantity);
        });

        if ($deleted) {
            $this->Flash->success(__('The inventory transaction has been deleted.'));
        } else {
            $this->Flash->error(__('The inventory transaction could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Update product stock_quantity based on the transaction type.
     *
     * Uses fetchTable('Product') — maps to ProductTable (singular class name).
     * CakePHP resolves the alias by appending 'Table' to the string passed in,
     * so 'Product' → ProductTable (correct), 'Products' → ProductsTable (does not exist).
     *
     * Stock_In  → adds quantity to stock_quantity.
     * Stock_Out → deducts quantity from stock_quantity (floor of 0).
     *
     * @param int $productId The product whose stock should be adjusted.
     * @param string $transactionType 'Stock_In' or 'Stock_Out'.
     * @param int $quantity The number of units involved.
     * @return bool True on success, false otherwise.
     */
    private function _updateProductStock(int $productId, string $transactionType, int $quantity): bool
    {
        $productsTable = $this->fetchTable('Product');
        $product = $productsTable->get($productId);

        if ($transactionType === 'Stock_In') {
            $product->stock_quantity += $quantity;
        } elseif ($transactionType === 'Stock_Out') {
            $product->stock_quantity = max(0, $product->stock_quantity - $quantity);
        } else {
            // Unknown type — nothing to adjust, not an error.
            return true;
        }

        return (bool)$productsTable->save($product);
    }
}