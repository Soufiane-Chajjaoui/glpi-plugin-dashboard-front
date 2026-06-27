<div class='row sai-target-chart-row'>
  <div class='col-md-5'>
    <div class='sai-card h-100'>
      <h5 class='mb-4'>&Eacute;volution du sentiment <span id='saiTrendPeriod'>(30 jours)</span></h5>
      <div id='trendChart' class='ct-chart' style='height:180px;'></div>
      <div style='display:flex;gap:18px;margin-top:6px;font-size:0.75rem;color:#64748b;'>
        <span><span class='sai-dot' style='background:#3b82f6;width:10px;height:10px;display:inline-block;border-radius:50%;margin-right:4px;'></span> Sentiment (NLP)</span>
        <span><span class='sai-dot' style='background:#f97316;width:10px;height:10px;display:inline-block;border-radius:50%;margin-right:4px;'></span> Enqu&ecirc;te</span>
      </div>
    </div>
  </div>
  <div class='col-md-3'>
    <div class='sai-card h-100'>
      <h5 class='mb-4'>R&eacute;partition des sentiments</h5>
      <div class='sai-donut-wrap'>
        <div class='sai-donut' id='saiDonut' style='--s1:0;--s2:0;--s3:0;'></div>
        <div class='sai-donut-legend' id='saiDonutLegend'>
          <div><span class='sai-dot sai-dot-lime'></span><span>Satisfait</span><strong>0% (0)</strong></div>
          <div><span class='sai-dot sai-dot-gray'></span><span>Neutre</span><strong>0% (0)</strong></div>
          <div><span class='sai-dot sai-dot-orange'></span><span>Insatisfait</span><strong>0% (0)</strong></div>
        </div>
      </div>
    </div>
  </div>
  <div class='col-md-4'>
    <div class='sai-card h-100'>
      <h5 class='mb-4'>Niveaux de Risque</h5>
      <div id='riskChart' class='ct-chart' style='height:180px;'></div>
    </div>
  </div>
</div>

<script>
function saiLoadCharts(qs) {
  var days = saiGetval('saiFilterDays') || 30;
  saiQ('#saiTrendPeriod').textContent = '(' + days + ' jours)';

  // Donut + Risk (from dashboard/overview)
  saiFetch('dashboard/overview?' + qs).then(function(ov) {
    if (!ov || !ov.success) return;
    var d = ov.data;

    var sent = d.sentiment_distribution || {};
    var pos = sent.positive || 0, neu = sent.neutral || 0, neg = sent.negative || 0;
    var tot = pos + neu + neg || 1;
    var p1 = Math.round(pos / tot * 100);
    var p2 = Math.round(neu / tot * 100);
    var p3 = 100 - p1 - p2;
    saiQ('#saiDonut').style.setProperty('--s1', p1);
    saiQ('#saiDonut').style.setProperty('--s2', p2);
    saiQ('#saiDonut').style.setProperty('--s3', p3);
    saiQ('#saiDonutLegend').innerHTML =
      '<div><span class="sai-dot sai-dot-lime"></span><span>Satisfait</span><strong>' + p1 + '% (' + pos + ')</strong></div>' +
      '<div><span class="sai-dot sai-dot-gray"></span><span>Neutre</span><strong>' + p2 + '% (' + neu + ')</strong></div>' +
      '<div><span class="sai-dot sai-dot-orange"></span><span>Insatisfait</span><strong>' + p3 + '% (' + neg + ')</strong></div>';

    var risks = d.risk_levels || {};
    var rLabels = ['Critique', '&Eacute;lev&eacute;', 'Moyen', 'Faible'];
    var rVals = [risks.critical||0, risks.high||0, risks.moderate||0, risks.low||0];
    try {
      if (saiRiskChart) saiRiskChart.detach();
      if (typeof Chartist !== 'undefined') {
        saiRiskChart = new Chartist.Bar('#riskChart', { labels: rLabels, series: rVals }, {
          distributeSeries: true, axisY: { onlyInteger: true, offset: 20 },
          chartPadding: { top: 8, right: 8, bottom: 12, left: 8 }
        }).on('draw', function(data) {
          if (data.type === 'bar') {
            var lbl = rLabels[data.index];
            if (lbl === 'Critique') data.element.addClass('risk-critique');
            else if (lbl.indexOf('lev') !== -1) data.element.addClass('risk-eleve');
            else if (lbl === 'Moyen') data.element.addClass('risk-moyen');
            else if (lbl === 'Faible') data.element.addClass('risk-faible');
          }
        });
      }
    } catch(e) { console.warn('Risk chart error:', e); }
  }).catch(function() { console.warn('Charts: overview unavailable'); });

  // Daily trend
  saiFetch('satisfaction/daily?' + qs).then(function(data) {
    if (!data || !data.length) throw new Error('No data');
    var labels = [], sentiment = [], satisfaction = [];
    data.slice().reverse().forEach(function(d) {
      labels.push((d.day || '').substring(5));
      sentiment.push(d.avg_note_sentiment != null ? parseFloat(d.avg_note_sentiment.toFixed(2)) : null);
      satisfaction.push(d.avg_satisfaction != null ? parseFloat(d.avg_satisfaction.toFixed(2)) : null);
    });
    try {
      if (saiTrendChart) saiTrendChart.detach();
      if (typeof Chartist !== 'undefined') {
        saiTrendChart = new Chartist.Line('#trendChart', { labels: labels, series: [sentiment, satisfaction] }, {
          fullWidth: true, showArea: true, showPoint: labels.length <= 31,
          lineSmooth: true, low: 1, high: 5,
          axisY: { onlyInteger: false, labelInterpolationFnc: function(v) { return v.toFixed(1); } },
          chartPadding: { top: 8, right: 36, bottom: 12, left: 8 }
        });
        saiTrendChart.on('draw', function(d) {
          if (d.type === 'line' && d.seriesIndex === 1) d.element.remove();
          if (d.type === 'area' && d.seriesIndex === 1) d.element.remove();
          if (d.type === 'point' && d.seriesIndex === 0) d.element.remove();
          if (d.type === 'point' && d.seriesIndex === 1) d.element.addClass('sai-trend-sat-point');
        });
      }
    } catch(e) { console.warn('Trend chart error:', e); }
  }).catch(function() {
    if (saiTrendChart) saiTrendChart.detach();
    if (typeof Chartist !== 'undefined') {
      saiTrendChart = new Chartist.Line('#trendChart', { labels: ['Aujourd\'hui'], series: [[0]] }, {
        fullWidth: true, low: 1, high: 5, chartPadding: { right: 36 }
      });
    }
  });
}
</script>
