<?php
require_once __DIR__ . '/layout.php';
require_login();
$menu = menu_for_role((int) $_SESSION['role_id']);
$section = $_GET['section'] ?? '';
if (is_string($section) && isset($menu[$section])) {
    $title = $menu[$section];
} else {
    http_response_code(403);
    $title = 'Forbidden Action';
}
page_header($title);
?>
<main class="dashboard-page">
    <h1><?= h($title) ?></h1>
    <a href="dashboard.php">Επιστροφή στον πίνακα ελέγχου</a>
</main>
<?php page_footer(); ?>
