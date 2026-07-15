<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Supplier $supplierEntity
 */
$this->assign('title', 'Add Supplier');
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Supplier Directory</p>
        <h1>Add Supplier</h1>
        <p>Create a procurement partner record for inventory transaction mapping.</p>
    </div>
    <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back to Suppliers', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
</section>
<section class="form-card">
    <?= $this->Form->create($supplierEntity) ?>
    <fieldset class="form-grid">
        <?= $this->Form->control('supplier_name', ['label' => 'Supplier Name']) ?>
        <?= $this->Form->control('contact_number', ['label' => 'Contact Number']) ?>
        <?= $this->Form->control('email', ['label' => 'Email']) ?>
    </fieldset>
    <div class="action-row panel-actions">
        <?= $this->Form->button('<i class="fa-solid fa-check"></i> Save Supplier', ['escapeTitle' => false]) ?>
    </div>
    <?= $this->Form->end() ?>
</section>
