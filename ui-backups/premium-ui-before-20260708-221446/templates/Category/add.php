<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Category $categoryEntity
 */
$this->assign('title', 'Add Category');
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Category Metrics</p>
        <h1>Add Category</h1>
        <p>Create a classification group for warehouse product reporting.</p>
    </div>
    <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back to Categories', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
</section>
<section class="form-card">
    <?= $this->Form->create($categoryEntity) ?>
    <fieldset class="form-grid">
        <?= $this->Form->control('category_name', ['label' => 'Category Name']) ?>
    </fieldset>
    <div class="action-row panel-actions">
        <?= $this->Form->button('<i class="fa-solid fa-check"></i> Save Category', ['escapeTitle' => false]) ?>
    </div>
    <?= $this->Form->end() ?>
</section>
