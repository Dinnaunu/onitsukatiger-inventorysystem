<?php
/**
 * @var \App\View\AppView $this
 * @var array $dashboardMetrics
 * @var iterable<\App\Model\Entity\InventoryTransaction> $recentTransactions
 */
$this->assign('title', 'Dashboard Overview');
$metrics = $dashboardMetrics;
$monthlyLabels = array_keys($metrics['monthlyFlow']);
$monthlyIn = array_map(fn ($item) => $item['in'], array_values($metrics['monthlyFlow']));
$monthlyOut = array_map(fn ($item) => $item['out'], array_values($metrics['monthlyFlow']));
$categoryLabels = array_keys($metrics['categoryDistribution']);
$categoryValues = array_values($metrics['categoryDistribution']);
$supplierMax = max(array_values($metrics['supplierVolume'] ?: ['No Supplier' => 1]));
?>
<section class="page-head dashboard-head">
    <div>
        <p class="eyebrow">Operations Intelligence</p>
        <h1>Hi, here's what's happening in your stores</h1>
        <p>Monitor SKU movement, warehouse stock health, supplier activity, and staff-driven audit events.</p>
    </div>
    <div class="action-row">
        <div class="date-filter-group" aria-label="Dashboard date filters">
            <button type="button" class="date-filter-button is-active" data-dashboard-range>Today</button>
            <button type="button" class="date-filter-button" data-dashboard-range>This Week</button>
            <button type="button" class="date-filter-button" data-dashboard-range>This Month</button>
        </div>
        <?= $this->Html->link('<i class="fa-solid fa-boxes-stacked"></i> New Transaction', ['controller' => 'InventoryTransaction', 'action' => 'add'], ['class' => 'btn', 'escape' => false]) ?>
    </div>
</section>

<section class="metrics-grid">
    <article class="metric-card accent-blue">
        <span class="metric-icon"><i data-lucide="package-search"></i></span>
        <p class="metric-label">Total Products</p>
        <p class="metric-value" data-count="<?= h($metrics['totalSkus']) ?>">0</p>
        <p class="metric-note">Active SKUs in catalog</p>
    </article>
    <article class="metric-card accent-emerald">
        <span class="metric-icon"><i data-lucide="tags"></i></span>
        <p class="metric-label">Categories</p>
        <p class="metric-value" data-count="<?= h($metrics['totalCategories']) ?>">0</p>
        <p class="metric-note">Product taxonomy</p>
    </article>
    <article class="metric-card accent-amber">
        <span class="metric-icon"><i data-lucide="triangle-alert"></i></span>
        <p class="metric-label">Low Stock</p>
        <p class="metric-value" data-count="<?= h($metrics['lowStock']) ?>">0</p>
        <p class="metric-note"><?= h($metrics['outOfStock']) ?> out of stock</p>
    </article>
    <article class="metric-card accent-purple">
        <span class="metric-icon"><i data-lucide="truck"></i></span>
        <p class="metric-label">Suppliers</p>
        <p class="metric-value" data-count="<?= h($metrics['activeSuppliers']) ?>">0</p>
        <p class="metric-note">Procurement partners</p>
    </article>
</section>

<section class="dashboard-grid">
    <article class="panel dashboard-hero-card">
        <div class="panel-title">
            <h2>Monthly Stock In vs Stock Out</h2>
            <span class="mini-badge success"><?= h($metrics['globalStock']) ?> units available</span>
        </div>
        <div class="chart-box">
            <canvas
                data-chart="flow"
                data-labels="<?= h(json_encode($monthlyLabels)) ?>"
                data-inbound="<?= h(json_encode($monthlyIn)) ?>"
                data-outbound="<?= h(json_encode($monthlyOut)) ?>"></canvas>
        </div>
    </article>
    <article class="panel kpi-stack-card">
        <div>
            <p class="metric-label">Monthly Stock In Logs</p>
            <p class="metric-value" data-count="<?= h($metrics['monthlyInbound']) ?>">0</p>
        </div>
        <div>
            <p class="metric-label">Monthly Stock Out Logs</p>
            <p class="metric-value" data-count="<?= h($metrics['monthlyOutbound']) ?>">0</p>
        </div>
        <div>
            <p class="metric-label">Registered Staff</p>
            <p class="metric-value" data-count="<?= h($metrics['registeredStaff']) ?>">0</p>
        </div>
    </article>
</section>

<section class="dashboard-grid dashboard-grid-secondary">
    <article class="panel">
        <div class="panel-title">
            <h2>Stock by Category</h2>
            <span class="mini-badge success">Distribution</span>
        </div>
        <div class="chart-box">
            <canvas
                data-chart="category"
                data-labels="<?= h(json_encode($categoryLabels)) ?>"
                data-values="<?= h(json_encode($categoryValues)) ?>"></canvas>
        </div>
    </article>
    <article class="panel">
        <div class="panel-title">
            <h2>Top Active B2B Suppliers</h2>
            <span class="mini-badge info">Transaction Volume</span>
        </div>
        <div class="supplier-bars">
            <?php if ($metrics['supplierVolume']): ?>
                <?php foreach ($metrics['supplierVolume'] as $supplierName => $volume): ?>
                    <div class="supplier-row">
                        <span><strong><?= h($supplierName) ?></strong><em><?= $this->Number->format($volume) ?> logs</em></span>
                        <div class="progress-track"><span class="progress-fill" data-progress="<?= h((int)round(($volume / $supplierMax) * 100)) ?>"></span></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state"><p>No supplier transactions recorded yet.</p></div>
            <?php endif; ?>
        </div>
    </article>
    <article class="panel low-stock-card">
        <div class="panel-title">
            <h2>Low Stock Products</h2>
            <span class="mini-badge warning">Threshold</span>
        </div>
        <div class="stock-alert-summary">
            <span class="stock-alert-number"><?= h($metrics['lowStock']) ?></span>
            <div>
                <strong>Products need attention</strong>
                <p><?= h($metrics['outOfStock']) ?> products are currently out of stock.</p>
            </div>
        </div>
        <?= $this->Html->link('Review product ledger', ['controller' => 'Product', 'action' => 'index'], ['class' => 'text-link']) ?>
    </article>
</section>

<section class="table-card section-spacer">
        <div class="panel-title">
            <h2>Recent Transaction Audit</h2>
            <span class="mini-badge info">Latest Activity</span>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Handler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentTransactions as $transaction): ?>
                        <?php $typeClass = str_contains(strtolower((string)$transaction->transaction_type), 'out') ? 'stock-out' : 'stock-in'; ?>
                        <tr data-filter-row>
                            <td><span class="status-pill <?= h($typeClass) ?>"><?= h($transaction->transaction_type) ?></span></td>
                            <td><?= $transaction->hasValue('product') ? h($transaction->product->product_name) : 'Unknown product' ?></td>
                            <td><?= $this->Number->format($transaction->quantity) ?></td>
                            <td><?= $transaction->hasValue('staff') ? h($transaction->staff->full_name) : 'Unassigned' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
</section>
