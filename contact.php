<?php
$pageTitle = 'Commission';
require 'includes/data.php';

$errors = [];
$submitted = false;
$name = $email = $discipline = $message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email      = htmlspecialchars(trim($_POST['email'] ?? ''));
    $discipline = htmlspecialchars(trim($_POST['discipline'] ?? ''));
    $message    = htmlspecialchars(trim($_POST['message'] ?? ''));

    if ($name === '') {
        $errors[] = 'Name is required.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email is required.';
    }
    if ($message === '') {
        $errors[] = 'Please describe the piece you have in mind.';
    }

    if (empty($errors)) {
        $submitted = true;
        session_start();
        $_SESSION['last_inquiry'] = [
            'name' => $name,
            'discipline' => $discipline
        ];
    }
}

require 'includes/header.php';
require 'includes/nav.php';
?>
    <main>
        <section class="page-intro">
            <h1>Commission a Piece</h1>
            <p>Tell us what you're picturing — a member will follow up directly.</p>
        </section>

        <?php if ($submitted): ?>
            <div class="alert success">
                Thanks, <?= $name ?>! Your <?= $discipline !== '' ? $discipline : 'commission' ?> inquiry was received. We'll reach out at <?= $email ?>.
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= $err ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="commission-form" method="POST" action="contact.php" novalidate>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?= $name ?>">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= $email ?>">

            <label for="discipline">Discipline</label>
            <select id="discipline" name="discipline">
                <option value="">Any / not sure</option>
                <?php foreach ($disciplines as $d): ?>
                    <option value="<?= htmlspecialchars($d['name']) ?>" <?= $discipline === $d['name'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="message">Describe the piece</label>
            <textarea id="message" name="message" rows="5"><?= $message ?></textarea>

            <button type="submit" class="btn">Send Inquiry</button>
        </form>
    </main>
<?php require 'includes/footer.php'; ?>
