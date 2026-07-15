<?php
/**
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Internal Logistics System');
?>
<div class="landing-page">
    <header class="landing-nav">
        <a class="sidebar-brand" href="<?= $this->Url->build('/') ?>">
            <span class="brand-mark"><i class="fa-solid fa-cube"></i></span>
            <span class="brand-copy">
                <strong>Onitsuka Tiger Logistics</strong>
                <small>Internal Control Center</small>
            </span>
        </a>
        <nav class="landing-links" aria-label="Landing navigation">
            <a href="#overview">System Overview</a>
            <a href="#modules">Core Modules</a>
            <a href="#documentation">Documentation</a>
            <?= $this->Html->link('Internal Login', ['controller' => 'Staff', 'action' => 'login']) ?>
            <?= $this->Html->link('Staff Registration', ['controller' => 'Staff', 'action' => 'register'], ['class' => 'btn']) ?>
        </nav>
    </header>

    <section class="landing-hero" id="overview">
        <div>
            <p class="eyebrow">Enterprise Warehouse Operations</p>
            <h1>Onitsuka Tiger Internal Inventory & Logistics Control System</h1>
            <p>Enterprise-grade warehouse tracking, real-time supplier synchronization, and automated transaction audit logging.</p>
            <div class="action-row hero-cta">
                <?= $this->Html->link('<i class="fa-solid fa-right-to-bracket"></i> Access Control Terminal', ['controller' => 'Staff', 'action' => 'login'], ['class' => 'btn', 'escape' => false]) ?>
                <?= $this->Html->link('<i class="fa-solid fa-id-badge"></i> Staff Registration', ['controller' => 'Staff', 'action' => 'register'], ['class' => 'btn secondary', 'escape' => false]) ?>
            </div>
        </div>
        <div class="hero-visual" aria-label="Desktop dashboard monitor mockup">
            <div class="monitor-frame">
                <div class="mock-dashboard">
                    <div class="mock-row">
                        <div class="mock-card"><span></span><strong></strong></div>
                        <div class="mock-card"><span></span><strong></strong></div>
                        <div class="mock-card"><span></span><strong></strong></div>
                    </div>
                    <div class="mock-chart"></div>
                    <div class="mock-table"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="feature-grid" id="modules">
        <article class="feature-card">
            <i class="fa-solid fa-warehouse"></i>
            <h2>Multi-Warehouse Tracking</h2>
            <p>Real-time stock counts by SKU, size, color, category, and warehouse handling state.</p>
        </article>
        <article class="feature-card">
            <i class="fa-solid fa-truck-fast"></i>
            <h2>B2B Supplier Integration</h2>
            <p>Direct mapping of products to assigned procurement partners and transaction records.</p>
        </article>
        <article class="feature-card">
            <i class="fa-solid fa-clipboard-check"></i>
            <h2>Automated Transaction Auditing</h2>
            <p>Immutable operational logging of every Stock_In and Stock_Out movement across the ledger.</p>
        </article>
        <article class="feature-card">
            <i class="fa-solid fa-user-shield"></i>
            <h2>Staff Accountability Management</h2>
            <p>Track internal database changes down to assigned staff handlers and access roles.</p>
        </article>
    </section>

    <section class="stats-grid" id="documentation">
        <div class="stat-block"><strong>10,000+</strong><span>SKUs Tracked</span></div>
        <div class="stat-block"><strong>99.9%</strong><span>Audit Log Accuracy</span></div>
        <div class="stat-block"><strong>24/7</strong><span>Supply Chain Monitoring</span></div>
    </section>

    <footer class="landing-footer">
        <span>Technical Support Contact: ops-support@onitsukatiger.internal</span>
        <span>Internal Terms of Use</span>
        <span>Privacy Policy</span>
    </footer>
</div>
