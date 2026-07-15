<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $productEntity
 * @var iterable<\App\Model\Entity\InventoryTransaction> $transactionHistory
 * @var \App\Model\Entity\Supplier|null $primarySupplier
 */
$this->assign('title', h($productEntity->product_name));
$quantity = (int)$productEntity->stock_quantity;
$stockClass = $quantity <= 0 ? 'out' : ($quantity <= 15 ? 'low' : 'available');
$stockLabel = $quantity <= 0 ? 'Out of Stock' : ($quantity <= 15 ? 'Low Stock' : 'Available');
$imagePath = (string)($productEntity->image_path ?? '');
$hasImage = $imagePath !== '' && is_file(WWW_ROOT . 'img' . DS . str_replace('/', DS, $imagePath));
$movementRows = [];
$runningBalance = $quantity;

foreach ($transactionHistory as $transaction) {
    $transactionType = str_contains(strtolower((string)$transaction->transaction_type), 'out') ? 'Stock Out' : 'Stock In';
    $transactionDate = $transaction->transaction_date;
    $isoDate = '';
    $displayDate = 'N/A';

    if ($transactionDate instanceof \DateTimeInterface) {
        $isoDate = $transactionDate->format('Y-m-d');
        $displayDate = $transactionDate->format('M j, Y g:i A');
    } elseif ($transactionDate) {
        $timestamp = strtotime((string)$transactionDate);
        if ($timestamp !== false) {
            $isoDate = date('Y-m-d', $timestamp);
            $displayDate = date('M j, Y g:i A', $timestamp);
        }
    }

    $movementRows[] = [
        'transaction' => $transaction,
        'type' => $transactionType,
        'isoDate' => $isoDate,
        'displayDate' => $displayDate,
        'balanceAfter' => $runningBalance,
    ];

    $quantityDelta = $transactionType === 'Stock Out'
        ? -(int)$transaction->quantity
        : (int)$transaction->quantity;
    $runningBalance -= $quantityDelta;
}
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Internal Product Audit Page</p>
        <h1><?= h($productEntity->product_name) ?></h1>
        <p>Technical SKU profile, warehouse stock attributes, supplier context, and granular stock movement audit history.</p>
    </div>
    <div class="action-row">
        <?= $this->Html->link('<i class="fa-solid fa-pen"></i> Edit Product Specifications', ['action' => 'edit', $productEntity->product_id], ['class' => 'btn', 'escape' => false]) ?>
        <?= $this->Html->link('<i class="fa-solid fa-sliders"></i> Manual Adjust Quantity Log', ['controller' => 'InventoryTransaction', 'action' => 'add'], ['class' => 'btn secondary', 'escape' => false]) ?>
        <button type="button" class="btn secondary" data-print-report><i class="fa-solid fa-print"></i> Print Movement Report</button>
    </div>
</section>

<section class="detail-grid">
    <div class="gallery-panel">
        <div class="technical-visual">
            <?php if ($hasImage): ?>
                <?= $this->Html->image($imagePath, ['alt' => $productEntity->product_name, 'class' => 'product-image']) ?>
            <?php else: ?>
                <div class="product-image-placeholder">
                    <i class="fa-solid fa-shoe-prints"></i>
                    <span>No Image</span>
                </div>
            <?php endif; ?>
        </div>
        <div class="gallery-strip">
            <?php for ($i = 0; $i < 4; $i++): ?>
                <div class="product-thumb">
                    <?php if ($hasImage): ?>
                        <?= $this->Html->image($imagePath, ['alt' => $productEntity->product_name, 'class' => 'product-image']) ?>
                    <?php else: ?>
                        <div class="product-image-placeholder compact">
                            <i class="fa-solid fa-shoe-prints"></i>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endfor; ?>
        </div>
        <div class="barcode-panel">
            <strong>SKU Barcode</strong>
            <span class="sku-code"><?= h($productEntity->sku_code) ?></span>
            <div class="barcode" aria-label="Barcode placeholder"></div>
            <div class="qr-placeholder" aria-label="QR Code placeholder"></div>
        </div>
    </div>

    <div class="detail-panels">
        <article class="detail-panel">
            <h2>Basic System Meta</h2>
            <div class="definition-grid">
                <span>Product Name<strong><?= h($productEntity->product_name) ?></strong></span>
                <span>SKU Code<strong><?= h($productEntity->sku_code) ?></strong></span>
                <span>Assigned Category<strong><?= $productEntity->hasValue('category') ? h($productEntity->category->category_name) : 'Unassigned' ?></strong></span>
                <span>System Product ID<strong>#<?= $this->Number->format($productEntity->product_id) ?></strong></span>
            </div>
        </article>
        <article class="detail-panel">
            <h2>Warehouse Stock Attributes</h2>
            <div class="definition-grid">
                <span>Size<strong><?= $this->Number->format($productEntity->size) ?></strong></span>
                <span>Color<strong><?= h($productEntity->color ?: 'N/A') ?></strong></span>
                <span>Live Stock On Hand<strong><?= $this->Number->format($quantity) ?> units</strong></span>
                <span>Stock State<strong><span class="status-pill <?= h($stockClass) ?>"><?= h($stockLabel) ?></span></strong></span>
            </div>
        </article>
        <article class="detail-panel">
            <h2>Financial Audit Data</h2>
            <div class="definition-grid">
                <span>Base Unit Price<strong>$<?= $this->Number->format($productEntity->price) ?></strong></span>
                <span>Estimated Profit Margin<strong>33%</strong></span>
            </div>
        </article>
        <article class="detail-panel">
            <h2>Procurement Information</h2>
            <div class="definition-grid">
                <span>Primary Supplier<strong><?= $primarySupplier ? h($primarySupplier->supplier_name) : 'No transaction supplier yet' ?></strong></span>
                <span>Contact Number<strong><?= $primarySupplier ? h($primarySupplier->contact_number ?: 'N/A') : 'N/A' ?></strong></span>
                <span>Email<strong><?= $primarySupplier ? h($primarySupplier->email ?: 'N/A') : 'N/A' ?></strong></span>
            </div>
        </article>
    </div>
