<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\InventoryTransaction $inventoryTransactionEntity
 * @var \Cake\Collection\CollectionInterface|string[] $products
 * @var \Cake\Collection\CollectionInterface|string[] $staffs
 * @var \Cake\Collection\CollectionInterface|string[] $suppliers
 */
$this->assign('title', 'Add Transaction');
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Audit Ledger</p>
        <h1>Add Inventory Transaction</h1>
        <p>Record a Stock_In or Stock_Out movement with supplier and staff accountability.</p>
    </div>
    <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back to Logs', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
</section>
<section class="form-card">
    <?= $this->Form->create($inventoryTransactionEntity) ?>
    <fieldset class="form-grid">
        <?= $this->Form->control('product_id', ['options' => $products, 'label' => 'Product']) ?>
        <?= $this->Form->control('staff_id', ['options' => $staffs, 'label' => 'Staff Handler']) ?>
        <?= $this->Form->control('supplier_id', ['options' => $suppliers, 'empty' => true, 'label' => 'Supplier']) ?>
        <?= $this->Form->control('transaction_type', ['options' => ['Stock_In' => 'Stock In', 'Stock_Out' => 'Stock Out'], 'label' => 'Transaction Type']) ?>
        <?= $this->Form->control('quantity', ['label' => 'Quantity']) ?>
        <?= $this->Form->control('transaction_date', ['empty' => true, 'label' => 'Transaction Date']) ?>
        <?= $this->Form->control('remarks', ['label' => 'Remarks']) ?>
    </fieldset>
    <div class="action-row panel-actions">
        <?= $this->Form->button('<i class="fa-solid fa-check"></i> Save Transaction', ['escapeTitle' => false]) ?>
    </div>
    <?= $this->Form->end() ?>
</section>
