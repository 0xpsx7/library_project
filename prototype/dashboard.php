<?php
require_once __DIR__ . '/layout.php';
require_login();
$role = (int) $_SESSION['role_id'];
page_header('Πίνακας ελέγχου');
?>
<main class="dashboard-page">
    <h1>Πίνακας ελέγχου</h1>
    <p>Καλώς ήρθες, <strong><?= h($_SESSION['username']) ?></strong>.</p>
    <p>Ρόλος: <?= $role === 1 ? 'Μέλος' : 'Βιβλιοθηκονόμος' ?></p>
    <nav class="dashboard-menu" aria-label="Ενότητες λογαριασμού">
        <?php foreach (menu_for_role($role) as $key => $title): ?>
            <a href="page.php?section=<?= h($key) ?>"><?= h($title) ?></a>
        <?php endforeach; ?>
    </nav>
</main>
<?php page_footer(); ?>
