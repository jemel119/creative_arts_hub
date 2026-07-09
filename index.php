<?php
$pageTitle = 'Home';
require 'includes/data.php';
require 'includes/header.php';
require 'includes/nav.php';
?>
    <main>
        <section class="hero">
            <h1>Where Makers Find Their People</h1>
            <p>A home for illustrators, potters, weavers, and everyone in between. Browse the gallery, compare crafts, or commission a piece.</p>
            <a class="btn" href="gallery.php">Explore the Gallery</a>
        </section>

        <section class="featured">
            <h2>Featured Members</h2>
            <div class="card-grid">
                <?php foreach (array_slice($members, 0, 3) as $m): ?>
                <article class="member-card">
                    <img class="avatar" src="<?= htmlspecialchars($m['img']) ?>" alt="<?= htmlspecialchars($m['name']) ?>">
                    <h3><?= htmlspecialchars($m['name']) ?></h3>
                    <p class="discipline-tag"><?= htmlspecialchars($m['discipline']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
<?php require 'includes/footer.php'; ?>