<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\InventoryTransaction $inventoryTransactionEntity
 */
$this->assign('title', 'Transaction #' . $inventoryTransactionEntity->transaction_id);
$typeClass = str_contains(strtolower((string)$inventoryTransactionEntity->transaction_type), 'out') ? 'stock-out' : 'stock-in';
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Audit Ledger</p>
        <h1>Transaction #<?= $this->Number->format($inventoryTransactionEntity->transaction_id) ?></h1>
        <p>Detailed inventory movement record with product, supplier, and staff accountability.</p>
    </div>
    <div class="action-row">
        <?= $this->Html->link('<i class="fa-solid fa-pen"></i> Edit', ['action' => 'edit', $inventoryTransactionEntity->transaction_id], ['class' => 'btn', 'escape' => false]) ?>
        <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
        <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i> Delete', ['action' => 'delete', $inventoryTransactionEntity->transaction_id], ['confirm' => __('Are you sure you want to delete # {0}?', $inventoryTransactionEntity->transaction_id), 'class' => 'btn danger', 'escape' => false]) ?>
    </div>
</section>
<section class="detail-panel">
    <h2>Transaction Record</h2>
    <div class="definition-grid">
        <span>Transaction Type<strong><span class="status-pill <?= h($typeClass) ?>"><?= h($inventoryTransactionEntity->transaction_type) ?></span></strong></span>
        <span>Quantity<strong><?= $this->Number->format($inventoryTransactionEntity->quantity) ?></strong></span>
        <span>Product<strong><?= $inventoryTransactionEntity->hasValue('product') ? $this->Html->link($inventoryTransactionEntity->product->product_name, ['controller' => 'Product', 'action' => 'view', $inventoryTransactionEntity->product->product_id]) : 'N/A' ?></strong></span>
        <span>Staff Handler<strong><?= $inventoryTransactionEntity->hasValue('staff') ? $this->Html->link($inventoryTransactionEntity->staff->full_name, ['controller' => 'Staff', 'action' => 'view', $inventoryTransactionEntity->staff->staff_id]) : 'N/A' ?></strong></span>
        <span>Supplier<strong><?= $inventoryTransactionEntity->hasValue('supplier') ? $this->Html->link($inventoryTransactionEntity->supplier->supplier_name, ['controller' => 'Supplier', 'action' => 'view', $inventoryTransactionEntity->supplier->supplier_id]) : 'N/A' ?></strong></span>
        <span>Transaction Date<strong><?= h($inventoryTransactionEntity->transaction_date) ?></strong></span>
    </div>
</section>
<section class="detail-panel section-spacer">
    <h2>Remarks</h2>
    <p class="detail-copy"><?= h($inventoryTransactionEntity->remarks ?: 'No remarks recorded for this movement.') ?></p>
</section>
