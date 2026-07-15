<?php
/**
 * @var \App\View\AppView $this
 * @var array $currentStaff
 */
$controller = (string)$this->request->getParam('controller');
$navItems = [
    ['label' => 'Home', 'icon' => 'layout-dashboard', 'controller' => 'Dashboard', 'action' => 'index'],
    ['label' => 'Catalog', 'icon' => 'package-search', 'controller' => 'Product', 'action' => 'index'],
    ['label' => 'Categories', 'icon' => 'tags', 'controller' => 'Category', 'action' => 'index'],
    ['label' => 'Suppliers', 'icon' => 'truck', 'controller' => 'Supplier', 'action' => 'index'],
    ['label' => 'Inventory', 'icon' => 'boxes', 'controller' => 'InventoryTransaction', 'action' => 'index'],
    ['label' => 'Staff', 'icon' => 'users', 'controller' => 'Staff', 'action' => 'index'],
];
?>
<aside class="app-sidebar" data-sidebar>
    <div class="sidebar-brand">
        <span class="brand-mark">OT</span>
        <span class="brand-copy">
            <strong>Onitsuka Tiger</strong>
            <small>Inventory360</small>
        </span>
    </div>
    <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-label="Collapse navigation">
        <i data-lucide="panel-left-close"></i>
    </button>
    <nav class="sidebar-nav" aria-label="Primary navigation">
        <?php foreach ($navItems as $item): ?>
            <?php $active = $controller === $item['controller']; ?>
            <?= $this->Html->link(
                '<i data-lucide="' . h($item['icon']) . '"></i><span>' . h($item['label']) . '</span>',
                ['controller' => $item['controller'], 'action' => $item['action']],
                ['class' => 'sidebar-link' . ($active ? ' is-active' : ''), 'escape' => false]
            ) ?>
        <?php endforeach; ?>
        <?= $this->Html->link(
            '<i data-lucide="settings"></i><span>Settings</span>',
            ['controller' => 'Settings', 'action' => 'index'],
            ['class' => 'sidebar-link' . ($controller === 'Settings' ? ' is-active' : ''), 'escape' => false]
        ) ?>
    </nav>
    <div class="sidebar-session">
        <div class="session-avatar"><?= h(strtoupper(substr((string)($currentStaff['full_name'] ?? 'O'), 0, 1))) ?></div>
        <div>
            <strong><?= h($currentStaff['full_name'] ?? 'Operations Staff') ?></strong>
            <small><?= h($currentStaff['role'] ?? 'Staff') ?></small>
        </div>
    </div>
    <?= $this->Form->postLink(
        '<i data-lucide="log-out"></i><span>Sign out</span>',
        ['controller' => 'Staff', 'action' => 'logout'],
        ['class' => 'sidebar-link sidebar-logout', 'escape' => false]
    ) ?>
</aside>
