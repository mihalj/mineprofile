<?php /** @var string $base @var string $missing */ ?>
<main class="wrap">
  <section class="card">
    <h2>404</h2>
    <h1>Player not found</h1>
    <p class="muted"><?= $missing !== '' ? 'There is no account called "' . e($missing) . '" yet.' : 'This page does not exist.' ?></p>
    <p><a class="btn" href="<?= e($base) ?>/u/../">Back to home</a></p>
  </section>
</main>
