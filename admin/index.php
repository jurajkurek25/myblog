<?php
require __DIR__ . '/../config.php';
session_start();
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
$articles = db()->query('SELECT id, title, created_at FROM articles ORDER BY created_at DESC')->fetchAll();
?><!DOCTYPE html>
<html lang="sk">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Administrácia — Juraj Augustín Kurek</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { background: #000; color: #fff; font-family: 'Times New Roman', Times, serif; }
a { color: #fff; text-decoration: none; }
a:hover { text-decoration: underline; }
header { padding: 40px; border-bottom: 1px solid #fff; display: flex; justify-content: space-between; align-items: baseline; }
header h1 { font-size: 1.4rem; font-weight: normal; }
header nav { font-size: 0.85rem; }
header nav a { margin-left: 24px; opacity: 0.6; }
header nav a:hover { opacity: 1; }
main { max-width: 800px; margin: 0 auto; padding: 50px 40px; }
.actions { margin-bottom: 40px; }
.btn { border: 1px solid #fff; padding: 8px 22px; font-family: 'Times New Roman', Times, serif; font-size: 0.95rem; cursor: pointer; background: #000; color: #fff; display: inline-block; }
.btn:hover { background: #fff; color: #000; text-decoration: none; }
table { width: 100%; border-collapse: collapse; }
th { text-align: left; font-weight: normal; font-size: 0.8rem; opacity: 0.5; padding-bottom: 12px; border-bottom: 1px solid #333; }
td { padding: 16px 0; border-bottom: 1px solid #1a1a1a; font-size: 0.95rem; vertical-align: top; }
td.date { font-size: 0.8rem; opacity: 0.5; width: 120px; }
td.ops { width: 100px; text-align: right; font-size: 0.8rem; }
td.ops a { opacity: 0.5; margin-left: 14px; }
td.ops a:hover { opacity: 1; }
.empty { font-style: italic; opacity: 0.5; }
</style>
</head>
<body>
<header>
  <h1>Administrácia</h1>
  <nav>
    <a href="../index.php">web</a>
    <a href="logout.php">odhlásiť</a>
  </nav>
</header>
<main>
  <div class="actions">
    <a class="btn" href="new.php">+ Nový článok</a>
  </div>
<?php if (empty($articles)): ?>
  <p class="empty">Zatiaľ žiadne články.</p>
<?php else: ?>
  <table>
    <tr><th>Nadpis</th><th>Dátum</th><th></th></tr>
    <?php foreach ($articles as $a): ?>
    <tr>
      <td><?= htmlspecialchars($a['title']) ?></td>
      <td class="date"><?= htmlspecialchars(date('j. n. Y', strtotime($a['created_at']))) ?></td>
      <td class="ops">
        <a href="edit.php?id=<?= (int)$a['id'] ?>">upraviť</a>
        <a href="delete.php?id=<?= (int)$a['id'] ?>" onclick="return confirm('Zmazať článok?')">zmazať</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>
</main>
</body>
</html>
