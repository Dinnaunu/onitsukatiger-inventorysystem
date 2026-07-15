<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Category> $category
 */
$this->assign('title', 'Category Metrics');
?>

<section class="page-head">
    <div>
        <p class="eyebrow">Classification Layer</p>
        <h1>Category Metrics</h1>
        <p class="maintain-desc">Maintain the controlled product classification taxonomy used across the warehouse ledger.</p>
    </div>
    <?= $this->Html->link('<i class="fa-solid fa-plus"></i> New Category', ['action' => 'add'], ['escape' => false, 'class' => 'btn btn-primary']) ?>
</section>

<section class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('category_id', 'Category ID') ?></th>
                    <th><?= $this->Paginator->sort('category_name', 'Category Name') ?></th>
                    <th class="actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($category as $categoryEntity): ?>
                    <tr data-filter-row>
                        <td>#<?= $this->Number->format($categoryEntity->category_id) ?></td>
                        <td><strong><?= h($categoryEntity->category_name) ?></strong></td>
                        <td class="actions">
                            <div class="table-actions">
                                <?= $this->Html->link('View', ['action' => 'view', $categoryEntity->category_id], ['class' => 'btn-view']) ?>
                                <?= $this->Html->link('Edit', ['action' => 'edit', $categoryEntity->category_id], ['class' => 'btn-edit']) ?>
                                <?= $this->Form->postLink('Delete', ['action' => 'delete', $categoryEntity->category_id], ['confirm' => 'Are you sure?', 'class' => 'btn-delete']) ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<div class="paginator">
    <ul class="pagination">
        <?= $this->Paginator->first('<< ' . __('first')) ?>
        <?= $this->Paginator->prev('< ' . __('previous')) ?>
        <?= $this->Paginator->numbers() ?>
        <?= $this->Paginator->next(__('next') . ' >') ?>
        <?= $this->Paginator->last(__('last') . ' >>') ?>
    </ul>
    <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
</div>
