<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Staff> $staff
 */
$this->assign('title', 'Staff Directory');
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Accountability Layer</p>
        <h1>Staff Directory</h1>
        <p>Manage internal handlers, roles, account status, and operational access profiles.</p>
    </div>
    <?= $this->Html->link('<i class="fa-solid fa-plus"></i> New Staff', ['action' => 'add'], ['class' => 'btn', 'escape' => false]) ?>
</section>

<section class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('staff_id', 'Staff ID') ?></th>
                    <th><?= $this->Paginator->sort('full_name', 'Full Name') ?></th>
                    <th><?= $this->Paginator->sort('username', 'Username') ?></th>
                    <th><?= $this->Paginator->sort('role', 'Role') ?></th>
                    <th><?= $this->Paginator->sort('status', 'Status') ?></th>
                    <th><?= $this->Paginator->sort('created_at', 'Created') ?></th>
                    <th class="actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($staff as $staffEntity): ?>
                    <?php $roleClass = strtolower((string)$staffEntity->role) === 'admin' ? 'admin' : 'staff'; ?>
                    <tr data-filter-row>
                        <td>#<?= $this->Number->format($staffEntity->staff_id) ?></td>
                        <td><strong><?= h($staffEntity->full_name) ?></strong></td>
                        <td><?= h($staffEntity->username) ?></td>
                        <td><span class="role-badge <?= h($roleClass) ?>"><?= h($staffEntity->role) ?></span></td>
                        <td><span class="status-pill <?= strtolower((string)$staffEntity->status) === 'active' ? 'available' : 'out' ?>"><?= h($staffEntity->status) ?></span></td>
                        <td><?= h($staffEntity->created_at) ?></td>
                        <td class="actions">
                            <div class="table-actions">
                                <?= $this->Html->link('View', ['action' => 'view', $staffEntity->staff_id]) ?>
                                <?= $this->Html->link('Edit', ['action' => 'edit', $staffEntity->staff_id]) ?>
                                <?= $this->Form->postLink('Delete', ['action' => 'delete', $staffEntity->staff_id], ['method' => 'delete', 'confirm' => __('Are you sure you want to delete # {0}?', $staffEntity->staff_id)]) ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('First') ?>
            <?= $this->Paginator->prev('Previous') ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next('Next') ?>
            <?= $this->Paginator->last('Last') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</section>
