<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Supplier $supplierEntity
 */
$this->assign('title', h($supplierEntity->supplier_name));
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Supplier Directory</p>
        <h1><?= h($supplierEntity->supplier_name) ?></h1>
        <p>Procurement partner details used by inventory movement records.</p>
    </div>
    <div class="action-row">
        <?= $this->Html->link('<i class="fa-solid fa-pen"></i> Edit', ['action' => 'edit', $supplierEntity->supplier_id], ['class' => 'btn', 'escape' => false]) ?>
        <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
        <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i> Delete', ['action' => 'delete', $supplierEntity->supplier_id], ['confirm' => __('Are you sure you want to delete # {0}?', $supplierEntity->supplier_id), 'class' => 'btn danger', 'escape' => false]) ?>
    </div>
</section>
<section class="detail-panel">
    <h2>Supplier Record</h2>
    <div class="definition-grid">
        <span>Supplier ID<strong>#<?= $this->Number->format($supplierEntity->supplier_id) ?></strong></span>
        <span>Supplier Name<strong><?= h($supplierEntity->supplier_name) ?></strong></span>
        <span>Contact Number<strong><?= h($supplierEntity->contact_number ?: 'N/A') ?></strong></span>
        <span>Email<strong><?= h($supplierEntity->email ?: 'N/A') ?></strong></span>
    </div>
</section>
