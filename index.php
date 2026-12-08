<?php

require_once __DIR__ . '/includes/functions.php';

$submittedTool = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? requestTool() : '';
$response = $submittedTool === '' ? [] : postResult($submittedTool);

function resultPanel(array $result, bool $copy = false): void
{
    $error = $result['error'] ?? '';
    $value = $result['value'] ?? '';
    $detail = $result['detail'] ?? '';
    ?>
    <div class="result<?= $error !== '' ? ' result-error' : '' ?>" data-result aria-live="polite">
        <div class="result-content"<?= $result === [] ? ' hidden' : '' ?>>
            <div class="result-detail" data-detail<?= $detail === '' ? ' hidden' : '' ?>><?= escape($detail) ?></div>
            <div class="result-value" data-value><?= escape($error !== '' ? $error : $value) ?></div>
        </div>
        <?php if ($copy): ?>
            <button type="button" class="button-copy" data-copy hidden>Скопировать</button>
        <?php endif; ?>
    </div>
    <?php
}

function numberTiles(array $numbers): void
{
    ?>
    <ul class="number-tiles">
        <?php foreach ($numbers as $number): ?>
            <li><?= escape((string) $number) ?></li>
        <?php endforeach; ?>
    </ul>
    <?php
}

function cityList(array $regions): void
{
    ?>
    <dl class="region-list">
        <?php foreach ($regions as $region => $cities): ?>
            <div>
                <dt><?= escape($region) ?></dt>
                <dd><?= escape(implode(', ', $cities)) ?></dd>
            </div>
        <?php endforeach; ?>
    </dl>
    <?php
}

function icon(string $name): void
{
    $paths = [
        'overview' => '<rect x="3.5" y="4" width="17" height="16" rx="2"/><path d="M3.5 9h17m-11 0v11"/>',
        'book' => '<path d="M12 6c-2.5-2-5.5-2.5-9-1v13c3.5-1.5 6.5-1 9 1 2.5-2 5.5-2.5 9-1V5c-3.5-1.5-6.5-1-9 1Zm0 0v13"/>',
        'questions' => '<path d="M20.5 11a8.5 8.5 0 0 1-8.5 8.5 9 9 0 0 1-3.4-.7l-4.1 1 .9-4A8.5 8.5 0 1 1 20.5 11Z"/><path d="M10 8.5a2 2 0 1 1 3.5 1.3c-1 .8-1.5 1.1-1.5 2.2m0 3h.01"/>',

        'power' => '<path d="m4 19 6-9m-6 0 6 9m5-13a2.5 2.5 0 1 1 5 0c0 2-2 3-5 5h5"/>',
        'time' => '<circle cx="12" cy="12" r="8"/><path d="M12 7v5l3 2"/>',
        'grid' => '<rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/>',
        'list' => '<path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01"/>',
        'sequence' => '<path d="M4 12h16m-5-5 5 5-5 5M4 7v10"/>',
        'map' => '<path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3V6Zm6-3v15m6-12v15"/>',
        'pin' => '<path d="M19 10c0 5-7 10-7 10s-7-5-7-10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2"/>',
        'translate' => '<path d="M3 6h10M8 3v3m3 0c-1 5-4 8-8 10m2-7c1 3 3 5 6 6m2 5 4-9 4 9m-6.7-3h5.4"/>',
        'text' => '<path d="M4 5h16M12 5v12m-3 3h6M4 5v3m16-3v3"/>',
        'calculator' => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8m-8 5h1m6 0h1m-8 4h1m6 0h1"/>',
        'upload' => '<path d="M12 15V4m-4 4 4-4 4 4M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/>',
    ];
    ?>
    <span class="tool-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><?= $paths[$name] ?></svg>
    </span>
    <?php
}

require_once __DIR__ . '/includes/project-content.php';

$requestedView = field($_GET, 'view');
$view = $submittedTool !== '' ? $submittedTool : $requestedView;
$task = $tasks[$view] ?? null;
$material = $materials[$view] ?? null;
$pageTitle = $task['title'] ?? $material['title'] ?? 'Практические задания';
$groupIcons = [
    'Вычисления' => 'calculator',
    'Последовательности' => 'grid',
    'Массивы и текст' => 'text',
    'Файлы' => 'upload',
];

function menuLink(string $link, string $label, string $symbol, bool $selected): void
{
    ?>
    <a href="<?= escape($link) ?>"<?= $selected ? ' aria-current="page"' : '' ?>>
        <?php icon($symbol); ?><span><?= escape($label) ?></span>
    </a>
    <?php
}

