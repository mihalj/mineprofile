<?php /** @var string $q @var array $results @var string $base */ ?>
<main class="page">
  <h1 class="title">Search: <?= e($q) ?></h1>
  <div class="panel">
    <div class="panel-head">Results</div>
    <?php if ($q === ''): ?>
      <div class="panel-body"><p class="hint">Type a player name in the search bar.</p></div>
    <?php elseif (!$results): ?>
      <div class="panel-body">
        <p>No player called "<?= e($q) ?>" was found. The name is free.</p>
        <p><a class="btn" href="<?= e($base) ?>/#create">Create this account</a></p>
      </div>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>Name</th><th>Role</th><th>Country</th></tr></thead>
        <tbody>
        <?php foreach ($results as $a): ?>
          <tr>
            <td><a href="<?= e($base) ?>/u/<?= e(rawurlencode((string)$a['name'])) ?>"><?= e((string)$a['name']) ?></a></td>
            <td><?= e((string)($a['role'] ?? 'PLAYER')) ?></td>
            <td><?= e((string)($a['country'] ?? '')) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</main>
