<!-- KPI Cards (data from dashboard/overview) -->
<div id='saiKpiGrid' class='sai-kpi-grid'>
  <div class='sai-kpi-card sai-kpi-blue'>
    <span class='sai-kpi-icon'><i class='fas fa-smile'></i></span>
    <div class='sai-kpi-content'>
      <span class='sai-kpi-label'>Score moyen</span>
      <div class='sai-kpi-value' id='saiKpiScore'>-<span>/10</span></div>
      <p id='saiKpiScoreSub'>Sentiment global</p>
    </div>
  </div>
  <div class='sai-kpi-card sai-kpi-purple'>
    <span class='sai-kpi-icon'><i class='fas fa-chart-bar'></i></span>
    <div class='sai-kpi-content'>
      <span class='sai-kpi-label'>Volume analys&eacute;</span>
      <div class='sai-kpi-value' id='saiKpiVolume'>-</div>
      <p>Tickets avec texte</p>
    </div>
  </div>
  <div class='sai-kpi-card sai-kpi-red'>
    <span class='sai-kpi-icon'><i class='fas fa-chart-line'></i></span>
    <div class='sai-kpi-content'>
      <span class='sai-kpi-label'>Alertes critiques</span>
      <div class='sai-kpi-value' id='saiKpiAlerts'>-</div>
      <p>Interventions requises</p>
    </div>
  </div>
  <div class='sai-kpi-card sai-kpi-green'>
    <span class='sai-kpi-icon'><i class='fas fa-thumbs-up'></i></span>
    <div class='sai-kpi-content'>
      <span class='sai-kpi-label'>Taux de satisfaction</span>
      <div class='sai-kpi-value' id='saiKpiRate'>-<span>%</span></div>
      <p>Satisfaits / r&eacute;pondus</p>
    </div>
  </div>
</div>

<script>
function saiLoadOverview(qs) {
  var qsAll = qs ? '?' + qs : '';
  saiQ('#saiStatusBadge').innerHTML = '<span class="sai-status-dot"></span>Pipeline : Chargement...';

  saiFetch('dashboard/overview' + qsAll).then(function(ov) {
    if (!ov || !ov.success) throw new Error('Invalid response');
    var d = ov.data;
    var k = d.kpis || {};
    var score = ((k.csat || 0) / 10).toFixed(1);
    var vol = k.total_tickets_analyzed || 0;
    var satPct = (k.csat || 0).toFixed(1);
    var nps = k.nps || 0;
    var crit = (d.risk_levels || {}).critical || 0;

    saiQ('#saiKpiScore').innerHTML = score + '<span>/10</span>';
    saiQ('#saiKpiScoreSub').textContent = 'Sentiment global sur ' + vol + ' tickets';
    saiQ('#saiKpiVolume').textContent = vol;
    saiQ('#saiKpiAlerts').textContent = crit;
    saiQ('#saiKpiRate').innerHTML = satPct + '<span>%</span>';
    saiQ('#saiStatusBadge').innerHTML = '<span class="sai-status-dot"></span>Pipeline : API';
    saiQ('#saiLastSync').textContent = 'Derni&egrave;re ingestion : ' + (d.source || 'N/A');
  }).catch(function() {
    saiQ('#saiStatusBadge').innerHTML = '<span style="color:#ef4444;font-weight:600;">API indisponible</span>';
    saiQ('#saiLastSync').textContent = 'Derni&egrave;re ex&eacute;cution : -';
  });
}
</script>
