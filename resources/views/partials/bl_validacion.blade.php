<script>
(function () {
    var form = document.querySelector('form[action*="logistica/bl"]');
    if (!form) return;
    var obligatorios = [
        ['numero', 'número de B/L'],
        ['cliente_nombre', 'cliente'],
        ['proveedor_nombre', 'proveedor'],
        ['pais_origen', 'país de origen'],
        ['producto', 'producto']
    ];
    form.addEventListener('submit', function (e) {
        var faltan = [];
        var primero = null;
        obligatorios.forEach(function (par) {
            var el = form.querySelector('[name="' + par[0] + '"]');
            if (!el || !String(el.value || '').trim()) {
                faltan.push(par[1]);
                if (!primero) primero = el;
            }
        });
        var embarque = form.querySelector('[name="fecha_embarque"]');
        var descarga = form.querySelector('[name="fecha_descarga"]');
        if (embarque && descarga && embarque.value && descarga.value && descarga.value < embarque.value) {
            faltan.push('la fecha de descarga no puede ser anterior al embarque');
            if (!primero) primero = descarga;
        }
        if (faltan.length) {
            e.preventDefault();
            alert('Faltan parámetros obligatorios en el B/L:\n\n• ' + faltan.join('\n• ') + '\n\nCompleta estos datos antes de guardar.');
            if (primero) primero.focus();
        }
    });
})();
</script>
