<?php
session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);

/** Store accounts and check their credentials against the users table. */
class UserAccount
{
    public function __construct(private PDO $connection) {}

    /** Save the account. A duplicate username or email returns false. */
    public function register(string $username, string $email, string $password, int $role): bool
    {
        $statement = $this->connection->prepare(
            'INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)'
        );
        try {
            $statement->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? 0) == 1062) {
                return false;
            }
            throw $error;
        }
        return true;
    }

    /** Return the account when the email and password match. */
    public function authenticate(string $email, string $password): ?array
    {
        if (strlen($password) > 72 || str_contains($password, "\0")) {
            return null;
        }
        $statement = $this->connection->prepare(
            'SELECT id, username, password_hash, role_id FROM users WHERE email = ?'
        );
        $statement->execute([$email]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }
        return $user;
    }
}

/** Escape text displayed in a page or input value. */
function h(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Read a text field. Missing or malformed fields are treated as empty. */
function post_value(string $name): string
{
    return is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
}

/** Send a visitor to the login form before showing a protected page. */
function require_login(): void
{
    if (!isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id'])) {
        header('Location: login.php');
        exit;
    }
}

/** Supply the same list of allowed pages to the dashboard and the access check. */
function menu_for_role(int $role): array
{
    if ($role === 1) {
        return [
            'catalogue' => 'Κατάλογος βιβλίων',
            'my-reservations' => 'Οι κρατήσεις μου',
            'my-loans' => 'Οι δανεισμοί μου',
        ];
    }
    if ($role === 2) {
        return [
            'manage-books' => 'Διαχείριση βιβλίων',
            'manage-reservations' => 'Διαχείριση κρατήσεων',
            'manage-loans' => 'Διαχείριση δανεισμών',
        ];
    }
    return [];
}
