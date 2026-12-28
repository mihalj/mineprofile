<?php /** @var array $all @var string $q @var string $error @var string $base */ ?>
<main class="wrap">
  <section class="hero">
    <h1>Look up any Minecraft player</h1>
    <p>Search a name to see the skin, badges, friends and recent activity.</p>
  </section>

  <?php if ($error !== ''): ?><p class="alert err"><?= e($error) ?></p><?php endif; ?>

  <section class="card">
    <h2><?= $q !== '' ? 'Results for "' . e($q) . '"' : 'Players' ?></h2>
    <?php if (!$all): ?>
      <p class="muted">No player found. Try another name, or create the account below.</p>
    <?php else: ?>
      <div class="player-list">
        <?php foreach ($all as $key => $a): ?>
          <a class="player-row" href="<?= e($base) ?>/u/<?= e(rawurlencode((string)$a['name'])) ?>">
            <span class="avatar"><?= e(strtoupper(substr((string)$a['name'], 0, 1))) ?></span>
            <span>
              <?= e((string)$a['name']) ?>
              <small><?= e((string)($a['role'] ?? 'PLAYER')) ?><?= !empty($a['country']) ? ' - ' . e((string)$a['country']) : '' ?></small>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <section class="card" id="create">
    <h2>Create an account</h2>
    <form class="form" method="post" action="<?= e($base) ?>/create">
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
</main>
