<?php
require __DIR__ . '/config.php';
$id = (int)($_GET['id'] ?? 0);
$article = db()->prepare('SELECT * FROM articles WHERE id = ?');
$article->execute([$id]);
$article = $article->fetch();
if (!$article) { header('Location: /'); exit; }
?><!DOCTYPE html>
<html lang="sk">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($article['title']) ?> — Juraj Augustín Kurek</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { background: #000; color: #fff; font-family: 'Times New Roman', Times, serif; }
a { color: #fff; text-decoration: none; }
a:hover { text-decoration: underline; }
header { padding: 60px 40px 40px; border-bottom: 1px solid #fff; }
header h1 { font-size: 2.2rem; font-weight: normal; letter-spacing: 0.05em; }
main { max-width: 720px; margin: 0 auto; padding: 60px 40px; }
.back { font-size: 0.85rem; opacity: 0.5; margin-bottom: 50px; display: block; }
.back:hover { opacity: 1; }
.date { font-size: 0.85rem; opacity: 0.5; margin-bottom: 12px; }
h2 { font-size: 1.8rem; font-weight: normal; margin-bottom: 40px; line-height: 1.4; }
.body { font-size: 1.1rem; line-height: 1.9; white-space: pre-wrap; }
footer { padding: 40px; border-top: 1px solid #333; text-align: center; font-size: 0.8rem; opacity: 0.4; }
</style>
</head>
<body>
<header>
  <h1><a href="/">Juraj Augustín Kurek</a></h1>
</header>
<main>
  <a class="back" href="/">← späť</a>
  <div class="date"><?= htmlspecialchars(date('j. n. Y', strtotime($article['created_at']))) ?></div>
  <h2><?= htmlspecialchars($article['title']) ?></h2>
  <div class="body"><?= htmlspecialchars($article['body']) ?></div>
</main>
<footer>jurajkurek.com</footer>
</body>
</html>
