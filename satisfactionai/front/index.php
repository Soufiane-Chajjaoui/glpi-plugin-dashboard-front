<?php

include ("../../../inc/includes.php");
Session::checkCentralAccess();
Html::header(__("Satisfaction AI Dashboard", "satisfactionai"), $_SERVER['PHP_SELF'], "tools", "satisfactionai");

// API base URL from the browser's perspective
$API_BASE = 'http://localhost:8000/api/v1';
$API_CLIENT_ID = 'satisfactionai';
$API_CLIENT_SECRET = 'glpi_secret_key_2024';

$sai_css_path = GLPI_ROOT . "/plugins/satisfactionai/css/style.css";
$sai_css_version = file_exists($sai_css_path) ? filemtime($sai_css_path) : time();
echo "<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css'>";
echo "<link rel='stylesheet' href='" . $CFG_GLPI['root_doc'] . "/plugins/satisfactionai/css/style.css?v={$sai_css_version}'>";
?>
<script src='<?php echo $CFG_GLPI['root_doc']; ?>/public/lib/chartist.js'></script>
<link rel='stylesheet' href='<?php echo $CFG_GLPI['root_doc']; ?>/public/lib/chartist.css'>
<style>
.ct-series-a .ct-line { stroke: #2563eb; stroke-width: 3px; }
.ct-series-a .ct-point { stroke: #2563eb; stroke-width: 5px; }
.ct-series-a .ct-area { fill: #2563eb; fill-opacity: 0.08; }
.ct-label { fill: #64748b; color: #64748b; font-size: 11px; font-weight: 600; }
.ct-grid { stroke: rgba(0,0,0,0.06); stroke-dasharray: 3; }
.risk-critique .ct-bar { stroke: #dc2626; stroke-width: 16px; }
.risk-eleve .ct-bar { stroke: #f97316; stroke-width: 16px; }
.risk-moyen .ct-bar { stroke: #f59e0b; stroke-width: 16px; }
.risk-faible .ct-bar { stroke: #16a34a; stroke-width: 16px; }
</style>

<div class='sai-container'>
  <div class='sai-dashboard-header'>
    <div class='sai-header-title'>
      <h2>Tableau de Bord Satisfaction AI</h2>
      <p>Analyse des sentiments des tickets GLPI (Pipeline IA)</p>
    </div>
    <div class='sai-header-meta'>
      <span class='sai-engine-badge' id='saiStatusBadge'><span class='sai-status-dot'></span>Pipeline : ...</span>
      <span class='sai-sync-text' id='saiLastSync'></span>
    </div>
  </div>

  <!-- Filtres globaux (KPIs, graphiques, alertes) -->
  <div class='sai-filter-bar'>
    <div class='sai-filter-group'>
      <label class='sai-filter-label'>P&eacute;riode</label>
      <select id='saiFilterDays' class='sai-filter-select' onchange='saiLoadDashboard()'>
        <option value='7'>7 jours</option>
        <option value='30' selected>30 jours</option>
        <option value='90'>90 jours</option>
        <option value='365'>1 an</option>
        <option value='730'>2 ans</option>
        <option value='1095'>3 ans</option>
        <option value='0'>Toutes</option>
      </select>
      <span class='sai-filter-divider'></span>
      <label class='sai-filter-label'>Entit&eacute;</label>
      <select id='saiFilterEntity' class='sai-filter-select' onchange='saiLoadDashboard()'><option value='0'>Toutes</option></select>
      <span class='sai-filter-divider'></span>
      <label class='sai-filter-label'>Cat&eacute;gorie</label>
      <select id='saiFilterCategory' class='sai-filter-select' onchange='saiLoadDashboard()'><option value='0'>Toutes</option></select>
      <span class='sai-filter-divider'></span>
      <label class='sai-filter-label'>Priorit&eacute;</label>
      <select id='saiFilterPriority' class='sai-filter-select'>
        <option value='0'>Toutes</option>
        <option value='1'>Tr&egrave;s haute</option>
        <option value='2'>Haute</option>
        <option value='3'>Moyenne</option>
        <option value='4'>Basse</option>
        <option value='5'>Tr&egrave;s basse</option>
      </select>
    </div>
    <button class='sai-analyze-btn' onclick='saiLoadDashboard()'><i class="fas fa-arrow-up"></i> Filtrer</button>
  </div>

  <?php include 'components/overview.php'; ?>
  <?php include 'components/charts.php'; ?>
  <?php include 'components/insights.php'; ?>
  <?php include 'components/alerts.php'; ?>
  <?php include 'components/entity-table.php'; ?>

  <!-- L&eacute;gende des couleurs -->
  <div class='sai-legend-bar'>
    <span class='sai-legend-title'>L&eacute;gende :</span>
    <span class='sai-legend-item'><span class='sai-dot' style='background:#2563eb'></span> Satisfaction &ge; 70%</span>
    <span class='sai-legend-item'><span class='sai-dot' style='background:#f97316'></span> 45&ndash;69%</span>
    <span class='sai-legend-item'><span class='sai-dot' style='background:#ef4444'></span> &lt; 45%</span>
    <span class='sai-legend-sep'></span>
    <span class='sai-legend-item'><span class='sai-dot' style='background:#16a34a'></span> SLA &ge; 80%</span>
    <span class='sai-legend-item'><span class='sai-dot' style='background:#f59e0b'></span> SLA 50&ndash;79%</span>
    <span class='sai-legend-item'><span class='sai-dot' style='background:#dc2626'></span> SLA &lt; 50%</span>
    <span class='sai-legend-sep'></span>
    <span class='sai-legend-item'><span class='sai-dot' style='background:#84cc16'></span> Sentiment positif</span>
    <span class='sai-legend-item'><span class='sai-dot' style='background:#9ca3af'></span> Neutre</span>
    <span class='sai-legend-item'><span class='sai-dot' style='background:#f97316'></span> N&eacute;gatif</span>
  </div>
</div>

<!-- Modal Detail Client (custom, no Bootstrap) -->
<div id='saiEntityModal' style='display:none;position:fixed;z-index:99999;inset:0;background:rgba(15,23,42,0.5);align-items:center;justify-content:center;'>
  <div style='background:#fff;border-radius:12px;box-shadow:0 20px 60px rgba(0,0,0,0.3);width:90%;max-width:700px;max-height:90vh;overflow-y:auto;margin:auto;'>
    <div style='display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:2px solid #e5e7eb;'>
      <h5 style='margin:0;font-weight:800;font-size:1.05rem;' id='saiModalTitle'>D&eacute;tail Client</h5>
      <button onclick="saiCloseModal()" style='background:none;border:none;font-size:1.5rem;font-weight:700;color:#6b7280;cursor:pointer;padding:0 4px;line-height:1;'>&times;</button>
    </div>
    <div style='padding:20px;' id='saiModalBody'>
      <div style='text-align:center;padding:20px;color:#6b7280;'>Chargement...</div>
    </div>
  </div>
</div>

<script>
const SAI_API = '<?php echo $API_BASE; ?>';
const SAI_CLIENT_ID = 'satisfactionai';
const SAI_CLIENT_SECRET = 'glpi_secret_key_2024';
var saiTrendChart = null, saiRiskChart = null;

function saiQ(sel) { return document.querySelector(sel); }

function saiGetval(id) { return parseInt(document.getElementById(id).value) || 0; }

function saiBuildQS() {
  var p = [];
  p.push('days=' + saiGetval('saiFilterDays'));
  var e = saiGetval('saiFilterEntity'); if (e > 0) { p.push('entity_id=' + e); var en = saiQ('#saiFilterEntity').selectedOptions[0].textContent.trim(); if (en) p.push('entity_name=' + encodeURIComponent(en)); }
  var c = saiGetval('saiFilterCategory'); if (c > 0) p.push('category_id=' + c);
  var r = saiGetval('saiFilterPriority'); if (r > 0) p.push('priority=' + r);
  return p.join('&');
}

function saiFetch(endpoint) {
  var url = SAI_API + '/' + endpoint;
  return fetch(url, {
    headers: { 'X-Client-Id': SAI_CLIENT_ID, 'X-Client-Secret': SAI_CLIENT_SECRET }
  }).then(function(r) {
    if (r.status === 401) throw new Error('Non autoris&eacute;');
    if (!r.ok) throw new Error('HTTP ' + r.status);
    return r.json();
  }).catch(function(e) {
    console.error('saiFetch error:', e.message);
    throw e;
  });
}

function saiToggleCritical(row) {
  var detail = row.nextElementSibling;
  if (detail && detail.classList.contains('sai-critical-detail')) {
    detail.style.display = detail.style.display === 'none' ? 'table-row' : 'none';
  }
}

function saiCloseModal() {
  document.getElementById('saiEntityModal').style.display = 'none';
}

function saiShowEntity(entityId, entityName) {
  var modal = document.getElementById('saiEntityModal');
  document.getElementById('saiModalTitle').textContent = entityName || 'D&eacute;tail Client';
  document.getElementById('saiModalBody').innerHTML = '<div style="text-align:center;padding:20px;color:#6b7280;">Chargement...</div>';
  if (modal) modal.style.display = 'flex';

  saiFetch('stats/entity-detail/' + entityId).then(function(d) {
    if (!d || d.detail) throw new Error('Not found');
    var sat = parseFloat(d.avg_note_sentiment || 0);
    var satPct = Math.round(sat / 5 * 100);
    var nps = parseFloat(d.avg_nps || 0);
    var sentTotal = (d.positive_count||0) + (d.neutral_count||0) + (d.negative_count||0);
    var posPct = sentTotal > 0 ? Math.round(d.positive_count / sentTotal * 100) : 0;
    var neuPct = sentTotal > 0 ? Math.round(d.neutral_count / sentTotal * 100) : 0;
    var negPct = sentTotal > 0 ? Math.round(d.negative_count / sentTotal * 100) : 0;

    document.getElementById('saiModalBody').innerHTML =
      '<div class="sai-modal-grid">' +
        '<div class="sai-modal-stat"><div class="sai-modal-stat-label">Tickets</div><div class="sai-modal-stat-value">' + d.ticket_count + ' <small>total</small></div></div>' +
        '<div class="sai-modal-stat"><div class="sai-modal-stat-label">Note sentiment</div><div class="sai-modal-stat-value" style="color:' + (sat >= 3 ? '#16a34a' : '#dc2626') + '">' + sat.toFixed(2) + ' <small>/5</small></div></div>' +
        '<div class="sai-modal-stat"><div class="sai-modal-stat-label">Conformit&eacute; TTR</div><div class="sai-modal-stat-value">' + d.ttr_ok_count + ' <small>/ ' + d.ticket_count + '</small></div></div>' +
        '<div class="sai-modal-stat"><div class="sai-modal-stat-label">Conformit&eacute; TTO</div><div class="sai-modal-stat-value">' + d.tto_ok_count + ' <small>/ ' + d.ticket_count + '</small></div></div>' +
      '</div>' +
      '<div class="sai-modal-section">' +
        '<h6>R&eacute;partition des Sentiments</h6>' +
        '<div class="sai-modal-bar-row"><span class="sai-dot sai-dot-lime"></span><div class="sai-sat-bar-track"><div class="sai-sat-bar-fill sai-fill-primary" style="width:' + posPct + '%"></div></div><strong>' + d.positive_count + '</strong></div>' +
        '<div class="sai-modal-bar-row"><span class="sai-dot sai-dot-gray"></span><div class="sai-sat-bar-track"><div class="sai-sat-bar-fill sai-fill-yellow" style="width:' + neuPct + '%"></div></div><strong>' + d.neutral_count + '</strong></div>' +
        '<div class="sai-modal-bar-row"><span class="sai-dot sai-dot-orange"></span><div class="sai-sat-bar-track"><div class="sai-sat-bar-fill sai-fill-danger" style="width:' + negPct + '%"></div></div><strong>' + d.negative_count + '</strong></div>' +
      '</div>' +
      '<div class="sai-modal-section">' +
        '<h6>NPS &amp; Enqu&ecirc;te</h6>' +
        '<div class="sai-modal-grid">' +
          '<div class="sai-modal-stat"><div class="sai-modal-stat-label">Score NPS</div><div class="sai-modal-stat-value">' + nps.toFixed(1) + ' <small>avg</small></div></div>' +
          '<div class="sai-modal-stat"><div class="sai-modal-stat-label">Promoteurs</div><div class="sai-modal-stat-value" style="color:#16a34a">' + (d.promoters||0) + ' <small>tickets</small></div></div>' +
          '<div class="sai-modal-stat"><div class="sai-modal-stat-label">D&eacute;tracteurs</div><div class="sai-modal-stat-value" style="color:#dc2626">' + (d.detractors||0) + ' <small>tickets</small></div></div>' +
          '<div class="sai-modal-stat"><div class="sai-modal-stat-label">Enqu&ecirc;tes</div><div class="sai-modal-stat-value">' + (d.survey_count||0) + ' <small>r&eacute;ponses</small></div></div>' +
        '</div>' +
      '</div>';
  }).catch(function() {
    document.getElementById('saiModalBody').innerHTML = '<div style="text-align:center;padding:20px;color:#6b7280;">Erreur chargement d&eacute;tail</div>';
  });
}

// Close modal on backdrop click
document.addEventListener('click', function(e) {
  if (e.target === document.getElementById('saiEntityModal')) saiCloseModal();
});

function saiLoadDashboard() {
  var qs = saiBuildQS();

  // Populate filter dropdowns if empty (once)
  saiFetch('dimensions/entities').then(function(data) {
    var sel = saiQ('#saiFilterEntity');
    if (sel.options.length <= 1 && data && data.length) {
      data.forEach(function(e) {
        var o = document.createElement('option');
        o.value = e.entity_id; o.textContent = e.entity_name || '#' + e.entity_id;
        sel.appendChild(o);
      });
    }
  }).catch(function(){});
  saiFetch('dimensions/categories').then(function(data) {
    var sel = saiQ('#saiFilterCategory');
    if (sel.options.length <= 1 && data && data.length) {
      data.forEach(function(c) {
        var o = document.createElement('option');
        o.value = c.category_id; o.textContent = c.category_name || '#' + c.category_id;
        sel.appendChild(o);
      });
    }
  }).catch(function(){});

  // Components chargés indépendamment
  saiLoadOverview(qs);
  saiLoadCharts(qs);
  saiLoadInsights(qs);
  saiLoadAlerts();
  // NOTE: saiLoadEntityTable() n'est PAS appelée ici — la table entité
  // se recharge indépendamment via son propre filtre inline ("Filtrer")
}

// Chargement initial : dashboard et table entité sont indépendants
saiLoadDashboard();
saiLoadEntityTable();
</script>
<?php Html::footer(); ?>
