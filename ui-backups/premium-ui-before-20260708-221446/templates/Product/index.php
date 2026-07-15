<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Product> $product
 */
$this->assign('title', 'Product Ledger');
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Warehouse Management</p>
        <h1>Product Ledger</h1>
        <p>Data-dense operational view of all SKUs, technical attributes, pricing, imagery, and stock status.</p>
    </div>
    <div class="action-row">
        <?= $this->Html->link('<i class="fa-solid fa-plus"></i> New Product', ['action' => 'add'], ['class' => 'btn', 'escape' => false]) ?>
        <?= $this->Html->link('<i class="fa-solid fa-boxes-stacked"></i> Stock Transaction', ['controller' => 'InventoryTransaction', 'action' => 'add'], ['class' => 'btn secondary', 'escape' => false]) ?>
    </div>
</section>

<section class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Product Image</th>
                    <th><?= $this->Paginator->sort('product_id', 'Product ID') ?></th>
                    <th><?= $this->Paginator->sort('product_name', 'Product') ?></th>
                    <th><?= $this->Paginator->sort('sku_code', 'SKU') ?></th>
                    <th><?= $this->Paginator->sort('category_id', 'Category') ?></th>
                    <th><?= $this->Paginator->sort('price', 'Price') ?></th>
                    <th><?= $this->Paginator->sort('size', 'Size') ?></th>
                    <th><?= $this->Paginator->sort('color', 'Color') ?></th>
                    <th><?= $this->Paginator->sort('stock_quantity', 'Stock') ?></th>
                    <th class="actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($product as $productEntity): ?>
                    <?php
                    $quantity = (int)$productEntity->stock_quantity;
                    $statusClass = $quantity <= 0 ? 'out' : ($quantity <= 15 ? 'low' : 'available');
                    $statusLabel = $quantity <= 0 ? 'Out of Stock' : ($quantity <= 15 ? 'Low Stock' : 'Available');
                    $imagePath = (string)($productEntity->image_path ?? '');
                    $hasImage = $imagePath !== '' && is_file(WWW_ROOT . 'img' . DS . str_replace('/', DS, $imagePath));
                    ?>
                    <tr data-filter-row>
                        <td>
                            <?php if ($hasImage): ?>
                                <?= $this->Html->image($imagePath, ['alt' => $productEntity->product_name, 'class' => 'product-table-thumb']) ?>
                            <?php else: ?>
                                <span class="product-table-placeholder" aria-label="No product image">
                                    <i class="fa-regular fa-image"></i>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>#<?= $this->Number->format($productEntity->product_id) ?></td>
                        <td><strong><?= h($productEntity->product_name) ?></strong></td>
                        <td><?= h($productEntity->sku_code) ?></td>
                        <td><?= $productEntity->hasValue('category') ? h($productEntity->category->category_name) : 'Unassigned' ?></td>
                        <td>$<?= $this->Number->format($productEntity->price) ?></td>
                        <td><?= $this->Number->format($productEntity->size) ?></td>
                        <td><?= h($productEntity->color ?: 'N/A') ?></td>
                        <td><span class="status-pill <?= h($statusClass) ?>"><?= h($statusLabel) ?> / <?= $this->Number->format($quantity) ?></span></td>
                        <td class="actions">
                            <div class="table-actions">
                                <?= $this->Html->link('View', ['action' => 'view', $productEntity->product_id], ['class' => 'btn-view']) ?>
                                <?= $this->Html->link('Edit', ['action' => 'edit', $productEntity->product_id], ['class' => 'btn-edit']) ?>
                                <?= $this->Html->link('Adjust', ['controller' => 'InventoryTransaction', 'action' => 'add'], ['class' => 'btn-edit']) ?>
                                <?= $this->Form->postLink('Delete', ['action' => 'delete', $productEntity->product_id], ['confirm' => __('Are you sure you want to delete # {0}?', $productEntity->product_id), 'class' => 'btn-delete']) ?>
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
        <?= $this->Paginator->first('First') ?>
        <?= $this->Paginator->prev('Previous') ?>
        <?= $this->Paginator->numbers() ?>
        <?= $this->Paginator->next('Next') ?>
        <?= $this->Paginator->last('Last') ?>
    </ul>
    <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
</div>
