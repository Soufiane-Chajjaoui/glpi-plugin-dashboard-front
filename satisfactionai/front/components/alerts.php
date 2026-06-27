<div id='saiAlertsSection' class='row mt-4 mb-4'>
  <div class='col-12'>
    <div class='sai-card'>
      <h3 class='mb-4'>Derni&egrave;res Alertes Critiques</h3>
      <div class='table-responsive sai-table-wrap'>
        <table class='table table-hover sai-ticket-table'>
          <thead><tr><th>Ticket</th><th>Client</th><th>Priorit&eacute;</th><th>SLA</th><th>Date</th></tr></thead>
          <tbody id='saiAlertsBody'><tr><td colspan='5' class='text-center py-4 text-muted'>Chargement...</td></tr></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
function saiLoadAlerts() {
  saiFetch('alerts/critical-tickets?limit=5').then(function(data) {
    if (!data || !data.length) throw new Error('No data');
    var prioLabels = {1:'Tr&egrave;s haute',2:'Haute',3:'Moyenne',4:'Basse',5:'Tr&egrave;s basse'};
    var prioColors = {1:'sai-badge-critique',2:'sai-badge-eleve',3:'sai-badge-moyen',4:'sai-badge-faible',5:'sai-badge-faible'};
    var html = '';
    data.forEach(function(a) {
      var tid = a.ticket_id;
      var tname = a.titre || 'Ticket #' + tid;
      var client = a.client_nom || 'N/A';
      var prio = a.priority || 3;
      var prioLabel = prioLabels[prio] || 'Priorit&eacute; ' + prio;
      var prioCls = prioColors[prio] || 'sai-badge-moyen';
      var sla = a.sla_name || 'N/A';
      var date = a.date_alerte || a.date_creation || '';
      var ttr = parseFloat(a.ttr_heures || 0).toFixed(0);
      var age = parseFloat(a.age_heures || 0).toFixed(0);
      var rest = parseFloat(a.heures_restantes_ttr || 0).toFixed(0);
      html += '<tr class="sai-critical-row" onclick="saiToggleCritical(this)" style="cursor:pointer;">' +
        '<td><strong>#' + tid + '</strong><br><small class="text-muted">' + tname.substring(0, 45) + '</small></td>' +
        '<td><span class="sai-entity-name">' + client + '</span></td>' +
        '<td><span class="sai-badge ' + prioCls + '">' + prioLabel + '</span></td>' +
        '<td><small>' + sla + '</small></td>' +
        '<td><small class="text-muted">' + date.substring(0, 10) + '</small></td></tr>' +
        '<tr class="sai-critical-detail" style="display:none;"><td colspan="5"><div class="sai-critical-detail-inner">' +
          '<div class="sai-modal-grid">' +
            '<div class="sai-modal-stat"><div class="sai-modal-stat-label">Client</div><div class="sai-modal-stat-value" style="font-size:1rem;">' + client + '</div></div>' +
            '<div class="sai-modal-stat"><div class="sai-modal-stat-label">Priorit&eacute;</div><div class="sai-modal-stat-value">' + prioLabel + '</div></div>' +
            '<div class="sai-modal-stat"><div class="sai-modal-stat-label">SLA TTR</div><div class="sai-modal-stat-value">' + sla + '<small> ' + ttr + 'h</small></div></div>' +
            '<div class="sai-modal-stat"><div class="sai-modal-stat-label">&Acirc;ge ticket</div><div class="sai-modal-stat-value">' + age + '<small> heures</small></div></div>' +
            '<div class="sai-modal-stat"><div class="sai-modal-stat-label">Temps restant TTR</div><div class="sai-modal-stat-value" style="color:' + (rest < 0 ? '#dc2626' : '#16a34a') + '">' + rest + '<small> heures</small></div></div>' +
            '<div class="sai-modal-stat"><div class="sai-modal-stat-label">Date cr&eacute;ation</div><div class="sai-modal-stat-value" style="font-size:0.9rem;">' + (a.date_creation || '').substring(0, 16) + '</div></div>' +
          '</div>' +
        '</div></td></tr>';
    });
    saiQ('#saiAlertsBody').innerHTML = html;
  }).catch(function() {
    saiQ('#saiAlertsBody').innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">Aucune alerte critique.</td></tr>'
  });
}
</script>
