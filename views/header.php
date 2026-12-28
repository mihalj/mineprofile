<?php /** @var string $title @var string $base */ ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'MineMC') ?></title>
<link rel="stylesheet" href="<?= e($base) ?>/assets/style.css">
</head>
<body>
<header class="nav">
  <div class="nav-inner">
    <a class="logo" href="<?= e($base) ?>/" >Mine<b>MC</b></a>
    <nav class="nav-links">
      <a href="<?= e($base) ?>/" >Home</a>
      <a href="<?= e($base) ?>/#create">Create account</a>
    </nav>
    <form class="nav-search" action="<?= e($base) ?>/search" method="get" role="search">
      <input type="search" name="q" placeholder="Search a player..." value="<?= e((string)($_GET['q'] ?? '')) ?>" maxlength="16" aria-label="Search a player">
      <button type="submit">Search</button>
    </form>
  </div>
</header>
