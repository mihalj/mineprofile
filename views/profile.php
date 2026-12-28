<?php /** @var array $acc @var string $name @var string $skin @var string $base */ ?>
<?php $friends = is_array($acc['friends'] ?? null) ? $acc['friends'] : []; ?>
<?php $saw = is_array($acc['saw'] ?? null) ? $acc['saw'] : []; ?>
<?php $performed = is_array($acc['performed'] ?? null) ? $acc['performed'] : []; ?>
<main class="wrap">
  <section class="card profile-head">
    <div class="skin-box">
      <canvas id="skin-front" class="skin-canvas" data-skin="<?= e($skin) ?>" width="128" height="256" aria-label="Skin of <?= e($acc['name']) ?>"></canvas>
      <button type="button" class="btn small" id="flip-btn">Flip back</button>
    </div>

    <div class="profile-info">
      <h1><?= e($acc['name']) ?></h1>
      <div class="chips">
        <span class="chip role"><?= e((string)($acc['role'] ?? 'PLAYER')) ?></span>
        <span class="chip">Joined <?= e(date('M j, Y', strtotime((string)($acc['joined'] ?? 'now')) ?: time())) ?></span>
        <?php if (!empty($acc['country'])): ?>
          <span class="chip"><?= e((string)$acc['country']) ?></span>
        <?php endif; ?>
      </div>
      <?php if (!empty($acc['socials']) && is_array($acc['socials'])): ?>
        <div class="socials">
          <?php foreach ($acc['socials'] as $label => $url): ?>
            <a class="social" href="<?= e((string)$url) ?>" target="_blank" rel="noopener noreferrer"><?= e((string)$label) ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="skin-drop" id="skin-drop" data-name="<?= e($name) ?>" data-base="<?= e($base) ?>" role="button" tabindex="0">
      <strong>Drag and drop a skin here</strong>
      <span>PNG file, 64x64 or 64x32, max 128 KB. Or click to pick a file.</span>
      <input type="file" id="skin-file" accept="image/png" hidden>
      <p class="drop-status" id="drop-status"></p>
    </div>
  </section>

  <div class="grid">
    <section class="card">
      <h2>Badges</h2>
      <?php if (empty($acc['badges'])): ?>
        <p class="muted"><?= e($acc['name']) ?> has no badges yet.</p>
      <?php else: ?>
        <div class="badges">
          <?php foreach ($acc['badges'] as $b): ?><span class="badge"><?= e((string)$b) ?></span><?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="card">
      <h2>Friends <?= count($friends) ?></h2>
      <?php if (!$friends): ?>
        <p class="muted">No friends yet.</p>
      <?php else: ?>
        <ul class="list">
          <?php foreach ($friends as $f): ?>
            <li><a href="<?= e($base) ?>/u/<?= e(rawurlencode((string)$f)) ?>"><?= e((string)$f) ?></a></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  </div>

  <div class="grid">
    <section class="card">
      <h2>Recently saw</h2>
      <?php if (!$saw): ?>
        <p class="muted">Nothing yet.</p>
      <?php else: ?>
        <ul class="rows"><?php foreach ($saw as $line): ?><li><?= e((string)$line) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>
    </section>

    <section class="card">
      <h2>Performed</h2>
      <?php if (!$performed): ?>
        <p class="muted">Nothing yet.</p>
      <?php else: ?>
        <ul class="rows"><?php foreach ($performed as $line): ?><li><?= e((string)$line) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>
    </section>
  </div>
</main>
