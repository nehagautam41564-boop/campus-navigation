<?php // pages/buildings.php
$filter_cat = isset($_GET['cat']) ? $_GET['cat'] : 'all';
$filtered = ($filter_cat === 'all') ? $locations : array_values(getLocationsByCategory($filter_cat, $locations));
?>
<div class="page-buildings">
    <div class="page-header">
        <h1>Campus Buildings</h1>
        <p><?= count($filtered) ?> location<?= count($filtered) != 1 ? 's' : '' ?> found</p>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <a href="?page=buildings" class="filter-pill <?= $filter_cat === 'all' ? 'active' : '' ?>">All</a>
        <?php foreach ($categories as $key => $cat): ?>
        <a href="?page=buildings&cat=<?= $key ?>"
           class="filter-pill <?= $filter_cat === $key ? 'active' : '' ?>"
           style="--fp-color: <?= $cat['color'] ?>">
            <?= $cat['icon'] ?> <?= $cat['label'] ?>
        </a> 
        <?php endforeach; ?>
    </div>

    <!-- Buildings Grid -->
    <div class="buildings-grid">
        <?php foreach ($filtered as $loc):
            $cat = $categories[$loc['category']];
        ?>
        <div class="building-card" onclick="window.location='?page=map&highlight=<?= $loc['id'] ?>'">
            <div class="bc-header" style="background: <?= $cat['color'] ?>">
                <span class="bc-icon"><?= $cat['icon'] ?></span>
                <span class="bc-short"><?= htmlspecialchars($loc['short']) ?></span>
            </div>
            <div class="bc-body">
                <h3 class="bc-name"><?= htmlspecialchars($loc['name']) ?></h3>
                <p class="bc-desc"><?= htmlspecialchars(substr($loc['description'], 0, 90)) ?>...</p>
                <div class="bc-meta">
                    <span class="bc-floor">🏢 <?= $loc['floors'] ?> Floor<?= $loc['floors'] > 1 ? 's' : '' ?></span>
                    <span class="bc-time">⏱ <?= $loc['timings'] ?></span>
                </div>
                <div class="bc-depts">
                    <?php foreach (array_slice($loc['departments'], 0, 3) as $d): ?>
                    <span class="dept-badge" style="border-color: <?= $cat['color'] ?>; color: <?= $cat['color'] ?>"><?= htmlspecialchars($d) ?></span>
                    <?php endforeach; ?>
                </div>
                <div class="bc-actions">
                    <a href="?page=map&highlight=<?= $loc['id'] ?>" class="bc-btn" onclick="event.stopPropagation()">📍 View on Map</a>
                    <a href="?page=directions&to=<?= $loc['id'] ?>" class="bc-btn bc-btn-dir" onclick="event.stopPropagation()">↗ Directions</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
