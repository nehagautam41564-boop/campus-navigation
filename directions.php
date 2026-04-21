<?php // pages/directions.php
$to_id = isset($_GET['to']) ? (int)$_GET['to'] : 0;
$from_id = isset($_GET['from']) ? (int)$_GET['from'] : 0;
$dest = $to_id ? getLocationById($to_id, $locations) : null;
$origin = $from_id ? getLocationById($from_id, $locations) : null;
?>
<div class="page-directions">
    <div class="page-header">
        <h1>Get Directions</h1>
        <p>Find the best route between campus locations</p>
    </div>

    <div class="directions-layout">
        <!-- Form -->
        <div class="dir-form-panel">
            <form method="GET" action="index.php" class="dir-form">
                <input type="hidden" name="page" value="directions">

                <div class="dir-field">
                    <label>📍 From</label>
                    <select name="from" class="dir-select">
                        <option value="0">-- Select Starting Point --</option>
                        <?php foreach ($locations as $loc): ?>
                        <option value="<?= $loc['id'] ?>" <?= $from_id === $loc['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($loc['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="dir-swap">
                    <button type="button" class="swap-btn" id="swapBtn">⇅</button>
                </div>

                <div class="dir-field">
                    <label>🎯 To</label>
                    <select name="to" class="dir-select">
                        <option value="0">-- Select Destination --</option>
                        <?php foreach ($locations as $loc): ?>
                        <option value="<?= $loc['id'] ?>" <?= $to_id === $loc['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($loc['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Show Route</button>
            </form>

            <?php if ($origin && $dest): ?>
            <div class="route-info">
                <div class="route-from">
                    <span class="route-dot from-dot"></span>
                    <div>
                        <small>From</small>
                        <strong><?= htmlspecialchars($origin['name']) ?></strong>
                    </div>
                </div>
                <div class="route-line"></div>
                <div class="route-to">
                    <span class="route-dot to-dot"></span>
                    <div>
                        <small>To</small>
                        <strong><?= htmlspecialchars($dest['name']) ?></strong>
                    </div>
                </div>
                <div class="route-est">
                    <span>🚶 ~5-10 min walk</span>
                    <span>📏 Est. distance calculated on map</span>
                </div>
            </div>
            <?php elseif ($dest && !$origin): ?>
            <div class="dest-info">
                <h3>Destination</h3>
                <div class="dest-card">
                    <?php $cat = $categories[$dest['category']]; ?>
                    <span class="dest-icon" style="color: <?= $cat['color'] ?>"><?= $cat['icon'] ?></span>
                    <div>
                        <strong><?= htmlspecialchars($dest['name']) ?></strong>
                        <small><?= $dest['timings'] ?></small>
                    </div>
                </div>
                <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 1rem;">
                    Select a starting point to calculate route
                </p>
            </div>
            <?php endif; ?>

            <!-- Walking Landmarks -->
            <?php if ($dest): ?>
            <div class="landmarks-section">
                <h4>Nearby Landmarks</h4>
                <?php
                $nearby = array_filter($locations, function($l) use ($dest) {
                    if ($l['id'] === $dest['id']) return false;
                    $dist = sqrt(pow($l['lat'] - $dest['lat'], 2) + pow($l['lng'] - $dest['lng'], 2));
                    return $dist < 0.003;
                });
                foreach (array_slice(array_values($nearby), 0, 4) as $n):
                    $nc = $categories[$n['category']];
                ?>
                <a href="?page=directions&to=<?= $n['id'] ?>" class="landmark-item">
                    <span><?= $nc['icon'] ?></span>
                    <span><?= htmlspecialchars($n['name']) ?></span>
                    <span>→</span>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Map -->
        <div id="dirMap" class="dir-map"></div>
    </div>
</div>

<script>
window.allLocations = <?= json_encode(array_values($locations)) ?>;
window.campusCenter = [<?= CAMPUS_LAT ?>, <?= CAMPUS_LNG ?>];
window.dirFrom = <?= $origin ? json_encode($origin) : 'null' ?>;
window.dirTo = <?= $dest ? json_encode($dest) : 'null' ?>;
</script>
