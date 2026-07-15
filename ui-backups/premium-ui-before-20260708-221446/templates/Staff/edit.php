<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Staff $staffEntity
 */
$this->assign('title', 'Edit Staff');
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Staff Directory</p>
        <h1>Edit Staff</h1>
        <p>Maintain role, status, and credential information for an internal handler.</p>
    </div>
    <div class="action-row">
        <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back to Staff', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
        <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i> Delete', ['action' => 'delete', $staffEntity->staff_id], ['confirm' => __('Are you sure you want to delete # {0}?', $staffEntity->staff_id), 'class' => 'btn danger', 'escape' => false]) ?>
    </div>
</section>
<section class="form-card">
    <?= $this->Form->create($staffEntity) ?>
    <fieldset class="form-grid">
        <?= $this->Form->control('full_name', ['label' => 'Full Name']) ?>
        <?= $this->Form->control('username', ['label' => 'Username']) ?>
        <?= $this->Form->control('password', ['label' => 'New Password', 'value' => '', 'required' => false, 'placeholder' => 'Leave blank to keep current password']) ?>
        <?= $this->Form->control('role', ['options' => ['Admin' => 'Admin', 'Staff' => 'Staff'], 'label' => 'Role']) ?>
        <?= $this->Form->control('status', ['options' => ['Active' => 'Active', 'Inactive' => 'Inactive'], 'label' => 'Status']) ?>
        <?= $this->Form->control('created_at', ['empty' => true, 'label' => 'Created At']) ?>
    </fieldset>
    <div class="action-row panel-actions">
        <?= $this->Form->button('<i class="fa-solid fa-check"></i> Update Staff', ['escapeTitle' => false]) ?>
    </div>
    <?= $this->Form->end() ?>
</section>
