<?php
/**
 * @var \App\View\AppView $this
 * @var array|null $currentStaff
 * @var bool $isPublic
 */
$appTitle = 'Onitsuka Tiger Logistics Control';
$controller = (string)$this->request->getParam('controller');
$action = (string)$this->request->getParam('action');
$isPublic = $isPublic ?? false;
$controlCenterCssVersion = file_exists(WWW_ROOT . 'css' . DS . 'control-center.css')
    ? (string)filemtime(WWW_ROOT . 'css' . DS . 'control-center.css')
    : '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($appTitle) ?> | <?= h($this->fetch('title') ?: $controller) ?></title>
    <?= $this->Html->meta('icon') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        window.tailwind = window.tailwind || {};
        window.tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <?= $this->Html->css('normalize.min') ?>
    <link rel="stylesheet" href="<?= $this->Url->build('/css/control-center.css?v=' . $controlCenterCssVersion) ?>">
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>
<body class="<?= $isPublic ? 'public-body' : 'workspace-body' ?>">
    <?php if ($isPublic): ?>
        <div class="toast-stack">
            <?= $this->Flash->render() ?>
        </div>
        <?= $this->fetch('content') ?>
    <?php else: ?>
        <div class="workspace-shell" data-shell>
            <?= $this->element('sidebar', ['currentStaff' => $currentStaff ?? []]) ?>
            <div class="workspace-main">
                <?= $this->element('topbar', ['currentStaff' => $currentStaff ?? []]) ?>
                <main class="workspace-content">
                    <div class="toast-stack">
                        <?= $this->Flash->render() ?>
                    </div>
                    <?= $this->fetch('content') ?>
                </main>
            </div>
        </div>
    <?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <?= $this->Html->script('control-center') ?>
    <?= $this->fetch('script') ?>
</body>
</html>
