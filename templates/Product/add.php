<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $productEntity
 * @var \Cake\Collection\CollectionInterface|string[] $categories
 */
$this->assign('title', 'Add Product');
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Product Ledger</p>
        <h1>Add Product</h1>
        <p>Create a new warehouse SKU record with technical stock and pricing attributes.</p>
    </div>
    <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back to Ledger', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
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
        <?= $this->Form->control('image_upload', ['type' => 'file', 'label' => 'Product Image', 'accept' => 'image/jpeg,image/png,image/webp,image/gif']) ?>
    </fieldset>
    <div class="action-row panel-actions">
        <?= $this->Form->button('<i class="fa-solid fa-check"></i> Save Product', ['escapeTitle' => false]) ?>
    </div>
    <?= $this->Form->end() ?>
</section>
