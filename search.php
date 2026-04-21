<?php // pages/search.php ?>
<div class="page-search">
    <div class="page-header">
        <h1>Search Results</h1>
        <?php if ($search_query): ?>
        <p>Results for "<strong><?= htmlspecialchars($search_query) ?></strong>" — <?= count($search_results) ?> found</p>
        <?php endif; ?>
    </div>

    <?php if (!empty($search_results)): ?>
    <div class="search-results">
        <?php foreach ($search_results as $loc):
            $cat = $categories[$loc['category']];
        ?>
        <div class="search-result-card">
            <div class="src-icon" style="background: <?= $cat['color'] ?>22; color: <?= $cat['color'] ?>">
                <?= $cat['icon'] ?>
            </div>
            <div class="src-body">
                <h3><?= htmlspecialchars($loc['name']) ?></h3>
                <span class="src-cat" style="color: <?= $cat['color'] ?>"><?= $cat['label'] ?></span>
                <p><?= htmlspecialchars($loc['description']) ?></p>
                <div class="src-meta">
                    <span>⏱ <?= $loc['timings'] ?></span>
                    <span>🏢 <?= $loc['floors'] ?> Floor(s)</span>
                </div>
            </div>
            <div class="src-actions">
                <a href="?page=map&highlight=<?= $loc['id'] ?>" class="btn btn-sm">📍 Map</a>
                <a href="?page=directions&to=<?= $loc['id'] ?>" class="btn btn-sm btn-outline">↗ Go</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php elseif ($search_query): ?>
    <div class="no-results">
        <span class="no-results-icon">🔍</span>
        <h3>No results found</h3>
        <p>Try searching for building names, departments, or facilities like "library", "hostel", "cricket".</p>
        <a href="?page=buildings" class="btn btn-primary">Browse All Buildings</a>
    </div>
    <?php endif; ?>
</div>
