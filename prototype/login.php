<?php
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/database.php';

$email = trim(post_value('email'));
$error = '';
$registered = isset($_SESSION['registered']);
unset($_SESSION['registered']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = post_value('password');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254 || $password === '') {
        $error = 'Συμπληρώστε έγκυρο email και κωδικό πρόσβασης.';
    } else {
        $user = (new UserAccount(db()))->authenticate($email, $password);
        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = (int) $user['role_id'];
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Το email ή ο κωδικός πρόσβασης είναι λανθασμένος.';
    }
}
page_header('Σύνδεση');
?>
<main class="account-page">
    <section class="account-card" aria-labelledby="form-title">
        <h1 id="form-title">Σύνδεση</h1>
        <?php if ($registered): ?><p class="notice" role="status">Η εγγραφή ολοκληρώθηκε. Μπορείτε να συνδεθείτε.</p><?php endif; ?>
        <?php if ($error !== ''): ?><p class="error" role="alert"><?= h($error) ?></p><?php endif; ?>
        <form class="form-fields" method="post">
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" autocomplete="username" maxlength="254" value="<?= h($email) ?>" required>
            </div>
            <div class="field">
                <label for="password">Κωδικός πρόσβασης</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button class="button" type="submit">Σύνδεση</button>
        </form>
        <p>Δεν έχετε λογαριασμό; <a href="register.php">Εγγραφή</a></p>
    </section>
</main>
<script src="assets/forms.js" defer></script>
<?php page_footer(); ?>
