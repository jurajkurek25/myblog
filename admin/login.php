<?php
require __DIR__ . '/../config.php';
session_start();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';
    if ($user === ADMIN_USER && password_verify($pass, ADMIN_PASS)) {
        $_SESSION['admin'] = true;
        header('Location: index.php'); exit;
    }
    $error = 'Nesprávne prihlasovacie údaje.';
}
?><!DOCTYPE html>
<html lang="sk">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Administrácia — prihlásenie</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { background: #000; color: #fff; font-family: 'Times New Roman', Times, serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
form { width: 320px; }
h1 { font-size: 1.4rem; font-weight: normal; margin-bottom: 40px; }
label { display: block; font-size: 0.85rem; opacity: 0.6; margin-bottom: 6px; }
input[type=text], input[type=password] { width: 100%; background: #000; border: 1px solid #fff; color: #fff; font-family: 'Times New Roman', Times, serif; font-size: 1rem; padding: 10px; margin-bottom: 20px; outline: none; }
input[type=text]:focus, input[type=password]:focus { border-color: #aaa; }
button { background: #fff; color: #000; border: none; font-family: 'Times New Roman', Times, serif; font-size: 1rem; padding: 10px 30px; cursor: pointer; }
button:hover { background: #ddd; }
.error { font-size: 0.85rem; color: #f55; margin-bottom: 20px; }
</style>
</head>
<body>
<form method="post">
  <h1>Administrácia</h1>
  <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <label>Používateľ</label>
  <input type="text" name="username" autocomplete="username" required>
  <label>Heslo</label>
  <input type="password" name="password" autocomplete="current-password" required>
  <button type="submit">Prihlásiť</button>
</form>
</body>
</html>
