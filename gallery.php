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
                <div class="avatar-tile avatar-<?= $m['id'] % 3 ?>"><?= initials($m['name']) ?></div>
                <span class="masonry-caption"><?= htmlspecialchars($m['name']) ?></span>
            </a>
            <?php endforeach; ?>
        </div>

        <?php foreach ($members as $m): ?>
        <div id="member-<?= (int)$m['id'] ?>" class="lightbox">
            <a href="#" class="lightbox-close" aria-label="Close">&times;</a>
            <div class="lightbox-content">
                <div class="avatar-tile avatar-<?= $m['id'] % 3 ?> avatar-lg"><?= initials($m['name']) ?></div>
                <h2><?= htmlspecialchars($m['name']) ?></h2>
                <p class="discipline-tag"><?= htmlspecialchars($m['discipline']) ?></p>
                <p><?= htmlspecialchars($m['bio']) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </main>
<?php require 'includes/footer.php'; ?>
