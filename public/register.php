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
    } elseif ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } elseif (!user_create($username, $password)) {
        $error = 'This username is already taken.';
    } else {
        header('Location: login.php', true, 302);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Register</title>
</head>
<body>
  <h1>Register</h1>
  <?php if ($error !== '') { ?>
    <p class="error"><?= e($error) ?></p>
  <?php } ?>
  <form method="post" action="register.php">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Username <input type="text" name="username" value="<?= e($username) ?>"></label><br>
    <label>Password <input type="password" name="password"></label><br>
    <button type="submit">Register</button>
  </form>
  <p><a href="login.php">Already have an account? Log in</a></p>
</body>
</html>
