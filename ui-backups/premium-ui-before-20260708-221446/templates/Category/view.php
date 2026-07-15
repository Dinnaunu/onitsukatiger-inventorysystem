<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Category $categoryEntity
 */
$this->assign('title', h($categoryEntity->category_name));
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Category Metrics</p>
        <h1><?= h($categoryEntity->category_name) ?></h1>
        <p>Classification record used by product ledger reporting.</p>
    </div>
    <div class="action-row">
        <?= $this->Html->link('<i class="fa-solid fa-pen"></i> Edit', ['action' => 'edit', $categoryEntity->category_id], ['class' => 'btn', 'escape' => false]) ?>
        <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
        <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i> Delete', ['action' => 'delete', $categoryEntity->category_id], ['confirm' => __('Are you sure you want to delete # {0}?', $categoryEntity->category_id), 'class' => 'btn danger', 'escape' => false]) ?>
    </div>
</section>
<section class="detail-panel">
    <h2>Category Record</h2>
    <div class="definition-grid">
        <span>Category ID<strong>#<?= $this->Number->format($categoryEntity->category_id) ?></strong></span>
        <span>Category Name<strong><?= h($categoryEntity->category_name) ?></strong></span>
    </div>
</section>
