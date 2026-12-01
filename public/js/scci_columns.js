(function () {
  var tabla = document.querySelector('.scci-content table');
  if (!tabla) return;
  var ruta = location.pathname;
  var ths = Array.from(tabla.querySelectorAll('thead th'));
  var seleccionadas = [];

  function aplicar() {
    if (!seleccionadas.length) return;
    ths.forEach(function (th, idx) {
      var mostrar = seleccionadas.indexOf(idx) !== -1;
      th.style.display = mostrar ? '' : 'none';
      Array.from(tabla.querySelectorAll('tbody tr')).forEach(function (tr) {
        var td = tr.children[idx];
        if (td) td.style.display = mostrar ? '' : 'none';
      });
    });
  }

  fetch('/ui/columnas?ruta=' + encodeURIComponent(ruta))
    .then(function (r) { return r.json(); })
    .then(function (j) { seleccionadas = j.columnas || []; aplicar(); })
    .catch(function () {});

  var btn = document.getElementById('scciColumnasBtn');
  if (!btn) return;
  btn.addEventListener('click', function () {
    var box = document.getElementById('scciColumnasOpciones');
    if (!box) return;
    if (!box.dataset.ready) {
      ths.forEach(function (th, idx) {
        var label = document.createElement('label');
        label.className = 'form-check small';
        var input = document.createElement('input');
        input.type = 'checkbox';
        input.className = 'form-check-input';
        input.value = idx;
        input.checked = !seleccionadas.length || seleccionadas.indexOf(idx) !== -1;
        label.appendChild(input);
        label.appendChild(document.createTextNode(' ' + (th.textContent.trim() || ('Columna ' + (idx + 1)))));
        box.appendChild(label);
      });
      box.dataset.ready = '1';
    }
  });

  var guardar = document.getElementById('scciColumnasGuardar');
  if (guardar) guardar.addEventListener('click', function () {
    var ids = Array.from(document.querySelectorAll('#scciColumnasOpciones input:checked')).map(function (i) { return parseInt(i.value, 10); });
    var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    fetch('/ui/columnas', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
      body: JSON.stringify({ ruta: ruta, columnas: ids })
    }).then(function () { seleccionadas = ids; aplicar(); location.reload(); });
  });
})();
