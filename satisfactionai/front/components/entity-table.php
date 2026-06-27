<div class='row mt-4 mb-4'>
  <div class='col-12'>
    <div id='saiEntitySection' class='sai-card'>
      <h3 class='mb-4'>Satisfaction par Client</h3>
      <div class='sai-entity-filters' style='display:flex;flex-wrap:wrap;gap:10px;margin-bottom:14px;align-items:center;'>
        <input type='text' id='saiEntityFilterName' placeholder='Rechercher un client...'
          style='flex:1;min-width:160px;padding:6px 10px;border:1px solid var(--sai-border);border-radius:6px;font-size:0.85rem;'>
        <label style='font-size:0.8rem;color:var(--sai-muted);display:flex;align-items:center;gap:4px;'>Tickets
          <input type='number' id='saiEntityFilterTicketsMin' placeholder='Min' value=''
            style='width:56px;padding:4px 6px;border:1px solid var(--sai-border);border-radius:6px;font-size:0.8rem;'>
          <span style='color:var(--sai-border);'>&ndash;</span>
          <input type='number' id='saiEntityFilterTicketsMax' placeholder='Max' value=''
            style='width:56px;padding:4px 6px;border:1px solid var(--sai-border);border-radius:6px;font-size:0.8rem;'>
        </label>
        <label style='font-size:0.8rem;color:var(--sai-muted);display:flex;align-items:center;gap:4px;'>Satisfaction
          <input type='number' id='saiEntityFilterSatMin' placeholder='Min' value='' min='0' max='5' step='0.1'
            style='width:56px;padding:4px 6px;border:1px solid var(--sai-border);border-radius:6px;font-size:0.8rem;'>
          <span style='color:var(--sai-border);'>&ndash;</span>
          <input type='number' id='saiEntityFilterSatMax' placeholder='Max' value='' min='0' max='5' step='0.1'
            style='width:56px;padding:4px 6px;border:1px solid var(--sai-border);border-radius:6px;font-size:0.8rem;'>
        </label>
        <label style='font-size:0.8rem;color:var(--sai-muted);display:flex;align-items:center;gap:6px;'>SLA
          <span id='saiSlaMinLabel' style='font-weight:600;color:var(--sai-text);min-width:24px;text-align:center;font-size:0.8rem;'>0</span>
          <div class='sai-dual-slider' style='position:relative;width:120px;height:24px;'>
            <div style='position:absolute;top:10px;left:0;right:0;height:4px;background:var(--sai-border);border-radius:4px;'></div>
            <div id='saiSlaRangeTrack' style='position:absolute;top:10px;height:4px;background:var(--sai-primary);border-radius:4px;'></div>
            <input type='range' id='saiEntityFilterSlaMin' min='0' max='100' value='0' oninput='saiDualSlider()'
              style='position:absolute;top:0;left:0;width:100%;height:24px;margin:0;padding:0;background:none;pointer-events:none;-webkit-appearance:none;appearance:none;z-index:2;'>
            <input type='range' id='saiEntityFilterSlaMax' min='0' max='100' value='100' oninput='saiDualSlider()'
              style='position:absolute;top:0;left:0;width:100%;height:24px;margin:0;padding:0;background:none;pointer-events:none;-webkit-appearance:none;appearance:none;z-index:3;'>
            <style>
              #saiEntityFilterSlaMin::-webkit-slider-thumb,
              #saiEntityFilterSlaMax::-webkit-slider-thumb { -webkit-appearance:none;appearance:none;width:14px;height:14px;border-radius:50%;background:var(--sai-primary);border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,0.3);cursor:pointer;pointer-events:auto; }
              #saiEntityFilterSlaMin::-moz-range-thumb,
              #saiEntityFilterSlaMax::-moz-range-thumb { width:14px;height:14px;border-radius:50%;background:var(--sai-primary);border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,0.3);cursor:pointer;pointer-events:auto; }
            </style>
          </div>
          <span id='saiSlaMaxLabel' style='font-weight:600;color:var(--sai-text);min-width:24px;text-align:center;font-size:0.8rem;'>100</span>
        </label>
        <button onclick='saiFilterEntityTable()' style='padding:6px 16px;background:var(--sai-primary);color:#fff;border:none;border-radius:6px;cursor:pointer;font-size:0.85rem;font-weight:600;'><i class="fas fa-filter"></i> Filtrer</button>
        <button onclick='saiResetEntityFilters()' style='padding:6px 16px;background:#6b7280;color:#fff;border:none;border-radius:6px;cursor:pointer;font-size:0.85rem;font-weight:600;'><i class="fas fa-undo"></i> R&eacute;initialiser</button>
      </div>
      <div class='table-responsive sai-table-wrap'>
        <table class='table table-hover sai-ticket-table' id='saiEntityTable'>
          <thead><tr><th>Client</th><th>Tickets</th><th>Satisfaction</th><th>Conformit&eacute; SLA</th><th></th></tr></thead>
          <tbody id='saiEntityBody'><tr><td colspan='5' class='text-center py-4 text-muted'>Chargement...</td></tr></tbody>
        </table>
      </div>
      <div class='sai-entity-pagination' id='saiEntityPagination'></div>
    </div>
  </div>
</div>

<script>
// Entity pagination state
var saiEntityPage = 1;
var saiEntityPerPage = 10;
var saiEntityTotal = 0;

