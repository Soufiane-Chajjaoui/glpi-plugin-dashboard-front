<div class='sai-insight-grid'>
  <div class='sai-card sai-category-card'>
    <h5>Top cat&eacute;gories probl&eacute;matiques</h5>
    <div class='sai-category-list' id='saiCategoryList'>
      <p class='text-muted'>Chargement...</p>
    </div>
  </div>
  <div class='sai-card sai-reco-card'>
    <h5>Alertes &amp; recommandations</h5>
    <div class='sai-reco-list' id='saiRecoList'>
      <p class='text-muted'>Chargement...</p>
    </div>
  </div>
</div>

<script>
function saiLoadInsights(qs) {
  // Recos (from dashboard/overview)
  saiFetch('dashboard/overview?' + qs).then(function(ov) {
    if (!ov || !ov.success) return;
    var d = ov.data;
    var k = d.kpis || {};
    var score = ((k.csat || 0) / 10).toFixed(1);
    var nps = k.nps || 0;
    var crit = (d.risk_levels || {}).critical || 0;
    saiQ('#saiRecoList').innerHTML =
      '<div class="sai-reco-item sai-reco-red" onclick="window.location.href=\'critical.php?\'+saiBuildQS()"><span><i class="fas fa-bell"></i></span><div><strong>' + crit + ' tickets critiques</strong><p>Intervention prioritaire recommand&eacute;e</p></div><b><i class="fas fa-chevron-right"></i></b></div>' +
      '<div class="sai-reco-item sai-reco-orange" onclick="saiQ(\'#saiEntitySection\').scrollIntoView({behavior:\'smooth\',block:\'start\'})"><span><i class="fas fa-chart-line"></i></span><div><strong>NPS : ' + nps + '</strong><p>Score net de promotion client</p></div><b><i class="fas fa-chevron-right"></i></b></div>' +
      '<div class="sai-reco-item sai-reco-green" onclick="saiQ(\'#saiKpiGrid\').scrollIntoView({behavior:\'smooth\',block:\'start\'})"><span><i class="fas fa-arrow-up"></i></span><div><strong>Score moyen : ' + score + '/10</strong><p>Surveillance continue activ&eacute;e</p></div><b><i class="fas fa-chevron-right"></i></b></div>';
  }).catch(function() {
    saiQ('#saiRecoList').innerHTML = '<p class="text-muted">Recommandations indisponibles</p>';
  });

  // Categories (from stats/by-category)
  saiFetch('stats/by-category' + (qs ? '?' + qs : '')).then(function(data) {
    if (!data || !data.length) throw new Error('No data');
    var maxC = 0;
    data.forEach(function(e) { if (e.ticket_count > maxC) maxC = e.ticket_count; });
    var html = '';
    data.slice(0, 5).forEach(function(e) {
      var pct = maxC > 0 ? Math.round(e.ticket_count / maxC * 100) : 0;
      var cls = pct >= 80 ? 'danger' : (pct >= 50 ? 'warning' : (pct >= 30 ? 'yellow' : 'primary'));
      var avg = (e.avg_score || 0).toFixed(1);
      html += '<div class="sai-category-row">' +
        '<span>' + (e.category_name || 'Inconnue').substring(0, 22) + '</span>' +
        '<div class="sai-category-track"><div class="sai-category-fill sai-fill-' + cls + '" style="width:' + pct + '%"></div></div>' +
        '<strong>' + e.ticket_count + '</strong>' +
        '<span style="font-size:0.75rem;color:#64748b;text-align:right;">' + avg + '/5</span></div>';
    });
    saiQ('#saiCategoryList').innerHTML = html;
  }).catch(function() {
    saiQ('#saiCategoryList').innerHTML = '<p class="text-muted">Aucune donn&eacute;e</p>';
  });
}
</script>
