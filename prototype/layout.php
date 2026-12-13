<?php
require_once __DIR__ . '/auth.php';

/** Print the shared navigation and load the map assets on the home page. */
function page_header(string $title, bool $with_map = false): void
{
    ?>
    <!doctype html>
    <html lang="el">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= h($title) ?> | Βιβλιοθήκη Αθηνών</title>
        <?php if ($with_map): ?>
            <link rel="stylesheet" href="assets/leaflet/leaflet.css">
            <script defer src="assets/leaflet/leaflet.js"></script>
            <script defer src="assets/map.js"></script>
        <?php endif; ?>
        <link rel="stylesheet" href="assets/style.css">
    </head>
    <body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="index.php">
                <span class="book-mark" aria-hidden="true"><i></i><i></i><i></i></span>
                Βιβλιοθήκη Αθηνών
            </a>
            <nav class="site-nav" aria-label="Κύρια πλοήγηση">
                <a href="index.php#visit">Επίσκεψη</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php">Πίνακας ελέγχου</a>
                    <form method="post" action="logout.php">
                        <button class="nav-button" type="submit">Αποσύνδεση</button>
                    </form>
                <?php else: ?>
                    <a class="nav-button" href="login.php">Σύνδεση</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <?php
}

/** Close the page with the library name and coursework identification. */
function page_footer(): void
{
    ?>
    <footer class="site-footer">
        <span>Δημοτική Βιβλιοθήκη Αθηνών</span>
        <span>Εκπαιδευτική εφαρμογή · CN5006</span>
    </footer>
    </body>
    </html>
    <?php
}
