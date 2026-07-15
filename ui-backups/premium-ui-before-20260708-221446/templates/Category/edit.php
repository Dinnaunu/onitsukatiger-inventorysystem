<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Category $categoryEntity
 */
$this->assign('title', 'Edit Category');
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Category Metrics</p>
        <h1>Edit Category</h1>
        <p>Update the classification label used by product records and reporting views.</p>
    </div>
    <div class="action-row">
        <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back to Categories', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
        <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i> Delete', ['action' => 'delete', $categoryEntity->category_id], ['confirm' => __('Are you sure you want to delete # {0}?', $categoryEntity->category_id), 'class' => 'btn danger', 'escape' => false]) ?>
    </div>
</section>
<section class="form-card">
    <?= $this->Form->create($categoryEntity) ?>
    <fieldset class="form-grid">
        <?= $this->Form->control('category_name', ['label' => 'Category Name']) ?>
    </fieldset>
    <div class="action-row panel-actions">
        <?= $this->Form->button('<i class="fa-solid fa-check"></i> Update Category', ['escapeTitle' => false]) ?>
    </div>
    <?= $this->Form->end() ?>
</section>
