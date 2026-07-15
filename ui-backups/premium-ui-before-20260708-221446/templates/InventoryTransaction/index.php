<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\InventoryTransaction> $inventoryTransaction
 */
$this->assign('title', 'Transaction Logs');
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Audit Ledger</p>
        <h1>Inventory Transaction Logs</h1>
        <p>Track Stock_In and Stock_Out movements by product, supplier, staff handler, date, and quantity.</p>
    </div>
    <?= $this->Html->link('<i class="fa-solid fa-plus"></i> New Transaction', ['action' => 'add'], ['class' => 'btn', 'escape' => false]) ?>
</section>

<section class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('transaction_id', 'Log ID') ?></th>
                    <th><?= $this->Paginator->sort('product_id', 'Product') ?></th>
                    <th><?= $this->Paginator->sort('transaction_type', 'Type') ?></th>
                    <th><?= $this->Paginator->sort('quantity', 'Qty') ?></th>
                    <th><?= $this->Paginator->sort('supplier_id', 'Supplier') ?></th>
                    <th><?= $this->Paginator->sort('staff_id', 'Staff Handler') ?></th>
                    <th><?= $this->Paginator->sort('transaction_date', 'Date') ?></th>
                    <th class="actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inventoryTransaction as $inventoryTransactionEntity): ?>
                    <?php $typeClass = str_contains(strtolower((string)$inventoryTransactionEntity->transaction_type), 'out') ? 'stock-out' : 'stock-in'; ?>
                    <tr data-filter-row>
                        <td>#<?= $this->Number->format($inventoryTransactionEntity->transaction_id) ?></td>
                        <td><?= $inventoryTransactionEntity->hasValue('product') ? $this->Html->link($inventoryTransactionEntity->product->product_name, ['controller' => 'Product', 'action' => 'view', $inventoryTransactionEntity->product->product_id]) : 'N/A' ?></td>
                        <td><span class="status-pill <?= h($typeClass) ?>"><?= h($inventoryTransactionEntity->transaction_type) ?></span></td>
                        <td><?= $this->Number->format($inventoryTransactionEntity->quantity) ?></td>
                        <td><?= $inventoryTransactionEntity->hasValue('supplier') ? $this->Html->link($inventoryTransactionEntity->supplier->supplier_name, ['controller' => 'Supplier', 'action' => 'view', $inventoryTransactionEntity->supplier->supplier_id]) : 'N/A' ?></td>
                        <td><?= $inventoryTransactionEntity->hasValue('staff') ? $this->Html->link($inventoryTransactionEntity->staff->full_name, ['controller' => 'Staff', 'action' => 'view', $inventoryTransactionEntity->staff->staff_id]) : 'N/A' ?></td>
                        <td><?= h($inventoryTransactionEntity->transaction_date) ?></td>
                        <td class="actions">
                            <div class="table-actions">
                                <?= $this->Html->link('View', ['action' => 'view', $inventoryTransactionEntity->transaction_id]) ?>
                                <?= $this->Html->link('Edit', ['action' => 'edit', $inventoryTransactionEntity->transaction_id]) ?>
                                <?= $this->Form->postLink('Delete', ['action' => 'delete', $inventoryTransactionEntity->transaction_id], ['method' => 'delete', 'confirm' => __('Are you sure you want to delete # {0}?', $inventoryTransactionEntity->transaction_id)]) ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('First') ?>
            <?= $this->Paginator->prev('Previous') ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next('Next') ?>
            <?= $this->Paginator->last('Last') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</section>
