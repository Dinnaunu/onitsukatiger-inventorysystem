<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\InventoryTransaction $inventoryTransactionEntity
 * @var string[]|\Cake\Collection\CollectionInterface $products
 * @var string[]|\Cake\Collection\CollectionInterface $staffs
 * @var string[]|\Cake\Collection\CollectionInterface $suppliers
 */
$this->assign('title', 'Edit Transaction');
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Audit Ledger</p>
        <h1>Edit Inventory Transaction</h1>
        <p>Adjust the recorded movement details while retaining the existing transaction identity.</p>
    </div>
    <div class="action-row">
        <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back to Logs', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
        <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i> Delete', ['action' => 'delete', $inventoryTransactionEntity->transaction_id], ['confirm' => __('Are you sure you want to delete # {0}?', $inventoryTransactionEntity->transaction_id), 'class' => 'btn danger', 'escape' => false]) ?>
    </div>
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
        <?= $this->Form->button('<i class="fa-solid fa-check"></i> Update Transaction', ['escapeTitle' => false]) ?>
    </div>
    <?= $this->Form->end() ?>
</section>
