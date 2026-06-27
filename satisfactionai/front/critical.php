<?php

include ("../../../inc/includes.php");
Session::checkCentralAccess();
Html::header(__("Alertes Critiques", "satisfactionai"), $_SERVER['PHP_SELF'], "tools", "satisfactionai");

$API_BASE = 'http://localhost:8000/api/v1';

$sai_css_path = GLPI_ROOT . "/plugins/satisfactionai/css/style.css";
$sai_css_version = file_exists($sai_css_path) ? filemtime($sai_css_path) : time();
echo "<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css'>";
echo "<link rel='stylesheet' href='" . $CFG_GLPI['root_doc'] . "/plugins/satisfactionai/css/style.css?v={$sai_css_version}'>";
echo "<style>
.sai-critical-page { max-width:1200px; margin:0 auto; padding:16px; }
.sai-critical-page h2 { margin-bottom:20px; }
.sai-critical-page table { width:100%; border-collapse:collapse; }
.sai-back-link { display:inline-flex; align-items:center; gap:6px; color:var(--sai-primary,#20386f); text-decoration:none; font-size:0.9rem; margin-bottom:16px; }
.sai-back-link:hover { text-decoration:underline; }
.sai-page-bar { display:flex; align-items:center; justify-content:center; gap:6px; margin-top:14px; flex-wrap:wrap; }
.sai-page-btn { background:#fff; border:1px solid var(--sai-border,#e5e7eb); border-radius:4px; cursor:pointer; font-size:0.82rem; padding:5px 10px; }
.sai-page-btn:hover:not(.sai-page-disabled):not(.sai-page-active) { background:#f3f4f6; }
.sai-page-active { background:var(--sai-primary,#20386f); border-color:var(--sai-primary,#20386f); color:#fff; }
.sai-page-disabled { opacity:0.4; cursor:default; }
.sai-page-info { font-size:0.82rem; color:#64748b; margin-left:12px; }
</style>";
?>

<div class='sai-critical-page'>
  <a href='index.php' class='sai-back-link'><i class='fas fa-arrow-left'></i> Retour au tableau de bord</a>
  <h2>Alertes Critiques</h2>
  <div id='saiFilterSummary' style='font-size:0.82rem;color:#64748b;margin-bottom:14px;'></div>
  <div class='table-responsive sai-table-wrap'>
    <table class='table table-hover sai-ticket-table'>
      <thead>
        <tr>
          <th>Ticket</th>
          <th>Client</th>
          <th>Priorit&eacute;</th>
          <th>SLA TTR</th>
          <th>Cr&eacute;ation</th>
          <th>&Acirc;ge (h)</th>
          <th>Restant TTR (h)</th>
        </tr>
      </thead>
      <tbody id='saiCriticalBody'>
        <tr><td colspan='7' class='text-center py-4 text-muted'>Chargement...</td></tr>
      </tbody>
    </table>
  </div>
  <div class='sai-page-bar' id='saiCriticalPagination'></div>
</div>

<script>
var API = '<?php echo $API_BASE; ?>';
var SAI_CLIENT_ID = 'satisfactionai';
var SAI_CLIENT_SECRET = 'glpi_secret_key_2024';
function saiQ(s){return document.querySelector(s);}
function saiGS(n,d){var u=new URLSearchParams(window.location.search); return u.get(n)||d;}

function saiFetch(url){
  return fetch(API+'/'+url, {
    headers: {'X-Client-Id':SAI_CLIENT_ID,'X-Client-Secret':SAI_CLIENT_SECRET}
  }).then(function(r){return r.json();}).catch(function(){return [];});
}

var saiCriticalData = [];
var saiCriticalPage = 1;
var saiCriticalPerPage = 10;

function saiRenderCritical(){
  var data = saiCriticalData;
  if(!data||!data.length){
    saiQ('#saiCriticalBody').innerHTML='<tr><td colspan="7" class="text-center py-4 text-muted">Aucune alerte critique.</td></tr>';
    saiQ('#saiCriticalPagination').innerHTML='';
    return;
  }
  var totalPages = Math.ceil(data.length / saiCriticalPerPage);
  var page = saiCriticalPage;
  if(page<1) page=1;
  if(page>totalPages) page=totalPages;
  saiCriticalPage = page;
  var start = (page-1)*saiCriticalPerPage;
  var end = Math.min(start+saiCriticalPerPage, data.length);
  var pageData = data.slice(start, end);

  var labels={1:'Tr&egrave;s haute',2:'Haute',3:'Moyenne',4:'Basse',5:'Tr&egrave;s basse'}, cls={1:'sai-badge-critique',2:'sai-badge-eleve',3:'sai-badge-moyen',4:'sai-badge-faible',5:'sai-badge-faible'};
  var h='';
  pageData.forEach(function(a){
    var p=a.priority||3;
    h+='<tr>'+
      '<td><strong>#'+a.ticket_id+'</strong><br><small class="text-muted">'+(a.titre||'Ticket #'+a.ticket_id).substring(0,50)+'</small></td>'+
      '<td><span class="sai-entity-name">'+(a.client_nom||'N/A')+'</span></td>'+
      '<td><span class="sai-badge '+(cls[p]||'sai-badge-moyen')+'">'+(labels[p]||'Priorit&eacute; '+p)+'</span></td>'+
      '<td><small>'+(a.sla_name||'N/A')+'<br>'+(parseFloat(a.ttr_heures||0).toFixed(0))+'h</small></td>'+
      '<td><small class="text-muted">'+(a.date_creation||'').substring(0,10)+'</small></td>'+
      '<td>'+(parseFloat(a.age_heures||0).toFixed(0))+'h</td>'+
      '<td style="color:'+((parseFloat(a.heures_restantes_ttr||0))<0?'#dc2626':'#16a34a')+'">'+(parseFloat(a.heures_restantes_ttr||0).toFixed(0))+'h</td>'+
      '</tr>';
  });
  saiQ('#saiCriticalBody').innerHTML=h;

  var phtml='';
  phtml+='<button class="sai-page-btn'+(page<=1?' sai-page-disabled':'')+'" onclick="saiCriticalPage='+(page-1)+';saiRenderCritical()">&laquo;</button>';
  for(var i=1;i<=totalPages;i++){
    if(totalPages>15){
      if(i===1||i===totalPages||(i>=page-2&&i<=page+2)){
        phtml+='<button class="sai-page-btn'+(i===page?' sai-page-active':'')+'" onclick="saiCriticalPage='+i+';saiRenderCritical()">'+i+'</button>';
      }else if(i===page-3||i===page+3){
        phtml+='<span style="padding:0 4px;color:#9ca3af;">…</span>';
      }
    }else{
      phtml+='<button class="sai-page-btn'+(i===page?' sai-page-active':'')+'" onclick="saiCriticalPage='+i+';saiRenderCritical()">'+i+'</button>';
    }
  }
  phtml+='<button class="sai-page-btn'+(page>=totalPages?' sai-page-disabled':'')+'" onclick="saiCriticalPage='+(page+1)+';saiRenderCritical()">&raquo;</button>';
  phtml+='<span class="sai-page-info">'+(start+1)+'&ndash;'+end+' / '+data.length+'</span>';
  saiQ('#saiCriticalPagination').innerHTML=phtml;
}

function saiLoad(){
  var qs = '';
  var filters = [];
  var days = saiGS('days',''); if(days) { filters.push(days+' jours'); }
  var eid = saiGS('entity_id',''); if(eid) { qs += 'entity_id='+eid; var en = decodeURIComponent(saiGS('entity_name','')); filters.push('Entit&eacute; : '+(en||'#'+eid)); }
  var cid = saiGS('category_id',''); if(cid) { qs += (qs?'&':'')+'category_id='+cid; filters.push('Cat&eacute;gorie #'+cid); }
  var prio = saiGS('priority',''); if(prio) { qs += (qs?'&':'')+'priority='+prio; filters.push('Priorit&eacute; #'+prio); }
  if(filters.length) saiQ('#saiFilterSummary').innerHTML = 'Filtres actifs : ' + filters.join(' &middot; ');
  var url = 'alerts/critical-tickets?limit=1000' + (qs?'&'+qs:'');
  saiFetch(url).then(function(data){
    saiCriticalData = data||[];
    saiCriticalPage = 1;
    saiRenderCritical();
  });
}
saiLoad();
</script>

<?php Html::footer(); ?>
