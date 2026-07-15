<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Supplier> $supplier
 */
$this->assign('title', 'Supplier Directory');
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Procurement Network</p>
        <h1>Supplier Directory</h1>
        <p>Manage B2B procurement partners and contact channels used in transaction logging.</p>
    </div>
    <?= $this->Html->link('<i class="fa-solid fa-plus"></i> New Supplier', ['action' => 'add'], ['class' => 'btn', 'escape' => false]) ?>
</section>

<section class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('supplier_id', 'Supplier ID') ?></th>
                    <th><?= $this->Paginator->sort('supplier_name', 'Supplier Name') ?></th>
                    <th><?= $this->Paginator->sort('contact_number', 'Contact Number') ?></th>
                    <th><?= $this->Paginator->sort('email', 'Email') ?></th>
                    <th class="actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($supplier as $supplierEntity): ?>
                    <tr data-filter-row>
                        <td>#<?= $this->Number->format($supplierEntity->supplier_id) ?></td>
                        <td><strong><?= h($supplierEntity->supplier_name) ?></strong></td>
                        <td><?= h($supplierEntity->contact_number ?: 'N/A') ?></td>
                        <td><?= h($supplierEntity->email ?: 'N/A') ?></td>
                        <td class="actions">
                            <div class="table-actions">
                                <?= $this->Html->link('View', ['action' => 'view', $supplierEntity->supplier_id]) ?>
                                <?= $this->Html->link('Edit', ['action' => 'edit', $supplierEntity->supplier_id]) ?>
                                <?= $this->Form->postLink('Delete', ['action' => 'delete', $supplierEntity->supplier_id], ['method' => 'delete', 'confirm' => __('Are you sure you want to delete # {0}?', $supplierEntity->supplier_id)]) ?>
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
