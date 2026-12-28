<?php /** @var string $title @var string $base */ ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'MineProfile') ?></title>
<link rel="stylesheet" href="<?= e($base) ?>/assets/style.css">
</head>
<body>
<header class="topbar">
  <div class="wrap bar">
    <a class="brand" href="<?= e($base) ?>/u/../">Mine<span>Profile</span></a>
    <form class="search" action="<?= e($base) ?>/?" method="get" role="search">
      <input type="search" name="q" placeholder="Find a player..." value="<?= e((string)($_GET['q'] ?? '')) ?>" maxlength="16" aria-label="Find a player">
      <button type="submit">Search</button>
    </form>
  </div>
</header>
