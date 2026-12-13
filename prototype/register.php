<?php
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/database.php';

$username = trim(post_value('username'));
$email = trim(post_value('email'));
$role = post_value('role_id');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = post_value('password');
    $codes = ['1' => 'MEMB2026', '2' => 'LIBR2026'];
    if ($username === '' || mb_strlen($username, 'UTF-8') > 50) {
        $error = 'Συμπληρώστε ένα όνομα χρήστη έως 50 χαρακτήρες.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $error = 'Συμπληρώστε μια έγκυρη διεύθυνση email.';
    } elseif (mb_strlen($password, 'UTF-8') < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
        $error = 'Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 8 χαρακτήρες και έως 72 byte.';
    } elseif (!isset($codes[$role])) {
        $error = 'Επιλέξτε τον ρόλο σας.';
    } elseif (trim(post_value('registration_code')) !== $codes[$role]) {
        $error = 'Ο κωδικός εγγραφής δεν αντιστοιχεί στον επιλεγμένο ρόλο.';
    } elseif (!(new UserAccount(db()))->register($username, $email, $password, (int) $role)) {
        $error = 'Το όνομα χρήστη ή το email χρησιμοποιείται ήδη.';
    } else {
        $_SESSION['registered'] = true;
        header('Location: login.php');
        exit;
    }
}
page_header('Εγγραφή');
?>
<main class="account-page">
    <section class="account-card" aria-labelledby="form-title">
        <h1 id="form-title">Εγγραφή</h1>
        <?php if ($error !== ''): ?><p class="error" role="alert"><?= h($error) ?></p><?php endif; ?>
        <form class="form-fields" method="post">
            <div class="field">
                <label for="username">Όνομα χρήστη</label>
                <input id="username" name="username" autocomplete="username" maxlength="50" value="<?= h($username) ?>" required>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" autocomplete="email" maxlength="254" value="<?= h($email) ?>" required>
            </div>
            <div class="field">
                <label for="password">Κωδικός πρόσβασης</label>
                <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" aria-describedby="password-hint" required>
                <small id="password-hint">Τουλάχιστον 8 χαρακτήρες.</small>
            </div>
            <div class="field">
                <label for="role_id">Ρόλος</label>
                <select id="role_id" name="role_id" required>
                    <option value="">Επιλέξτε ρόλο</option>
                    <option value="1" <?= $role === '1' ? 'selected' : '' ?>>Μέλος</option>
                    <option value="2" <?= $role === '2' ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
                </select>
            </div>
            <div class="field">
                <label for="registration_code">Κωδικός εγγραφής</label>
                <input type="password" id="registration_code" name="registration_code" autocomplete="off" aria-describedby="code-hint" required>
                <small id="code-hint">Δίνεται από τη διεύθυνση της βιβλιοθήκης.</small>
            </div>
            <button class="button" type="submit">Δημιουργία λογαριασμού</button>
        </form>
        <p>Έχετε ήδη λογαριασμό; <a href="login.php">Σύνδεση</a></p>
    </section>
</main>
<script src="assets/forms.js" defer></script>
<?php page_footer(); ?>
