<?php
require __DIR__ . '/../config.php';
session_start();
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
$id = (int)($_GET['id'] ?? 0);
$article = db()->prepare('SELECT * FROM articles WHERE id = ?');
$article->execute([$id]);
$article = $article->fetch();
if (!$article) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $body  = trim($_POST['body'] ?? '');
    if ($title === '' || $body === '') {
        $error = 'Vyplňte nadpis aj text.';
    } else {
        $stmt = db()->prepare('UPDATE articles SET title = ?, body = ? WHERE id = ?');
        $stmt->execute([$title, $body, $id]);
        header('Location: index.php'); exit;
    }
}
$title = $_POST['title'] ?? $article['title'];
$body  = $_POST['body']  ?? $article['body'];
?><!DOCTYPE html>
<html lang="sk">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Upraviť článok — Administrácia</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { background: #000; color: #fff; font-family: 'Times New Roman', Times, serif; }
a { color: #fff; text-decoration: none; }
a:hover { text-decoration: underline; }
header { padding: 40px; border-bottom: 1px solid #fff; display: flex; justify-content: space-between; align-items: baseline; }
header h1 { font-size: 1.4rem; font-weight: normal; }
header nav { font-size: 0.85rem; opacity: 0.6; }
header nav:hover { opacity: 1; }
main { max-width: 800px; margin: 0 auto; padding: 50px 40px; }
label { display: block; font-size: 0.8rem; opacity: 0.5; margin-bottom: 8px; margin-top: 28px; }
input[type=text], textarea { width: 100%; background: #000; border: 1px solid #555; color: #fff; font-family: 'Times New Roman', Times, serif; font-size: 1rem; padding: 12px; outline: none; }
input[type=text]:focus, textarea:focus { border-color: #fff; }
textarea { min-height: 420px; resize: vertical; line-height: 1.7; }
.actions { margin-top: 36px; display: flex; gap: 20px; align-items: center; }
.btn { border: 1px solid #fff; padding: 9px 26px; font-family: 'Times New Roman', Times, serif; font-size: 0.95rem; cursor: pointer; background: #000; color: #fff; }
.btn:hover { background: #fff; color: #000; }
.cancel { font-size: 0.85rem; opacity: 0.5; }
.cancel:hover { opacity: 1; }
.error { font-size: 0.85rem; color: #f55; margin-top: 20px; }
</style>
</head>
<body>
<header>
  <h1>Upraviť článok</h1>
  <nav><a href="index.php">← späť</a></nav>
</header>
<main>
  <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post">
    <label>Nadpis</label>
    <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" required>
    <label>Text článku</label>
    <textarea name="body" required><?= htmlspecialchars($body) ?></textarea>
    <div class="actions">
      <button class="btn" type="submit">Uložiť</button>
      <a class="cancel" href="index.php">zrušiť</a>
    </div>
  </form>
</main>
</body>
</html>
