// ============================================================
// graficas.js — Dibuja las gráficas con Chart.js.
//
// Es la única parte del sitio que usa JavaScript. Busca los
// <canvas data-grafica='...'>, interpreta su JSON y lo renderiza con la paleta
// del proyecto y formato de números es-MX. Agregar una gráfica nueva no requiere
// tocar este archivo: basta con generar otro <canvas data-grafica>.
// ============================================================
(function () {
  'use strict';

  var PALETA = ['#1E6BB8', '#00B4D8', '#0B2D5B', '#51606e']; // secundario, acento, primario, gris
  var fmt = new Intl.NumberFormat('es-MX'); // separador de miles mexicano

  function construir(canvas) {
    var datos;
    try { datos = JSON.parse(canvas.getAttribute('data-grafica')); }
    catch (e) { return; } // si el JSON está mal, no rompe la página

    var esLinea     = (datos.tipo === 'linea');
    var horizontal  = (datos.tipo === 'barras_horizontales');
    var apiladas    = (datos.tipo === 'apiladas_100');
    var tipoChart   = esLinea ? 'line' : 'bar';

    var datasets = datos.series.map(function (s, i) {
      var color = PALETA[i % PALETA.length];
      return {
        label: s.nombre,
        data: s.valores,
        borderColor: color,
        backgroundColor: esLinea ? 'transparent' : color,
        spanGaps: false,   // deja huecos donde el valor es null
        tension: 0.2,
        borderWidth: 2,
        pointRadius: esLinea ? 2 : 0
      };
    });

    // Eje de valores (numérico) frente al eje de categorías (etiquetas de texto).
    var ejeValor = horizontal ? 'x' : 'y';
    var ejeCat   = horizontal ? 'y' : 'x';
    var scales = {};
    scales[ejeValor] = {
      beginAtZero: true,
      stacked: apiladas,
      ticks: { callback: function (v) { return fmt.format(v); } }
    };
    scales[ejeCat] = { stacked: apiladas };

    new Chart(canvas.getContext('2d'), {
      type: tipoChart,
      data: { labels: datos.etiquetas, datasets: datasets },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: horizontal ? 'y' : 'x',
        plugins: {
          legend: { display: datos.series.length > 1 },
          tooltip: { callbacks: { label: function (c) {
            var v = horizontal ? c.parsed.x : c.parsed.y;
            var suf = (datos.unidad === '%') ? ' %' : '';
            return c.dataset.label + ': ' + (v == null ? 's/d' : fmt.format(v) + suf);
          } } }
        },
        scales: scales
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    var lienzos = document.querySelectorAll('[data-grafica]');
    for (var i = 0; i < lienzos.length; i++) { construir(lienzos[i]); }
  });
})();
