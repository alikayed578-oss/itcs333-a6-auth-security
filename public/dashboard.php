<?php
declare(strict_types=1);
error_reporting(E_ALL);

function e(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php', true, 302);
    exit;
}

$username = isset($_SESSION['username']) ? (string) $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
</head>
<body>
  <h1>Dashboard</h1>
  <p>Welcome, <?= e($username) ?>!</p>
  <p><a href="logout.php">Log out</a></p>
</body>
</html>
