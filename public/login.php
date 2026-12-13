<?php
declare(strict_types=1);
error_reporting(E_ALL);

require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';

function e(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

function get_field(string $key): string
{
    if (isset($_POST[$key]) && is_string($_POST[$key])) {
        return $_POST[$key];
    }
    return '';
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(get_field('username'));
    $password = get_field('password');

    if (!csrf_validate(get_field('csrf_token'))) {
        http_response_code(403);
        $error = 'Invalid CSRF token.';
    } else {
        $user = user_find($username);
        if ($user !== null && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: dashboard.php', true, 302);
            exit;
        }
        $error = 'Wrong username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login</title>
</head>
<body>
  <h1>Login</h1>
  <?php if ($error !== '') { ?>
    <p class="error"><?= e($error) ?></p>
  <?php } ?>
  <form method="post" action="login.php">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Username <input type="text" name="username" value="<?= e($username) ?>"></label><br>
    <label>Password <input type="password" name="password"></label><br>
    <button type="submit">Log in</button>
  </form>
  <p><a href="register.php">Need an account? Register</a></p>
</body>
</html>
