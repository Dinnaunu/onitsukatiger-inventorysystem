<?php
/**
 * @var \App\View\AppView $this
 * @var array $currentStaff
 */
$controller = (string)$this->request->getParam('controller');
$action = (string)$this->request->getParam('action');
$role = (string)($currentStaff['role'] ?? 'Staff');
$initialsSource = (string)($currentStaff['full_name'] ?? $currentStaff['username'] ?? 'OS');
$initials = strtoupper(substr(trim($initialsSource), 0, 1));
?>
<header class="app-topbar">
    <button class="mobile-menu-button" type="button" data-sidebar-toggle aria-label="Open navigation">
        <i data-lucide="menu"></i>
    </button>
    <div class="topbar-breadcrumb">
        <span>Inventory</span>
        <i data-lucide="chevron-right"></i>
        <strong><?= h(preg_replace('/(?<!^)[A-Z]/', ' $0', $controller)) ?></strong>
        <?php if ($action !== 'index'): ?>
            <i data-lucide="chevron-right"></i>
            <strong><?= h(ucfirst($action)) ?></strong>
        <?php endif; ?>
    </div>
    <label class="global-search" aria-label="Global database search">
        <i data-lucide="search"></i>
        <input type="search" data-global-filter placeholder="Search products, suppliers, staff, logs...">
    </label>
    <div class="topbar-actions">
        <button class="icon-button" type="button" data-alert-toggle aria-label="System alerts">
            <i data-lucide="bell"></i>
            <span class="alert-pulse"></span>
        </button>
        <div class="alert-menu" data-alert-menu>
            <strong>System Alerts</strong>
            <p>Low stock thresholds and audit events are monitored continuously.</p>
            <span class="mini-badge warning">3 watch items</span>
        </div>
        <div class="staff-chip">
            <span class="avatar"><?= h($initials) ?></span>
            <span class="staff-chip-copy">
                <strong><?= h($currentStaff['full_name'] ?? 'Operations Staff') ?></strong>
                <small class="role-badge <?= strtolower($role) === 'admin' ? 'admin' : 'staff' ?>"><?= h($role) ?></small>
            </span>
        </div>
    </div>
</header>
