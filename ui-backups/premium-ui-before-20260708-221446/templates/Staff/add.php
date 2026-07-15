<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Staff $staffEntity
 */
$this->assign('title', 'Add Staff');
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Staff Directory</p>
        <h1>Add Staff</h1>
        <p>Create an internal staff record for warehouse system access and accountability.</p>
    </div>
    <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back to Staff', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
</section>
<section class="form-card">
    <?= $this->Form->create($staffEntity) ?>
    <fieldset class="form-grid">
        <?= $this->Form->control('full_name', ['label' => 'Full Name']) ?>
        <?= $this->Form->control('username', ['label' => 'Username']) ?>
        <?= $this->Form->control('password', ['label' => 'Password']) ?>
        <?= $this->Form->control('role', ['options' => ['Admin' => 'Admin', 'Staff' => 'Staff'], 'label' => 'Role']) ?>
        <?= $this->Form->control('status', ['options' => ['Active' => 'Active', 'Inactive' => 'Inactive'], 'label' => 'Status']) ?>
        <?= $this->Form->control('created_at', ['empty' => true, 'label' => 'Created At']) ?>
    </fieldset>
    <div class="action-row panel-actions">
        <?= $this->Form->button('<i class="fa-solid fa-check"></i> Save Staff', ['escapeTitle' => false]) ?>
    </div>
    <?= $this->Form->end() ?>
</section>
