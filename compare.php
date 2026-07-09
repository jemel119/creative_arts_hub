<?php
$pageTitle = 'Find Your Craft';
require 'includes/data.php';
require 'includes/header.php';
require 'includes/nav.php';
?>
    <main>
        <section class="page-intro">
            <h1>Find Your Craft</h1>
            <p>Not sure where to start? Compare disciplines side by side.</p>
        </section>

        <div class="compare-grid" role="table" aria-label="Craft comparison">
            <div class="compare-row compare-head" role="row">
                <span role="columnheader">Discipline</span>
                <span role="columnheader">Time to Learn</span>
                <span role="columnheader">Starting Cost</span>
                <span role="columnheader">Skill Level</span>
                <span role="columnheader">Best For</span>
            </div>
            <?php foreach ($disciplines as $d): ?>
            <div class="compare-row" role="row">
                <span role="cell" data-label="Discipline"><strong><?= htmlspecialchars($d['name']) ?></strong></span>
                <span role="cell" data-label="Time to Learn"><?= htmlspecialchars($d['time']) ?></span>
                <span role="cell" data-label="Starting Cost"><?= htmlspecialchars($d['cost']) ?></span>
                <span role="cell" data-label="Skill Level"><?= htmlspecialchars($d['level']) ?></span>
                <span role="cell" data-label="Best For"><?= htmlspecialchars($d['best_for']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
<?php require 'includes/footer.php'; ?>
