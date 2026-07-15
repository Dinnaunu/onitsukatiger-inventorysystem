<?php
/**
 * @var \App\View\AppView $this
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($this->fetch('title') ?: 'System Error') ?> | Onitsuka Tiger Logistics Control</title>
    <?= $this->Html->meta('icon') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php
    $controlCenterCssVersion = file_exists(WWW_ROOT . 'css' . DS . 'control-center.css')
        ? (string)filemtime(WWW_ROOT . 'css' . DS . 'control-center.css')
        : '1';
    ?>
    <?= $this->Html->css('normalize.min') ?>
    <link rel="stylesheet" href="<?= $this->Url->build('/css/control-center.css?v=' . $controlCenterCssVersion) ?>">
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>
<body class="public-body">
    <main class="error-container">
        <div class="auth-card">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
            <div class="action-row panel-actions">
                <?= $this->Html->link('Return to Control Center', ['controller' => 'Dashboard', 'action' => 'index'], ['class' => 'btn secondary']) ?>
            </div>
        </div>
    </main>
    <?= $this->Html->script('control-center') ?>
    <?= $this->fetch('script') ?>
</body>
</html>
