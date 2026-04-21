<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/locations.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$allowed_pages = ['home', 'map', 'buildings', 'directions', 'search'];
if (!in_array($page, $allowed_pages)) $page = 'home';

// Handle search
$search_results = [];
$search_query = '';
if ($page === 'search' && isset($_GET['q'])) {
    $search_query = trim($_GET['q']);
    $search_results = searchLocations($search_query, $locations);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GBU Campus Navigator</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body data-page="<?= $page ?>">

<!-- Sidebar -->
<nav class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">GBU</div>
        <div class="brand-text">
            <span class="brand-name">Campus Navigator</span>
            <span class="brand-sub">Gautam Buddha University</span>
        </div>
    </div>

    <div class="search-box">
        <form method="GET" action="index.php">
            <input type="hidden" name="page" value="search">
            <input type="text" name="q" placeholder="Search building, dept..." 
                   value="<?= htmlspecialchars($search_query) ?>" autocomplete="off">
            <button type="submit">⌕</button>
        </form>
    </div>

    <ul class="nav-links">
        <li class="<?= $page === 'home' ? 'active' : '' ?>">
            <a href="?page=home"><span class="icon">⌂</span> Home</a>
        </li>
        <li class="<?= $page === 'map' ? 'active' : '' ?>">
            <a href="?page=map"><span class="icon">◉</span> Campus Map</a>
        </li>
        <li class="<?= $page === 'buildings' ? 'active' : '' ?>">
            <a href="?page=buildings"><span class="icon">▣</span> Buildings</a>
        </li>
        <li class="<?= $page === 'directions' ? 'active' : '' ?>">
            <a href="?page=directions"><span class="icon">↗</span> Get Directions</a>
        </li>
    </ul>

    <div class="sidebar-categories">
        <p class="cat-label">Filter by Category</p>
        <?php foreach ($categories as $key => $cat): ?>
        <a href="?page=buildings&cat=<?= $key ?>" class="cat-tag" style="--cat-color: <?= $cat['color'] ?>">
            <?= $cat['icon'] ?> <?= $cat['label'] ?>
        </a>
        <?php endforeach; ?>
    </div>
</nav>

<!-- Mobile Toggle -->
<button class="menu-toggle" id="menuToggle">☰</button>

<!-- Main Content -->
<main class="main-content">
    <?php
    switch($page) {
        case 'home':     include 'pages/home.php'; break;
        case 'map':      include 'pages/map.php'; break;
        case 'buildings': include 'pages/buildings.php'; break;
        case 'directions': include 'pages/directions.php'; break;
        case 'search':   include 'pages/search.php'; break;
    }
    ?>
</main>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="assets/js/map.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
