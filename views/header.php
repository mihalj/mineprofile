<?php /** @var string $title */ ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'MineMC') ?></title>
<link rel="stylesheet" href="assets/style.css">
<link rel="stylesheet" href="assets/heads.css">
</head>
<body>
<header class="nav">
  <div class="nav-inner">
    <a class="logo" href="<?= e(u()) ?>">Mine<b>MC</b></a>
    <nav class="nav-links">
      <a href="<?= e(u()) ?>">Home</a>
      <a href="<?= e(u('', ['x' => ''])) ?>#create" onclick="return true;">Create account</a>
    </nav>
    <form class="nav-search" action="<?= e(u('search')) ?>" method="get" role="search">
      <input type="hidden" name="p" value="search">
      <input type="search" name="q" placeholder="Search a player..." value="<?= e((string)($_GET['q'] ?? '')) ?>" maxlength="16" aria-label="Search a player">
      <button type="submit">Search</button>
    </form>
  </div>
</header>
