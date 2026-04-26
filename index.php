<?php
require __DIR__ . '/config.php';
$articles = db()->query('SELECT id, title, created_at FROM articles ORDER BY created_at DESC')->fetchAll();
?><!DOCTYPE html>
<html lang="sk">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Juraj Augustín Kurek</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { background: #000; color: #fff; font-family: 'Times New Roman', Times, serif; }
a { color: #fff; text-decoration: none; }
a:hover { text-decoration: underline; }
header { padding: 60px 40px 40px; border-bottom: 1px solid #fff; }
header h1 { font-size: 2.2rem; font-weight: normal; letter-spacing: 0.05em; }
header p { margin-top: 8px; font-size: 1rem; font-style: italic; opacity: 0.7; }
main { max-width: 720px; margin: 0 auto; padding: 60px 40px; }
.article-list { list-style: none; }
.article-list li { margin-bottom: 40px; }
.article-list .date { font-size: 0.85rem; opacity: 0.5; margin-bottom: 6px; }
.article-list h2 { font-size: 1.4rem; font-weight: normal; }
.article-list h2 a:hover { text-decoration: underline; }
.empty { font-style: italic; opacity: 0.5; }
footer { padding: 40px; border-top: 1px solid #333; text-align: center; font-size: 0.8rem; opacity: 0.4; }
</style>
</head>
<body>
<header>
  <h1><a href="/">Juraj Augustín Kurek</a></h1>
  <p>jurajkurek.com</p>
</header>
<main>
<?php if (empty($articles)): ?>
  <p class="empty">Zatiaľ žiadne články.</p>
<?php else: ?>
  <ul class="article-list">
  <?php foreach ($articles as $a): ?>
    <li>
      <div class="date"><?= htmlspecialchars(date('j. n. Y', strtotime($a['created_at']))) ?></div>
      <h2><a href="article.php?id=<?= (int)$a['id'] ?>"><?= htmlspecialchars($a['title']) ?></a></h2>
    </li>
  <?php endforeach; ?>
  </ul>
<?php endif; ?>
</main>
<footer>jurajkurek.com</footer>
</body>
</html>
