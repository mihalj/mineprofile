<?php /** @var string $base @var string $missing */ ?>
<main class="page">
  <div class="panel">
    <div class="panel-head">Player not found</div>
    <div class="panel-body">
      <p><?= $missing !== '' ? 'There is no account called "' . e($missing) . '" yet.' : 'This page does not exist.' ?></p>
      <p><a class="btn" href="<?= e($base) ?>/">Back to home</a></p>
    </div>
  </div>
</main>
