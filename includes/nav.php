<?php
$navItems = [
    ['label' => 'Home',               'href' => '/tb-white/'],
    ['label' => 'Events',             'href' => '/tb-white/events'],
    ['label' => 'Team',               'href' => '/tb-white/team'],
    ['label' => 'FAQ',                'href' => '/tb-white/faq'],
    ['label' => 'Press & Partners',   'href' => '/tb-white/press'],
    ['label' => 'Dining In & Contact','href' => '/tb-white/contact'],
    ['label' => 'Menu','href' => '/tb-white/menu'],
];
?>

<!-- ========== ORBITAL NAVIGATION ========== -->
<div class="core-container pulse" id="coreContainer">
    <button id="core"
            class="main-core"
            aria-label="Open navigation menu"
            aria-expanded="false"
            aria-controls="nav-menu">
        <img src="https://i.imgur.com/TFXKNHk.png" alt="Tiger Blues Logo" class="core-logo" />
    </button>
    <div class="core-label text-BLACK">MENU</div>
</div>

<nav aria-label="Main navigation" id="navMenu">
    <?php foreach ($navItems as $item): ?>
        <a href="<?= htmlspecialchars($item['href']) ?>"
           class="satellite"
           role="menuitem"
           tabindex="-1">
            <?= htmlspecialchars($item['label']) ?>
        </a>
    <?php endforeach; ?>
</nav>

<script src="/tb-white/assets/nav.js"></script>