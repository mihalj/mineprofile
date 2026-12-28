<?php /** @var string $q @var array $results */ ?>
<main class="page">
  <h1 class="title">Search: <?= e($q) ?></h1>
  <div class="panel">
    <div class="panel-head">Results</div>
    <?php if ($q === ''): ?>
      <div class="panel-body"><p class="hint">Type a player name in the search bar.</p></div>
    <?php elseif (!$results): ?>
      <div class="panel-body">
        <p>No player called "<?= e($q) ?>" was found on this site or on Mojang. The name looks free.</p>
        <p><a class="btn" href="<?= e(u()) ?>#create">Create this account</a></p>
      </div>
    <?php else: ?>
      <div class="table-scroll">
        <table class="table">
          <thead><tr><th>Name</th><th>Role</th><th>Country</th></tr></thead>
          <tbody>
          <?php foreach ($results as $a): ?>
            <tr>
              <td><span class="name-cell"><?= head_badge((string)$a['name'], (string)$a['name'], 24) ?><a href="<?= e(u('u', ['name' => (string)$a['name']])) ?>"><?= e((string)$a['name']) ?></a></span></td>
              <td><?= e((string)($a['role'] ?? 'PLAYER')) ?></td>
              <td><?= e((string)($a['country'] ?? '')) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</main>
