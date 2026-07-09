<?php
$pageTitle = 'Gallery';
require 'includes/data.php';
require 'includes/header.php';
require 'includes/nav.php';
?>
    <main>
        <section class="page-intro">
            <h1>Member Gallery</h1>
            <p>Click any piece to view it full size.</p>
        </section>

        <div class="masonry">
            <?php foreach ($members as $m): ?>
            <a href="#member-<?= (int)$m['id'] ?>" class="masonry-item">
                <img class="avatar-tile" src="<?= htmlspecialchars($m['img']) ?>" alt="<?= htmlspecialchars($m['name']) ?>">
                <span class="masonry-caption"><?= htmlspecialchars($m['name']) ?></span>
            </a>
            <?php endforeach; ?>
        </div>

        <?php foreach ($members as $m): ?>
        <div id="member-<?= (int)$m['id'] ?>" class="lightbox">
            <a href="#" class="lightbox-close" aria-label="Close">&times;</a>
            <div class="lightbox-content">
                <img class="avatar-tile avatar-lg" src="<?= htmlspecialchars($m['img']) ?>" alt="<?= htmlspecialchars($m['name']) ?>">
                <h2><?= htmlspecialchars($m['name']) ?></h2>
                <p class="discipline-tag"><?= htmlspecialchars($m['discipline']) ?></p>
                <p><?= htmlspecialchars($m['bio']) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </main>
<?php require 'includes/footer.php'; ?>