</section>

<section class="form-card section-spacer report-filter-panel" data-report-controls>
    <div class="panel-title">
        <h2>Stock Movement Report</h2>
        <span class="mini-badge info">A4 Print Export</span>
    </div>
    <div class="report-filter-grid">
        <div class="input">
            <label for="stock-report-from">From Date</label>
            <input type="date" id="stock-report-from" data-report-from>
        </div>
        <div class="input">
            <label for="stock-report-to">To Date</label>
            <input type="date" id="stock-report-to" data-report-to>
        </div>
        <div class="input">
            <label for="stock-report-month">Month</label>
            <input type="month" id="stock-report-month" data-report-month>
        </div>
        <div class="report-filter-actions">
            <button type="button" class="btn" data-print-report><i class="fa-solid fa-print"></i> Print Report</button>
            <button type="button" class="btn secondary" data-report-clear>Clear</button>
        </div>
    </div>
</section>

<section class="table-card section-spacer">
    <div class="panel-title">
        <h2>Granular Transaction Audit History</h2>
        <span class="mini-badge info">Filtered to SKU <?= h($productEntity->sku_code) ?></span>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Log ID</th>
                    <th>Type</th>
                    <th>Quantity</th>
                    <th>Supplier</th>
                    <th>Staff Handler</th>
                    <th>Date</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactionHistory as $transaction): ?>
                    <?php $typeClass = str_contains(strtolower((string)$transaction->transaction_type), 'out') ? 'stock-out' : 'stock-in'; ?>
                    <tr data-filter-row>
                        <td>#<?= $this->Number->format($transaction->transaction_id) ?></td>
                        <td><span class="status-pill <?= h($typeClass) ?>"><?= h($transaction->transaction_type) ?></span></td>
                        <td><?= $this->Number->format($transaction->quantity) ?></td>
                        <td><?= $transaction->hasValue('supplier') ? h($transaction->supplier->supplier_name) : 'N/A' ?></td>
                        <td><?= $transaction->hasValue('staff') ? h($transaction->staff->full_name) : 'N/A' ?></td>
                        <td><?= h($transaction->transaction_date) ?></td>
                        <td><?= h($transaction->remarks ?: 'No remarks') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <section class="print-report" data-print-report-surface aria-label="Inventory stock movement printable report">
        <header class="print-report-header">
            <p>Inventory Stock Movement Report</p>
            <h1><?= h($productEntity->product_name) ?></h1>
            <div class="print-report-meta">
                <span>Product Name <strong><?= h($productEntity->product_name) ?></strong></span>
                <span>SKU <strong><?= h($productEntity->sku_code) ?></strong></span>
                <span>Date Range <strong data-report-range>All available transactions</strong></span>
            </div>
        </header>
        <table class="print-report-table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>SKU</th>
                    <th>Transaction Date</th>
                    <th>Transaction Type</th>
                    <th>Quantity</th>
                    <th>Balance After Transaction</th>
                    <th>Performed By</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($movementRows as $row): ?>
                    <?php
                    $transaction = $row['transaction'];
                    $typeClass = $row['type'] === 'Stock Out' ? 'stock-out' : 'stock-in';
                    ?>
                    <tr
                        data-report-row
                        data-report-date="<?= h($row['isoDate']) ?>"
                        data-report-type="<?= h($row['type']) ?>"
                        data-report-quantity="<?= h((int)$transaction->quantity) ?>">
                        <td><?= h($productEntity->product_name) ?></td>
                        <td><?= h($productEntity->sku_code) ?></td>
                        <td><?= h($row['displayDate']) ?></td>
                        <td><span class="status-pill <?= h($typeClass) ?>"><?= h($row['type']) ?></span></td>
                        <td><?= $this->Number->format($transaction->quantity) ?></td>
                        <td><?= $this->Number->format($row['balanceAfter']) ?></td>
                        <td><?= $transaction->hasValue('staff') ? h($transaction->staff->full_name) : 'N/A' ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="print-report-empty" data-report-empty>
                    <td colspan="7">No stock movements found for the selected date range.</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4">Totals</th>
                    <th>Stock In: <strong data-report-total-in>0</strong></th>
                    <th>Stock Out: <strong data-report-total-out>0</strong></th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </section>
    <div class="action-row panel-actions">
        <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back to Product Ledger', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
        <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i> Delete Product', ['action' => 'delete', $productEntity->product_id], ['confirm' => __('Are you sure you want to delete # {0}?', $productEntity->product_id), 'class' => 'btn danger', 'escape' => false]) ?>
    </div>
</section>
