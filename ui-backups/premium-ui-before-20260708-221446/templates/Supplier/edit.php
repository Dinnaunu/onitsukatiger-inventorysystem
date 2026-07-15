<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Supplier $supplierEntity
 */
$this->assign('title', 'Edit Supplier');
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Supplier Directory</p>
        <h1>Edit Supplier</h1>
        <p>Update procurement partner contact details used across transaction logs.</p>
    </div>
    <div class="action-row">
        <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back to Suppliers', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
        <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i> Delete', ['action' => 'delete', $supplierEntity->supplier_id], ['confirm' => __('Are you sure you want to delete # {0}?', $supplierEntity->supplier_id), 'class' => 'btn danger', 'escape' => false]) ?>
    </div>
</section>
<section class="form-card">
    <?= $this->Form->create($supplierEntity) ?>
    <fieldset class="form-grid">
        <?= $this->Form->control('supplier_name', ['label' => 'Supplier Name']) ?>
        <?= $this->Form->control('contact_number', ['label' => 'Contact Number']) ?>
        <?= $this->Form->control('email', ['label' => 'Email']) ?>
    </fieldset>
    <div class="action-row panel-actions">
        <?= $this->Form->button('<i class="fa-solid fa-check"></i> Update Supplier', ['escapeTitle' => false]) ?>
    </div>
    <?= $this->Form->end() ?>
</section>