function studioNavigation(array $tasks, array $materials, string $view): void
{
    ?>
    <nav class="studio-nav" aria-label="Навигация Studio">
        <?php menuLink('./', 'Обзор', 'overview', !isset($tasks[$view]) && !isset($materials[$view])); ?>
        <p>Практика</p>
        <?php foreach ($tasks as $id => $item): ?>
            <?php menuLink('?view=' . $id, $item['title'], $item['icon'], $view === $id); ?>
        <?php endforeach; ?>
        <p>Материалы</p>
        <?php foreach ($materials as $id => $item): ?>
            <?php menuLink('?view=' . $id, $item['title'], $item['icon'], $view === $id); ?>
        <?php endforeach; ?>
    </nav>
    <?php
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($pageTitle) ?> — Studio.</title>
    <?php foreach (['style', 'components', 'responsive'] as $stylesheet): ?>
        <?php $asset = "assets/css/$stylesheet.css"; ?>
        <link rel="stylesheet" href="<?= $asset ?>?v=<?= filemtime(__DIR__ . '/' . $asset) ?>">
    <?php endforeach; ?>
    <script src="assets/js/main.js" defer></script>
</head>
<body>
    <div class="studio">
        <aside class="sidebar">
            <a class="wordmark" href="./" aria-label="Studio. Обзор">Studio<span>.</span></a>
            <div class="desktop-nav"><?php studioNavigation($tasks, $materials, $view); ?></div>
            <details class="mobile-nav">
                <summary>Меню</summary>
                <?php studioNavigation($tasks, $materials, $view); ?>
            </details>
        </aside>

        <main class="workspace">
            <?php if ($task): ?>
                <header class="view-header">
                    <a class="back-link" href="./">Обзор</a>
                    <h1><?= escape($task['title']) ?></h1>
                </header>
                <div class="task-layout">
                    <section class="task-brief" aria-labelledby="brief-title">
                        <?php icon($task['icon']); ?>
                        <h2 id="brief-title">Условие задания</h2>
                        <p><?= escape($task['requirement']) ?></p>
                        <?php if (isset($task['example'])): ?>
                            <code><?= escape($task['example']) ?></code>
                        <?php endif; ?>
                    </section>
                    <section class="tool-card" aria-labelledby="tool-title">
                        <h2 id="tool-title"><?= in_array($view, ['multiples', 'parity', 'digits', 'regions', 'letter-k'], true) ? 'Результат' : 'Инструмент' ?></h2>
                        <?php require __DIR__ . '/includes/tool-view.php'; ?>
                    </section>
                </div>
            <?php elseif ($material): ?>
                <header class="view-header">
                    <a class="back-link" href="./">Обзор</a>
                    <h1><?= escape($material['title']) ?></h1>
                </header>
                <section class="panel reading-panel" aria-label="<?= escape($material['title']) ?>">
                    <?php if ($view === 'theory'): ?>
                        <p class="study-goal">Цель работы — освоить основы PHP, работу с HTTP-запросами и создание серверных скриптов для веб-страниц.</p>
                    <?php endif; ?>
                    <ol class="reading-list">
                        <?php foreach ($material['items'] as $item): ?>
                            <li><?= escape($item) ?></li>
                        <?php endforeach; ?>
                    </ol>
                </section>
            <?php else: ?>
                <header class="view-header overview-header"><h1>Практические задания</h1></header>
                <div class="overview-top">
                    <section class="overview-hero" aria-labelledby="topic-title">
                        <div class="hero-art" aria-hidden="true">
                            <i></i><i></i><i></i><i></i><i></i>
                        </div>
                        <div class="hero-copy">
                            <h2 id="topic-title">PHP <span>и</span> HTTP</h2>
                            <p>Основы протокола HTTP и серверных скриптов</p>
                            <a class="button hero-link" href="?view=power">Начать с первого задания</a>
                        </div>
                    </section>
                    <section class="panel materials-panel" aria-labelledby="materials-title">
                        <h2 id="materials-title">Материалы</h2>
                        <?php foreach ($materials as $id => $item): ?>
                            <a class="material-link" href="?view=<?= $id ?>">
                                <?php icon($item['icon']); ?><span><?= escape($item['title']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </section>
                </div>
                <div class="group-grid">
                    <?php foreach ($groups as $group => $ids): ?>
                        <section class="panel group-panel">
                            <h2><?php icon($groupIcons[$group]); ?><?= escape($group) ?></h2>
                            <ul>
                                <?php foreach ($ids as $id): ?>
                                    <li><a href="?view=<?= $id ?>"><?= escape($tasks[$id]['title']) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </section>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
