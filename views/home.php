<?php /** @var array $all @var string $error */ ?>
<main class="page">
  <section class="hero">
    <h1>Minecraft names and skins</h1>
    <p>Search any Java player name. Skins come from Mojang. You can also drop your own skin PNG on a profile.</p>
    <form action="<?= e(u('search')) ?>" method="get" role="search">
      <input type="hidden" name="p" value="search">
      <input type="search" name="q" placeholder="Enter a player name..." maxlength="16" aria-label="Player name">
      <button type="submit">Search</button>
    </form>
  </section>

  <?php if ($error !== ''): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>

  <div class="grid2">
    <section class="panel">
      <div class="panel-head">Players</div>
      <?php if (!$all): ?>
        <div class="panel-body"><p class="hint">No players yet. Create the first account. You can also search any Mojang name.</p></div>
      <?php else: ?>
        <div class="table-scroll">
          <table class="table">
            <thead><tr><th>Name</th><th>Role</th><th>Country</th><th>Joined</th></tr></thead>
            <tbody>
            <?php foreach ($all as $a): ?>
              <tr>
                <td><span class="name-cell"><?= head_badge((string)$a['name'], (string)$a['name'], 24) ?><a href="<?= e(u('u', ['name' => (string)$a['name']])) ?>"><?= e((string)$a['name']) ?></a></span></td>
                <td><?= e((string)($a['role'] ?? 'PLAYER')) ?></td>
                <td><?= e((string)($a['country'] ?? '')) ?></td>
                <td><?= e(date('M j, Y', strtotime((string)($a['joined'] ?? 'now')) ?: time())) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>

    <section class="panel" id="create">
      <div class="panel-head">Create an account</div>
      <form class="form" method="post" action="<?= e(u('create')) ?>">
        <input type="hidden" name="p" value="create">
        <label>Player name
          <input name="name" required minlength="3" maxlength="16" pattern="[A-Za-z0-9_]{3,16}" placeholder="serpuline" autocomplete="off">
        </label>
        <label>Role
          <select name="role">
            <option value="PLAYER">PLAYER</option>
            <option value="PERFORMER">PERFORMER</option>
            <option value="BUILDER">BUILDER</option>
            <option value="CREATOR">CREATOR</option>
          </select>
        </label>
        <label>Country
          <input name="country" maxlength="60" placeholder="Seychelles">
        </label>
        <label>SoundCloud link
          <input name="soundcloud" type="url" placeholder="https://soundcloud.com/...">
        </label>
        <label>Instagram link
          <input name="instagram" type="url" placeholder="https://instagram.com/...">
        </label>
        <button class="btn" type="submit">Create account</button>
      </form>
    </section>
  </div>
</main>
