(function () {
  'use strict';

  // ---- 3D skin viewer: slow spin, drag to turn ----
  var viewer = document.getElementById('viewer');
  var model = document.getElementById('model');

  if (viewer && model) {
    var angle = -25;
    var auto = true;
    var paused = false;
    var dragging = false;
    var startX = 0;
    var startAngle = 0;
    var last = 0;

    function apply() {
      model.style.transform = 'rotateY(' + angle + 'deg)';
    }
    apply();

    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reduce) {
      window.requestAnimationFrame(function step(t) {
        if (!last) last = t;
        var dt = Math.min(64, t - last) / 1000;
        last = t;
        if (auto && !dragging && !paused) {
          angle += dt * 16;
          apply();
        }
        window.requestAnimationFrame(step);
      });
    }

    viewer.addEventListener('pointerdown', function (e) {
      dragging = true;
      auto = false;
      startX = e.clientX;
      startAngle = angle;
      if (viewer.setPointerCapture) {
        try { viewer.setPointerCapture(e.pointerId); } catch (err) {}
      }
    });
    viewer.addEventListener('pointermove', function (e) {
      if (!dragging) return;
      angle = startAngle + (e.clientX - startX) * 0.7;
      apply();
    });
    ['pointerup', 'pointercancel'].forEach(function (name) {
      viewer.addEventListener(name, function () { dragging = false; });
    });
    viewer.addEventListener('mouseenter', function () { paused = true; });
    viewer.addEventListener('mouseleave', function () { paused = false; });
  }

  // ---- Copy buttons ----
  function copyText(text, done) {
    function fallback() {
      var area = document.createElement('textarea');
      area.value = text;
      area.style.position = 'fixed';
      area.style.opacity = '0';
      document.body.appendChild(area);
      area.select();
      try { document.execCommand('copy'); done(); } catch (err) {}
      document.body.removeChild(area);
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(done, fallback);
    } else {
      fallback();
    }
  }

  var copyButtons = document.querySelectorAll('.copy');
  Array.prototype.forEach.call(copyButtons, function (btn) {
    btn.addEventListener('click', function () {
      var text = btn.getAttribute('data-copy') || '';
      var old = btn.textContent;
      copyText(text, function () {
        btn.textContent = 'Copied';
        window.setTimeout(function () { btn.textContent = old; }, 1200);
      });
    });
  });

  // ---- Drag and drop skin upload ----
  var drop = document.getElementById('skin-drop');
  if (!drop) return;
  var fileInput = document.getElementById('skin-file');
  var statusEl = document.getElementById('drop-status');
  var playerName = drop.getAttribute('data-name') || '';
  var endpoint = drop.getAttribute('data-endpoint') || 'index.php?p=api-skin';

  function say(text, kind) {
    statusEl.textContent = text;
    statusEl.className = 'drop-status ' + (kind || '');
  }

  function showSkin(url) {
    var faces = document.querySelectorAll('#model .face');
    Array.prototype.forEach.call(faces, function (face) {
      face.style.backgroundImage = 'url("' + url + '")';
    });
    if (model) model.classList.remove('no-skin');
    var actions = document.getElementById('viewer-actions');
    if (actions) {
      actions.innerHTML = '';
      var link = document.createElement('a');
      link.className = 'btn';
      link.href = url;
      link.setAttribute('download', playerName + '.png');
      link.textContent = 'Download Skin';
      actions.appendChild(link);
    }
  }

  function upload(file) {
    if (!file) return;
    if (file.type !== 'image/png') {
      say('That is not a PNG file.', 'err');
      return;
    }
    if (file.size > 128 * 1024) {
      say('File is too big. Max 128 KB.', 'err');
      return;
    }

    say('Checking the skin...');
    var test = new Image();
    var objectUrl = URL.createObjectURL(file);
    test.onload = function () {
      URL.revokeObjectURL(objectUrl);
      if (test.naturalWidth !== 64 || (test.naturalHeight !== 64 && test.naturalHeight !== 32)) {
        say('Skin must be 64x64 or 64x32 pixels.', 'err');
        return;
      }
      var data = new FormData();
      data.append('name', playerName);
      data.append('skin', file);
      say('Uploading...');
      fetch(endpoint, { method: 'POST', body: data })
        .then(function (res) {
          return res.text().then(function (text) {
            var body = null;
            try { body = JSON.parse(text); } catch (err) {}
            return { ok: res.ok, body: body };
          });
        })
        .then(function (result) {
          if (!result.body) {
            say('Upload failed. The server did not send JSON. Check folder permissions.', 'err');
            return;
          }
          if (!result.ok || !result.body.ok) {
            say(result.body.error || 'Upload failed.', 'err');
            return;
          }
          showSkin(result.body.url);
          say('Skin saved (' + result.body.size + ').', 'ok');
        })
        .catch(function () {
          say('Upload failed. Check the connection.', 'err');
        });
    };
    test.onerror = function () {
      URL.revokeObjectURL(objectUrl);
      say('That file is not a valid image.', 'err');
    };
    test.src = objectUrl;
  }

  ['dragenter', 'dragover'].forEach(function (name) {
    drop.addEventListener(name, function (event) {
      event.preventDefault();
      drop.classList.add('over');
    });
  });
  ['dragleave', 'dragend', 'drop'].forEach(function (name) {
    drop.addEventListener(name, function (event) {
      event.preventDefault();
      drop.classList.remove('over');
    });
  });
  drop.addEventListener('drop', function (event) {
    var files = event.dataTransfer && event.dataTransfer.files;
    if (files && files.length) upload(files[0]);
  });
  drop.addEventListener('click', function () {
    fileInput.click();
  });
  drop.addEventListener('keydown', function (event) {
    if (event.key === 'Enter' || event.key === ' ') {
      event.preventDefault();
      fileInput.click();
    }
  });
  fileInput.addEventListener('click', function (event) {
    event.stopPropagation();
  });
  fileInput.addEventListener('change', function () {
    if (fileInput.files && fileInput.files[0]) upload(fileInput.files[0]);
    fileInput.value = '';
  });
})();
