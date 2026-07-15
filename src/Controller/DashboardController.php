<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Dashboard Controller
 */
class DashboardController extends AppController
{
    /**
     * Enterprise logistics overview.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function index()
    {
        $productsTable = $this->fetchTable('Product');
        $categoriesTable = $this->fetchTable('Category');
        $suppliersTable = $this->fetchTable('Supplier');
        $staffTable = $this->fetchTable('Staff');
        $transactionsTable = $this->fetchTable('InventoryTransaction');

        $products = $productsTable->find()->contain(['Categories'])->all();
        $transactions = $transactionsTable->find()
            ->contain(['Products', 'Suppliers', 'Staffs'])
            ->orderBy(['InventoryTransaction.transaction_date' => 'DESC'])
            ->all();

        $totalSkus = $productsTable->find()->count();
        $totalCategories = $categoriesTable->find()->count();
        $activeSuppliers = $suppliersTable->find()->count();
        $registeredStaff = $staffTable->find()->count();
        $globalStock = 0;
        $lowStock = 0;
        $outOfStock = 0;
        $categoryDistribution = [];
        $currentMonth = date('Y-m');
        $monthlyInbound = 0;
        $monthlyOutbound = 0;
        $monthlyFlow = [];
        $supplierVolume = [];

        foreach ($products as $product) {
            $quantity = (int)$product->stock_quantity;
            $globalStock += $quantity;
            $lowStock += ($quantity > 0 && $quantity <= 15) ? 1 : 0;
            $outOfStock += $quantity <= 0 ? 1 : 0;

            $categoryName = $product->hasValue('category') ? (string)$product->category->category_name : 'Unassigned';
            $categoryDistribution[$categoryName] = ($categoryDistribution[$categoryName] ?? 0) + $quantity;
        }

        foreach ($transactions as $transaction) {
            $type = strtolower((string)$transaction->transaction_type);
            $dateValue = $transaction->transaction_date;
            $monthKey = $dateValue ? $dateValue->format('Y-m') : date('Y-m');
            $monthlyFlow[$monthKey] ??= ['in' => 0, 'out' => 0];

            if (str_contains($type, 'in')) {
                $monthlyFlow[$monthKey]['in'] += (int)$transaction->quantity;
                $monthlyInbound += $monthKey === $currentMonth ? 1 : 0;
            }

            if (str_contains($type, 'out')) {
                $monthlyFlow[$monthKey]['out'] += (int)$transaction->quantity;
                $monthlyOutbound += $monthKey === $currentMonth ? 1 : 0;
            }

            if ($transaction->hasValue('supplier')) {
                $supplierName = (string)$transaction->supplier->supplier_name;
                $supplierVolume[$supplierName] = ($supplierVolume[$supplierName] ?? 0) + 1;
            }
        }

        ksort($monthlyFlow);
        $monthlyFlow = array_slice($monthlyFlow, -6, 6, true);
        arsort($supplierVolume);
        $supplierVolume = array_slice($supplierVolume, 0, 5, true);

        $dashboardMetrics = compact(
            'totalSkus',
            'totalCategories',
            'activeSuppliers',
            'registeredStaff',
            'globalStock',
            'lowStock',
            'outOfStock',
            'monthlyInbound',
            'monthlyOutbound',
            'categoryDistribution',
            'monthlyFlow',
            'supplierVolume'
        );

        $recentTransactions = $transactions->take(8);
        $this->set(compact('dashboardMetrics', 'recentTransactions'));
    }
}
