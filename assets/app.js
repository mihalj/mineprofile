(function () {
  'use strict';

  // Each part: source rect in the skin PNG, then where it goes on the preview.
  var FRONT_SRC = {
    armR: [44, 20, 4, 12], armL: [36, 52, 4, 12],
    legR: [4, 20, 4, 12], legL: [20, 52, 4, 12],
    body: [20, 20, 8, 12], head: [8, 8, 8, 8]
  };
  var BACK_SRC = {
    armL: [44, 52, 4, 12], armR: [52, 20, 4, 12],
    legL: [28, 52, 4, 12], legR: [12, 20, 4, 12],
    body: [32, 20, 8, 12], head: [24, 8, 8, 8]
  };
  var FRONT_DST = {
    armR: [0, 8, 4, 12], armL: [12, 8, 4, 12],
    legR: [4, 20, 4, 12], legL: [8, 20, 4, 12],
    body: [4, 8, 8, 12], head: [4, 0, 8, 8]
  };
  var BACK_DST = {
    armL: [0, 8, 4, 12], armR: [12, 8, 4, 12],
    legL: [4, 20, 4, 12], legR: [8, 20, 4, 12],
    body: [4, 8, 8, 12], head: [4, 0, 8, 8]
  };
  var DEFAULT_COLORS = {
    head: '#c99a6b', body: '#00a8a8',
    armR: '#c99a6b', armL: '#c99a6b',
    legR: '#3b3b8c', legL: '#3b3b8c'
  };
  var ORDER = ['armR', 'armL', 'legR', 'legL', 'body', 'head'];
  var UNIT = 8;

  var canvas = document.getElementById('skin-front');
  var side = 'front';
  var skin = null;

  function draw() {
    if (!canvas) return;
    var ctx = canvas.getContext('2d');
    ctx.imageSmoothingEnabled = false;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    var src = side === 'back' ? BACK_SRC : FRONT_SRC;
    var dst = side === 'back' ? BACK_DST : FRONT_DST;

    ORDER.forEach(function (key) {
      var s = src[key];
      var d = dst[key];
      if (skin) {
        ctx.drawImage(skin, s[0], s[1], s[2], s[3], d[0] * UNIT, d[1] * UNIT, d[2] * UNIT, d[3] * UNIT);
      } else {
        ctx.fillStyle = DEFAULT_COLORS[key];
        ctx.fillRect(d[0] * UNIT, d[1] * UNIT, d[2] * UNIT, d[3] * UNIT);
      }
    });

    // Hat layer of 64x64 skins, drawn over the head.
    if (skin && skin.naturalHeight === 64) {
      var hx = side === 'back' ? 56 : 40;
      ctx.drawImage(skin, hx, 8, 8, 8, 4 * UNIT, 0, 8 * UNIT, 8 * UNIT);
    }
  }

  function loadSkin() {
    if (!canvas) return;
    var url = canvas.getAttribute('data-skin') || '';
    if (!url) {
      skin = null;
      draw();
      return;
    }
    var im = new Image();
    im.onload = function () { skin = im; draw(); };
    im.onerror = function () { skin = null; draw(); };
    im.src = url;
  }

  if (canvas) {
    canvas.width = 16 * UNIT;
    canvas.height = 32 * UNIT;
    loadSkin();

    var flip = document.getElementById('flip-btn');
    if (flip) {
      flip.addEventListener('click', function () {
        side = side === 'front' ? 'back' : 'front';
        flip.textContent = side === 'front' ? 'Flip back' : 'Flip front';
        draw();
      });
    }
  }

  // ---- Drag and drop skin upload ----
  var drop = document.getElementById('skin-drop');
  if (!drop) return;
  var fileInput = document.getElementById('skin-file');
  var statusEl = document.getElementById('drop-status');
  var playerName = drop.getAttribute('data-name') || '';
  var base = drop.getAttribute('data-base') || '';

  function say(text, kind) {
    statusEl.textContent = text;
    statusEl.className = 'drop-status ' + (kind || '');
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
      fetch(base + '/api/skin', { method: 'POST', body: data })
        .then(function (res) {
          return res.json().then(function (body) { return { ok: res.ok, body: body }; });
        })
        .then(function (result) {
          if (!result.ok || !result.body.ok) {
            say(result.body.error || 'Upload failed.', 'err');
            return;
          }
          if (canvas) {
            canvas.setAttribute('data-skin', result.body.url);
            loadSkin();
          }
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
