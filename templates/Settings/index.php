<?php
/**
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Settings');

$sections = [
    [
        'title' => 'Company',
        'description' => 'Manage the organization identity used across branches and documents.',
        'icon' => 'building-2',
        'badge' => 'Profile',
        'items' => [
            ['title' => 'Company Profile', 'description' => 'Business name, registration details, contact email, and address.', 'icon' => 'id-card', 'control' => 'input', 'value' => 'Onitsuka Tiger Logistics'],
            ['title' => 'Company Logo', 'description' => 'Primary brand mark for screens and operational documents.', 'icon' => 'image-up', 'control' => 'upload'],
            ['title' => 'Branch Information', 'description' => 'Default warehouse branch and regional operations contact.', 'icon' => 'map-pinned', 'control' => 'select', 'value' => 'Kuala Lumpur Flagship Warehouse'],
        ],
    ],
    [
        'title' => 'User & Security',
        'description' => 'Keep staff access, permission levels, and active sessions controlled.',
        'icon' => 'shield-check',
        'badge' => 'Secure',
        'items' => [
            ['title' => 'Change Password', 'description' => 'Update the current staff account password.', 'icon' => 'key-round', 'control' => 'password'],
            ['title' => 'User Roles & Permissions', 'description' => 'Review staff roles for product, supplier, and inventory access.', 'icon' => 'users-round', 'control' => 'select', 'value' => 'Admin approval required'],
            ['title' => 'Session Settings', 'description' => 'Automatically expire inactive control center sessions.', 'icon' => 'clock-3', 'control' => 'toggle', 'checked' => true],
        ],
    ],
    [
        'title' => 'Inventory',
        'description' => 'Set operational defaults for catalog visibility and stock monitoring.',
        'icon' => 'boxes',
        'badge' => 'Stock',
        'items' => [
            ['title' => 'Low Stock Alert', 'description' => 'Notify staff when product quantity reaches the reorder threshold.', 'icon' => 'triangle-alert', 'control' => 'toggle', 'checked' => true],
            ['title' => 'Barcode Settings', 'description' => 'Default barcode format used when adding new products.', 'icon' => 'barcode', 'control' => 'select', 'value' => 'Code 128'],
            ['title' => 'Default Product Status', 'description' => 'Initial availability state for newly registered SKUs.', 'icon' => 'badge-check', 'control' => 'select', 'value' => 'Available'],
        ],
    ],
    [
        'title' => 'Reports & Printing',
        'description' => 'Tune printable inventory reports and exported PDF presentation.',
        'icon' => 'printer',
        'badge' => 'Output',
        'items' => [
            ['title' => 'Print Settings', 'description' => 'Default paper size, orientation, and transaction table density.', 'icon' => 'printer-check', 'control' => 'select', 'value' => 'A4 Portrait'],
            ['title' => 'PDF Header & Footer', 'description' => 'Report title, prepared-by note, and footer disclaimer.', 'icon' => 'file-text', 'control' => 'input', 'value' => 'Internal Inventory Report'],
            ['title' => 'Company Logo for Reports', 'description' => 'Use the approved logo on PDF and printed documents.', 'icon' => 'image', 'control' => 'toggle', 'checked' => true],
        ],
    ],
    [
        'title' => 'System',
        'description' => 'Administrative maintenance tools for backups, recovery, and audit review.',
        'icon' => 'server-cog',
        'badge' => 'Admin',
        'items' => [
            ['title' => 'Database Backup', 'description' => 'Prepare a backup snapshot of inventory and staff records.', 'icon' => 'database-backup', 'control' => 'button', 'label' => 'Backup'],
            ['title' => 'Restore Backup', 'description' => 'Restore the system from a verified backup archive.', 'icon' => 'archive-restore', 'control' => 'button', 'label' => 'Restore'],
            ['title' => 'Activity Log', 'description' => 'View recent staff actions and inventory transaction events.', 'icon' => 'history', 'control' => 'button', 'label' => 'View Log'],
            ['title' => 'Clear Cache', 'description' => 'Refresh cached interface and application metadata.', 'icon' => 'refresh-cw', 'control' => 'button', 'label' => 'Clear'],
        ],
    ],
    [
        'title' => 'About',
        'description' => 'Product information and support channels for operations teams.',
        'icon' => 'info',
        'badge' => 'Info',
        'items' => [
            ['title' => 'System Version', 'description' => 'Onitsuka Tiger Inventory360 control center build.', 'icon' => 'sparkles', 'control' => 'version', 'value' => 'v1.0.0'],
            ['title' => 'Help & Support', 'description' => 'Contact internal support for account, stock, or report assistance.', 'icon' => 'headphones', 'control' => 'button', 'label' => 'Support'],
        ],
    ],
];
?>
<section class="page-head settings-head">
    <div>
        <p class="eyebrow">System Configuration</p>
        <h1>Settings</h1>
        <p>Configure company identity, access controls, stock defaults, reporting preferences, and maintenance tools.</p>
    </div>
    <div class="settings-head-card" aria-label="Settings status">
        <span><i data-lucide="shield-check"></i></span>
        <div>
            <strong>Workspace Ready</strong>
            <small>All settings modules available</small>
        </div>
    </div>
</section>

<section class="settings-summary-grid" aria-label="Settings overview">
    <article class="settings-summary-card">
        <i data-lucide="building-2"></i>
        <span>6</span>
        <strong>Sections</strong>
    </article>
    <article class="settings-summary-card">
        <i data-lucide="sliders-horizontal"></i>
        <span>17</span>
        <strong>Preferences</strong>
    </article>
    <article class="settings-summary-card">
        <i data-lucide="lock-keyhole"></i>
        <span>3</span>
        <strong>Protected Tools</strong>
    </article>
</section>

<section class="settings-grid">
    <?php foreach ($sections as $section): ?>
        <article class="settings-card">
            <div class="settings-card-head">
                <span class="settings-card-icon"><i data-lucide="<?= h($section['icon']) ?>"></i></span>
                <div>
                    <span class="mini-badge info"><?= h($section['badge']) ?></span>
                    <h2><?= h($section['title']) ?></h2>
                    <p><?= h($section['description']) ?></p>
                </div>
            </div>

            <div class="settings-list">
                <?php foreach ($section['items'] as $item): ?>
                    <div class="settings-row">
                        <span class="settings-row-icon"><i data-lucide="<?= h($item['icon']) ?>"></i></span>
                        <div class="settings-row-copy">
                            <strong><?= h($item['title']) ?></strong>
                            <small><?= h($item['description']) ?></small>
                        </div>
                        <div class="settings-control">
                            <?php if ($item['control'] === 'toggle'): ?>
                                <label class="settings-switch" aria-label="<?= h($item['title']) ?>">
                                    <input type="checkbox" <?= !empty($item['checked']) ? 'checked' : '' ?>>
                                    <span></span>
                                </label>
                            <?php elseif ($item['control'] === 'select'): ?>
                                <label class="settings-select">
                                    <select aria-label="<?= h($item['title']) ?>">
                                        <option><?= h($item['value']) ?></option>
                                    </select>
                                    <i data-lucide="chevron-down"></i>
                                </label>
                            <?php elseif ($item['control'] === 'password'): ?>
                                <div class="settings-input settings-input-password">
                                    <input type="password" value="password" aria-label="<?= h($item['title']) ?>">
                                    <i data-lucide="eye"></i>
                                </div>
                            <?php elseif ($item['control'] === 'upload'): ?>
                                <button type="button" class="settings-button settings-button-light">
                                    <i data-lucide="upload-cloud"></i>
                                    Upload
                                </button>
                            <?php elseif ($item['control'] === 'button'): ?>
                                <button type="button" class="settings-button">
                                    <i data-lucide="arrow-up-right"></i>
                                    <?= h($item['label']) ?>
                                </button>
                            <?php elseif ($item['control'] === 'version'): ?>
                                <span class="settings-version"><?= h($item['value']) ?></span>
                            <?php else: ?>
                                <div class="settings-input">
                                    <input type="text" value="<?= h($item['value']) ?>" aria-label="<?= h($item['title']) ?>">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </article>
    <?php endforeach; ?>
</section>
