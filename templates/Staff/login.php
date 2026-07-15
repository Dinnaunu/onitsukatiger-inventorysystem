<?php
/**
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Internal Access');
?>
<div class="auth-shell">
    <section class="auth-visual">
        <div class="mesh"></div>
        <div class="floating-box one"></div>
        <div class="floating-box two"></div>
        <div class="auth-copy">
            <p class="eyebrow">Secure Staff Terminal</p>
            <h1>Warehouse control starts with verified access.</h1>
            <p>Monitor supplier movements, SKU thresholds, staff actions, and inventory audit logs from a single protected operations workspace.</p>
        </div>
    </section>
    <section class="auth-form-side">
        <div class="auth-card">
            <h2>Internal Login</h2>
            <p>Authenticate to continue into the logistics control center.</p>
            <?= $this->Form->create(null, ['class' => 'auth-form']) ?>
                <?= $this->Form->control('username', ['label' => 'Username', 'required' => true, 'autocomplete' => 'username']) ?>
                <div class="input">
                    <label for="password">Password</label>
                    <div class="password-wrap">
                        <?= $this->Form->password('password', ['id' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
                        <button type="button" class="password-toggle" data-password-toggle aria-label="Toggle password visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="remember-row">
                    <label><?= $this->Form->checkbox('remember_me') ?> Remember Me</label>
                    <a href="<?= $this->Url->build(['controller' => 'Staff', 'action' => 'register']) ?>">Forgot Credentials?</a>
                </div>
                <?= $this->Form->button('<i class="fa-solid fa-right-to-bracket"></i> Access Control Terminal', ['escapeTitle' => false]) ?>
            <?= $this->Form->end() ?>
            <p class="auth-switch">New staff handler? <?= $this->Html->link('Start onboarding', ['action' => 'register']) ?></p>
        </div>
    </section>
</div>