function saiDualSlider() {
  var min = parseInt(saiQ('#saiEntityFilterSlaMin').value);
  var max = parseInt(saiQ('#saiEntityFilterSlaMax').value);
  if (min > max) { min = max; saiQ('#saiEntityFilterSlaMin').value = min; }
  if (max < min) { max = min; saiQ('#saiEntityFilterSlaMax').value = max; }
  saiQ('#saiSlaMinLabel').textContent = min;
  saiQ('#saiSlaMaxLabel').textContent = max;
  saiQ('#saiSlaRangeTrack').style.left = min + '%';
  saiQ('#saiSlaRangeTrack').style.width = (max - min) + '%';
}

function saiResetEntityFilters() {
  saiQ('#saiEntityFilterName').value = '';
  saiQ('#saiEntityFilterTicketsMin').value = '';
  saiQ('#saiEntityFilterTicketsMax').value = '';
  saiQ('#saiEntityFilterSatMin').value = '';
  saiQ('#saiEntityFilterSatMax').value = '';
  saiQ('#saiEntityFilterSlaMin').value = '0';
  saiQ('#saiEntityFilterSlaMax').value = '100';
  saiDualSlider();
  saiEntityPage = 1;
  saiLoadEntityTable();
}

function saiFilterEntityTable() {
  saiEntityPage = 1;
  saiLoadEntityTable();
}

function saiLoadEntityTable() {
  var p = [];
  var name = saiQ('#saiEntityFilterName').value.trim();
  if (name) p.push('name=' + encodeURIComponent(name));
  var tmin = saiQ('#saiEntityFilterTicketsMin').value;
  if (tmin) p.push('tickets_min=' + tmin);
  var tmax = saiQ('#saiEntityFilterTicketsMax').value;
  if (tmax) p.push('tickets_max=' + tmax);
  var smin = saiQ('#saiEntityFilterSatMin').value;
  if (smin) p.push('sat_min=' + smin);
  var smax = saiQ('#saiEntityFilterSatMax').value;
  if (smax) p.push('sat_max=' + smax);
  p.push('sla_min=' + saiQ('#saiEntityFilterSlaMin').value);
  p.push('sla_max=' + saiQ('#saiEntityFilterSlaMax').value);
  p.push('limit=' + saiEntityPerPage);
  p.push('offset=' + ((saiEntityPage - 1) * saiEntityPerPage));
  var qs = p.join('&');

  saiFetch('stats/by-entity-satisfaction?' + qs).then(function(res) {
    if (!res || !res.data) throw new Error('No data');
    saiEntityTotal = res.total || 0;
    saiRenderEntityTable(res.data);
  }).catch(function() {
    saiQ('#saiEntityBody').innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">Aucune donn&eacute;e</td></tr>';
    saiQ('#saiEntityPagination').innerHTML = '';
  });
}

function saiRenderEntityTable(pageData) {
  var total = saiEntityTotal;
  var page = saiEntityPage;
  var perPage = saiEntityPerPage;
  var html = '';
  pageData.forEach(function(e) {
    var sat = parseFloat(e.avg_note_sentiment || 0);
    var pct = Math.round(sat / 5 * 100);
    var barCls = pct >= 70 ? 'sai-fill-primary' : (pct >= 45 ? 'sai-fill-warning' : 'sai-fill-danger');
    var sla = parseFloat(e.ttr_compliance_pct || 0);
    var slaCls = sla >= 80 ? 'sai-sla-good' : (sla >= 50 ? 'sai-sla-warn' : 'sai-sla-bad');
    html += '<tr class="sai-entity-row">' +
      '<td><span class="sai-entity-name">' + (e.entity_comment || e.entity_name || '#' + e.entity_id) + '</span></td>' +
      '<td><strong>' + e.ticket_count + '</strong></td>' +
      '<td><div class="sai-sat-bar-track"><div class="sai-sat-bar-fill ' + barCls + '" style="width:' + pct + '%"><span class="sai-sat-bar-label">' + sat.toFixed(1) + '</span></div></div></td>' +
      '<td><span class="sai-sla-badge ' + slaCls + '">' + sla.toFixed(0) + '%</span></td>' +
      '<td><button class="sai-btn-detail" onclick="saiShowEntity(' + e.entity_id + ',\'' + (e.entity_comment || e.entity_name || '').replace(/'/g,"\\'") + '\')">D&eacute;tail</button></td></tr>';
  });
  saiQ('#saiEntityBody').innerHTML = html;

  // Pagination controls
  var totalPages = Math.ceil(total / perPage) || 1;
  var phtml = '';
  var maxVisible = 5;
  if (totalPages > 1) {
    var startPage = Math.max(1, page - Math.floor(maxVisible / 2));
    var endPage = Math.min(totalPages, startPage + maxVisible - 1);
    if (endPage - startPage + 1 < maxVisible) {
      startPage = Math.max(1, endPage - maxVisible + 1);
    }
    var first = (page - 1) * perPage + 1;
    var last = Math.min(page * perPage, total);
    phtml += '<button class="sai-page-btn' + (page <= 1 ? ' sai-page-disabled' : '') + '" onclick="saiEntityPage=' + (page - 1) + ';saiLoadEntityTable()">&laquo;</button>';
    for (var i = startPage; i <= endPage; i++) {
      phtml += '<button class="sai-page-btn' + (i === page ? ' sai-page-active' : '') + '" onclick="saiEntityPage=' + i + ';saiLoadEntityTable()">' + i + '</button>';
    }
    phtml += '<button class="sai-page-btn' + (page >= totalPages ? ' sai-page-disabled' : '') + '" onclick="saiEntityPage=' + (page + 1) + ';saiLoadEntityTable()">&raquo;</button>';
    phtml += '<span class="sai-page-info">' + first + '&ndash;' + last + ' / ' + total + '</span>';
  }
  saiQ('#saiEntityPagination').innerHTML = phtml;
}
</script>
