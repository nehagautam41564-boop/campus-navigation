<?php // pages/home.php ?>
<div class="page-home">
    <div class="hero">
        <div class="hero-badge">511 Acres Campus</div>
        <h1 class="hero-title">Navigate<br><em>GBU Campus</em></h1>
        <p class="hero-sub">Explore Gautam Buddha University — find buildings, facilities, directions and more across the vast 511-acre campus in Greater Noida.</p>
        <div class="hero-actions">
            <a href="?page=map" class="btn btn-primary">Open Campus Map</a>
            <a href="?page=buildings" class="btn btn-outline">Browse Buildings</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-row">
        <div class="stat-card">
            <span class="stat-num">511</span>
            <span class="stat-label">Acres Campus</span>
        </div>
        <div class="stat-card">
            <span class="stat-num">20+</span>
            <span class="stat-label">Buildings</span>
        </div>
        <div class="stat-card">
            <span class="stat-num">18</span>
            <span class="stat-label">Hostels</span>
        </div>
        <div class="stat-card">
            <span class="stat-num">8</span>
            <span class="stat-label">Schools</span>
        </div>
    </div>

    <!-- Quick Access -->
    <section class="quick-section">
        <h2 class="section-title">Quick Access</h2>
        <div class="quick-grid">
            <?php
            $quick = [
                ['id'=>8,  'icon'=>'📚', 'label'=>'Central Library'],
                ['id'=>15, 'icon'=>'🍽️', 'label'=>'Cafeteria'],
                ['id'=>17, 'icon'=>'🏥', 'label'=>'Health Centre'],
                ['id'=>6,  'icon'=>'🏛️', 'label'=>'Admin Office'],
                ['id'=>13, 'icon'=>'💪', 'label'=>'Sports Complex'],
                ['id'=>18, 'icon'=>'🚌', 'label'=>'Main Gate'],
            ];
            foreach ($quick as $q):
                $loc = getLocationById($q['id'], $locations);
            ?>
            <a href="?page=map&highlight=<?= $q['id'] ?>" class="quick-card">
                <span class="quick-icon"><?= $q['icon'] ?></span>
                <span class="quick-name"><?= $q['label'] ?></span>
                <span class="quick-arrow">→</span>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Mini Map Preview -->
    <section class="mini-map-section">
        <div class="mini-map-header">
            <h2 class="section-title">Campus Map Preview</h2>
            <a href="?page=map" class="btn btn-sm">View Full Map →</a>
        </div>
        <div id="miniMap" class="mini-map"></div>
    </section>

    <!-- All Locations List -->
    <section class="recent-section">
        <h2 class="section-title">All Campus Locations</h2>
        <div class="location-list">
            <?php foreach (array_slice($locations, 0, 8) as $loc):
                global $categories;
                $cat = $categories[$loc['category']];
            ?>
            <a href="?page=map&highlight=<?= $loc['id'] ?>" class="location-row">
                <span class="loc-icon" style="background: <?= $cat['color'] ?>22; color: <?= $cat['color'] ?>"><?= $cat['icon'] ?></span>
                <div class="loc-info">
                    <span class="loc-name"><?= htmlspecialchars($loc['name']) ?></span>
                    <span class="loc-cat"><?= $cat['label'] ?></span>
                </div>
                <span class="loc-timing"><?= $loc['timings'] ?></span>
                <span class="loc-arrow">›</span>
            </a>
            <?php endforeach; ?>
        </div>
        <a href="?page=buildings" class="view-all-link">View all <?= count($locations) ?> locations →</a>
    </section>
</div>

<script>
window.miniMapLocations = <?= json_encode(array_values($locations)) ?>;
window.campusCenter = [<?= CAMPUS_LAT ?>, <?= CAMPUS_LNG ?>];
</script>
