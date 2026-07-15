<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $productEntity
 * @var string[]|\Cake\Collection\CollectionInterface $categories
 */
$this->assign('title', 'Edit Product');
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Product Ledger</p>
        <h1>Edit Product Specifications</h1>
        <p>Update SKU metadata, technical attributes, and live stock values for this warehouse item.</p>
    </div>
    <div class="action-row">
        <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back to Ledger', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
        <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i> Delete', ['action' => 'delete', $productEntity->product_id], ['confirm' => __('Are you sure you want to delete # {0}?', $productEntity->product_id), 'class' => 'btn danger', 'escape' => false]) ?>
    </div>
</section>

<section class="form-card">
    <?= $this->Form->create($productEntity, ['type' => 'file']) ?>
    <fieldset class="form-grid">
        <?= $this->Form->control('category_id', ['options' => $categories, 'label' => 'Assigned Category']) ?>
        <?= $this->Form->control('product_name', ['label' => 'Product Name']) ?>
        <?= $this->Form->control('sku_code', ['label' => 'SKU Code']) ?>
        <?= $this->Form->control('size', ['label' => 'Size']) ?>
        <?= $this->Form->control('color', ['label' => 'Color']) ?>
        <?= $this->Form->control('price', ['label' => 'Base Unit Price']) ?>
        <?= $this->Form->control('stock_quantity', ['label' => 'Stock Quantity']) ?>
        <?php if ($productEntity->image_path): ?>
            <div class="current-product-image">
                <?= $this->Html->image($productEntity->image_path, ['alt' => $productEntity->product_name]) ?>
                <span>Current product image</span>
            </div>
        <?php endif; ?>
        <?= $this->Form->control('image_upload', ['type' => 'file', 'label' => 'Replace Product Image', 'accept' => 'image/jpeg,image/png,image/webp,image/gif']) ?>
    </fieldset>
    <div class="action-row panel-actions">
        <?= $this->Form->button('<i class="fa-solid fa-check"></i> Update Product', ['escapeTitle' => false]) ?>
    </div>
    <?= $this->Form->end() ?>
</section>
