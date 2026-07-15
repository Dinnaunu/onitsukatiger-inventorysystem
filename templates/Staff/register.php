<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Staff $staffEntity
 */
$this->assign('title', 'Staff Registration');
?>
<div class="auth-shell">
    <section class="auth-visual">
        <div class="mesh"></div>
        <div class="floating-box one"></div>
        <div class="floating-box two"></div>
        <div class="auth-copy">
            <p class="eyebrow">Staff Onboarding</p>
            <h1>Register a verified operations profile.</h1>
            <p>New profiles are created as active Staff accounts. Role elevation remains controlled by existing administrators inside the staff directory.</p>
        </div>
    </section>
    <section class="auth-form-side">
        <div class="auth-card">
            <h2>Staff Registration</h2>
            <p>Create your internal access profile for inventory and logistics workflows.</p>
            <?= $this->Form->create($staffEntity, ['class' => 'auth-form']) ?>
                <?= $this->Form->control('full_name', ['label' => 'Full Name', 'required' => true]) ?>
                <?= $this->Form->control('username', ['label' => 'Username', 'required' => true, 'autocomplete' => 'username']) ?>
                <?= $this->Form->control('email', ['label' => 'Email', 'type' => 'email']) ?>
                <div class="input">
                    <label for="register-password">Password</label>
                    <div class="password-wrap">
                        <?= $this->Form->password('password', ['id' => 'register-password', 'required' => true, 'autocomplete' => 'new-password']) ?>
                        <button type="button" class="password-toggle" data-password-toggle aria-label="Toggle password visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="input">
                    <label for="confirm-password">Confirm Password</label>
                    <div class="password-wrap">
                        <?= $this->Form->password('confirm_password', ['id' => 'confirm-password', 'required' => true, 'autocomplete' => 'new-password']) ?>
                        <button type="button" class="password-toggle" data-password-toggle aria-label="Toggle password visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
                <?= $this->Form->button('<i class="fa-solid fa-id-badge"></i> Create Staff Profile', ['escapeTitle' => false]) ?>
            <?= $this->Form->end() ?>
            <p class="auth-switch">Already onboarded? <?= $this->Html->link('Return to login', ['action' => 'login']) ?></p>
        </div>
    </section>
</div>
