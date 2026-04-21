<?php // pages/map.php
$highlight = isset($_GET['highlight']) ? (int)$_GET['highlight'] : 0;
$highlighted_loc = $highlight ? getLocationById($highlight, $locations) : null;
?>
<div class="page-map">
    <div class="map-layout">
        <!-- Left Panel -->
        <div class="map-panel" id="mapPanel">
            <div class="panel-header">
                <h2>Campus Map</h2>
                <div class="map-controls">
                    <button class="ctrl-btn" id="locateMe" title="My Location">⊕</button>
                    <button class="ctrl-btn" id="resetView" title="Reset View">⊞</button>
                </div>
            </div>

            <!-- Category Filters -->
            <div class="map-filters">
                <button class="filter-btn active" data-cat="all">All</button>
                <?php foreach ($categories as $key => $cat): ?>
                <button class="filter-btn" data-cat="<?= $key ?>" style="--fc: <?= $cat['color'] ?>">
                    <?= $cat['icon'] ?>
                </button>
                <?php endforeach; ?>
            </div>

            <!-- Location Info Panel -->
            <?php if ($highlighted_loc): ?>
            <div class="loc-detail-card" id="locDetail">
                <?php
                $cat = $categories[$highlighted_loc['category']];
                ?>
                <div class="loc-detail-header" style="background: <?= $cat['color'] ?>">
                    <span class="loc-d-icon"><?= $cat['icon'] ?></span>
                    <div>
                        <h3><?= htmlspecialchars($highlighted_loc['name']) ?></h3>
                        <span><?= $cat['label'] ?></span>
                    </div>
                </div>
                <div class="loc-detail-body">
                    <p><?= htmlspecialchars($highlighted_loc['description']) ?></p>
                    <div class="loc-meta">
                        <div class="meta-item">⏱ <?= $highlighted_loc['timings'] ?></div>
                        <div class="meta-item">🏢 <?= $highlighted_loc['floors'] ?> Floor(s)</div>
                    </div>
                    <div class="loc-depts">
                        <?php foreach ($highlighted_loc['departments'] as $dept): ?>
                        <span class="dept-tag"><?= htmlspecialchars($dept) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="loc-facilities">
                        <strong>Facilities:</strong>
                        <span><?= implode(', ', $highlighted_loc['facilities']) ?></span>
                    </div>
                    <a href="?page=directions&to=<?= $highlighted_loc['id'] ?>" class="btn btn-primary btn-full">
                        ↗ Get Directions
                    </a>
                </div>
            </div>
            <?php else: ?>
            <div class="loc-detail-card" id="locDetail" style="display:none"></div>
            <?php endif; ?>

            <!-- Locations List -->
            <div class="map-list" id="mapList">
                <?php foreach ($locations as $loc):
                    $cat = $categories[$loc['category']];
                ?>
                <div class="map-list-item <?= $highlight === $loc['id'] ? 'active' : '' ?>"
                     data-id="<?= $loc['id'] ?>"
                     data-lat="<?= $loc['lat'] ?>"
                     data-lng="<?= $loc['lng'] ?>"
                     data-cat="<?= $loc['category'] ?>">
                    <span class="mli-icon" style="color: <?= $cat['color'] ?>"><?= $cat['icon'] ?></span>
                    <div class="mli-info">
                        <span class="mli-name"><?= htmlspecialchars($loc['name']) ?></span>
                        <span class="mli-time"><?= $loc['timings'] ?></span>
                    </div>
                    <span class="mli-arrow">›</span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Map -->
        <div id="mainMap" class="main-map"></div>
    </div>
</div>

<script>
window.allLocations = <?= json_encode(array_values($locations)) ?>;
window.allCategories = <?= json_encode($categories) ?>;
window.campusCenter = [<?= CAMPUS_LAT ?>, <?= CAMPUS_LNG ?>];
window.highlightId = <?= $highlight ?: 'null' ?>;
</script>
