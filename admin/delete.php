<?php
require __DIR__ . '/../config.php';
session_start();
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    db()->prepare('DELETE FROM articles WHERE id = ?')->execute([$id]);
}
header('Location: index.php');
