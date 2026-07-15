<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Staff $staffEntity
 */
$this->assign('title', h($staffEntity->full_name));
$roleClass = strtolower((string)$staffEntity->role) === 'admin' ? 'admin' : 'staff';
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Staff Directory</p>
        <h1><?= h($staffEntity->full_name) ?></h1>
        <p>Internal access profile and operational accountability record.</p>
    </div>
    <div class="action-row">
        <?= $this->Html->link('<i class="fa-solid fa-pen"></i> Edit', ['action' => 'edit', $staffEntity->staff_id], ['class' => 'btn', 'escape' => false]) ?>
        <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Back', ['action' => 'index'], ['class' => 'btn secondary', 'escape' => false]) ?>
        <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i> Delete', ['action' => 'delete', $staffEntity->staff_id], ['confirm' => __('Are you sure you want to delete # {0}?', $staffEntity->staff_id), 'class' => 'btn danger', 'escape' => false]) ?>
    </div>
</section>
<section class="detail-panel">
    <h2>Staff Record</h2>
    <div class="definition-grid">
        <span>Staff ID<strong>#<?= $this->Number->format($staffEntity->staff_id) ?></strong></span>
        <span>Username<strong><?= h($staffEntity->username) ?></strong></span>
        <span>Full Name<strong><?= h($staffEntity->full_name) ?></strong></span>
        <span>Role<strong><span class="role-badge <?= h($roleClass) ?>"><?= h($staffEntity->role) ?></span></strong></span>
        <span>Status<strong><span class="status-pill <?= strtolower((string)$staffEntity->status) === 'active' ? 'available' : 'out' ?>"><?= h($staffEntity->status) ?></span></strong></span>
        <span>Created At<strong><?= h($staffEntity->created_at) ?></strong></span>
    </div>
</section>
