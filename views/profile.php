<?php /** @var array $acc @var string $name @var string $skin @var string $skinSource @var string $uuid */ ?>
<?php
$friends = is_array($acc['friends'] ?? null) ? $acc['friends'] : [];
$saw = is_array($acc['saw'] ?? null) ? $acc['saw'] : [];
$performed = is_array($acc['performed'] ?? null) ? $acc['performed'] : [];
$badges = is_array($acc['badges'] ?? null) ? $acc['badges'] : [];
$socials = is_array($acc['socials'] ?? null) ? $acc['socials'] : [];
$names = (!empty($acc['names']) && is_array($acc['names'])) ? $acc['names'] : [['name' => $acc['name'], 'at' => ($acc['joined'] ?? '')]];
$joined = ($acc['joined'] ?? '') !== '' ? date('M j, Y', strtotime((string)$acc['joined']) ?: time()) : '';
$display = (string)$acc['name'];
$downloadHref = $skinSource === 'mojang' ? 'https://mc-heads.net/download/' . rawurlencode($display) : $skin;
?>
<main class="page">
  <div class="profile-head">
    <div>
      <h1><?= e($display) ?></h1>
      <div class="sub">
        <span class="tag"><?= e((string)($acc['role'] ?? 'PLAYER')) ?></span>
        <?php if (!empty($acc['country'])): ?><span><?= e((string)$acc['country']) ?></span><?php endif; ?>
        <?php if ($joined !== ''): ?><span>Joined <?= e($joined) ?></span><?php endif; ?>
        <?php if ($skinSource === 'mojang'): ?><span>Skin from Mojang</span><?php endif; ?>
      </div>
    </div>
    <a class="btn btn-ghost" href="<?= e(u()) ?>">Search another name</a>
  </div>

  <div class="cols">
    <aside class="col-left">
      <div class="viewer" id="viewer" title="Drag to turn the skin">
        <div class="scene">
          <div class="model<?= $skin === '' ? ' no-skin' : '' ?>" id="model">
            <?= render_skin_model($skin) ?>
          </div>
        </div>
      </div>
      <div class="viewer-actions" id="viewer-actions">
        <?php if ($skin !== ''): ?>
          <a class="btn" id="download-skin" href="<?= e($downloadHref) ?>" download="<?= e($name) ?>.png" target="_blank" rel="noopener">Download Skin</a>
        <?php else: ?>
          <span class="hint" id="no-skin-note">No skin found. Default skin shown.</span>
        <?php endif; ?>
      </div>
      <div class="drop" id="skin-drop" data-name="<?= e($name) ?>" data-endpoint="<?= e(u('api-skin')) ?>" role="button" tabindex="0">
        <strong>Drag and drop a skin</strong>
        <span>PNG 64×64 or 64×32, max 128 KB. Click to pick a file.</span>
        <input type="file" id="skin-file" accept="image/png" hidden>
        <p class="drop-status" id="drop-status"></p>
      </div>
    </aside>

    <section class="col-right">
      <div class="panel">
        <div class="panel-head">Profile</div>
        <div class="panel-body">
          <div class="kv"><span class="k">UUID</span> <code><?= e($uuid) ?></code> <button type="button" class="copy" data-copy="<?= e($uuid) ?>">Copy</button></div>
          <div class="kv"><span class="k">Views</span> <?= (int)($acc['views'] ?? 0) ?> / month</div>
          <?php if ($joined !== ''): ?>
            <div class="kv"><span class="k">Joined</span> <?= e($joined) ?></div>
          <?php endif; ?>
          <?php if (!empty($acc['country'])): ?>
            <div class="kv"><span class="k">Country</span> <?= e((string)$acc['country']) ?></div>
          <?php endif; ?>
          <div class="kv"><span class="k">Skin</span>
            <?php if ($skinSource === 'uploaded'): ?>Uploaded on this site
            <?php elseif ($skinSource === 'mojang'): ?>From Mojang
            <?php else: ?>Default skin (no Mojang skin found)<?php endif; ?>
          </div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-head">Player Head</div>
        <div class="head-row">
          <?= head_badge($display, $display, 128) ?>
          <img class="head-body" src="<?= e(mc_body_url($display, 160)) ?>" alt="" loading="lazy" onerror="this.style.display='none'">
          <div class="head-actions">
            <button type="button" class="copy" data-copy="<?= e(mc_avatar_url($display, 128)) ?>">Copy head image URL</button>
            <button type="button" class="copy" data-copy="<?= e(mc_body_url($display, 512)) ?>">Copy body image URL</button>
            <a class="btn btn-ghost" href="https://mc-heads.net/player/<?= e(rawurlencode($display)) ?>" target="_blank" rel="noopener noreferrer">Open on mc-heads.net</a>
          </div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-head">Name History</div>
        <div class="table-scroll">
          <table class="table">
            <thead><tr><th>#</th><th>Name</th><th>Changed at</th><th></th></tr></thead>
            <tbody>
            <?php $i = count($names); foreach ($names as $n): ?>
              <tr>
                <td><?= $i-- ?></td>
                <td><span class="name-cell"><?= head_badge((string)$n['name'], (string)$n['name'], 24) ?><a href="<?= e(u('u', ['name' => (string)$n['name']])) ?>"><?= e((string)$n['name']) ?></a></span></td>
                <td><?= e((string)($n['at'] ?? '')) ?></td>
                <td><button type="button" class="copy" data-copy="<?= e((string)$n['name']) ?>">Copy</button></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <?php if ($socials): ?>
        <div class="panel">
          <div class="panel-head">Information</div>
          <div class="panel-body">
            <div class="links">
              <?php foreach ($socials as $label => $url): ?>
                <a href="<?= e((string)$url) ?>" target="_blank" rel="noopener noreferrer"><?= e((string)$label) ?></a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <div class="panel">
        <div class="panel-head">Friends (<?= count($friends) ?>)</div>
        <?php if (!$friends): ?>
          <div class="panel-body"><p class="hint">No friends yet.</p></div>
        <?php else: ?>
          <div class="chips">
            <?php foreach ($friends as $f): ?>
              <a href="<?= e(u('u', ['name' => (string)$f])) ?>"><?= head_badge((string)$f, (string)$f, 24) ?><span><?= e((string)$f) ?></span></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="panel">
        <div class="panel-head">Badges</div>
        <?php if (!$badges): ?>
          <div class="panel-body"><p class="hint"><?= e($display) ?> has no badges yet.</p></div>
        <?php else: ?>
          <div class="chips">
            <?php foreach ($badges as $b): ?><span><?= e((string)$b) ?></span><?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="panel">
        <div class="panel-head">Recently saw</div>
        <?php if (!$saw): ?>
          <div class="panel-body"><p class="hint">Nothing yet.</p></div>
        <?php else: ?>
          <div class="table-scroll">
            <table class="table"><tbody><?php foreach ($saw as $line): ?><tr><td><?= e((string)$line) ?></td></tr><?php endforeach; ?></tbody></table>
          </div>
        <?php endif; ?>
      </div>

      <div class="panel">
        <div class="panel-head">Performed</div>
        <?php if (!$performed): ?>
          <div class="panel-body"><p class="hint">Nothing yet.</p></div>
        <?php else: ?>
          <div class="table-scroll">
            <table class="table"><tbody><?php foreach ($performed as $line): ?><tr><td><?= e((string)$line) ?></td></tr><?php endforeach; ?></tbody></table>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </div>
</main>
