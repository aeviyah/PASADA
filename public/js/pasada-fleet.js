/* Fleet: selected-vehicle panel + route map (Leaflet when station coordinates exist, station diagram otherwise). */
(function(){
 var info=document.getElementById('psd-info'),rail=document.querySelector('.psd-rail');if(!info||!rail)return;
 var T=JSON.parse(info.dataset.i18n||'{}'),body=info.querySelector('[data-body]'),url=info.dataset.url,map=null,cur=null,seq=0;
 function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
 function cell(l,v){return '<div class="pb-ld-cell"><span>'+esc(l)+'</span><b>'+esc(v==null||v===''?'—':v)+'</b></div>'}
 function pin(c,t){return '<span class="pb-pin '+c+'">'+(t||'')+'</span>'}
 function legend(m){var a=m.audience!=='public';return '<div class="pb-legend" aria-label="'+esc(T.legend)+'"><span>'+pin('vehicle','▶')+esc(T.vehicle)+'</span><span>'+pin('origin')+esc(T.origin)+'</span><span>'+pin('stop')+esc(T.stop)+'</span><span>'+pin('next')+esc(T.next_station)+'</span><span>'+pin('destination')+esc(T.final)+'</span>'+(a?'<span>'+pin('board')+esc(T.board)+'</span><span>'+pin('drop')+esc(T.dropoff)+'</span>':'')+'</div>'}
 function popup(p,m){var s='<b>'+esc(p.name)+'</b>'+(p.landmark?'<br>'+esc(p.landmark):'')+'<br>'+esc(T.eta)+': '+esc(p.eta||'—');if(p.is_next)s+='<br><b>'+esc(T.next_station)+'</b>';if(m.audience!=='public'){if(p.boarding)s+='<br>'+p.boarding+' '+esc(T.boarding_n);if(p.dropoff)s+='<br>'+p.dropoff+' '+esc(T.dropoff_n)}return s}
 function divIcon(cls,txt,size){return L.divIcon({className:'',html:pin(cls,txt),iconSize:[size,size],iconAnchor:[size/2,size/2]})}
 function drawLeaflet(el,m){
  if(map){map.remove();map=null}
  map=L.map(el,{scrollWheelZoom:false});
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'&copy; OpenStreetMap'}).addTo(map);
  var pts=m.points,ll=pts.map(function(p){return[p.lat,p.lng]});
  L.polyline(ll,{color:'#547FAF',weight:5,opacity:.9}).addTo(map);
  var done=pts.filter(function(p){return p.passed}).map(function(p){return[p.lat,p.lng]});if(done.length>1)L.polyline(done,{color:'#8DB4E2',weight:5}).addTo(map);
  var mid=Math.floor(ll.length/2)-1;if(mid>=0&&ll[mid+1]){var a=ll[mid],b=ll[mid+1],ang=Math.atan2(b[0]-a[0],b[1]-a[1])*180/Math.PI;
   L.marker([(a[0]+b[0])/2,(a[1]+b[1])/2],{icon:L.divIcon({className:'',html:'<div style="transform:rotate('+(90-ang)+'deg);font-size:20px;color:#8DB4E2;text-shadow:0 1px 3px #000">➤</div>',iconSize:[20,20],iconAnchor:[10,10]}),interactive:false}).addTo(map)}
  pts.forEach(function(p){var cls=p.is_next?'next':p.kind==='origin'?'origin':p.kind==='destination'?'destination':'stop';
   if(m.audience!=='public'&&p.boarding)cls='board';if(m.audience!=='public'&&p.dropoff&&!p.boarding)cls='drop';
   L.marker([p.lat,p.lng],{icon:divIcon(cls,'',p.kind==='stop'?18:24),title:p.name}).addTo(map).bindPopup(popup(p,m))});
  var c=pts.filter(function(p){return p.is_current})[0];if(c)L.marker([c.lat,c.lng],{icon:divIcon('vehicle','▶',32),zIndexOffset:1000}).addTo(map).bindPopup('<b>'+esc(cur.skit)+'</b><br>'+esc(T.vehicle)+': '+esc(c.name));
  map.fitBounds(ll,{padding:[30,30]});setTimeout(function(){map.invalidateSize()},50)}
 function drawDiagram(el,m){
  el.innerHTML='<div class="pb-diagram"><ol>'+m.points.map(function(p){var cls=p.is_current?'vehicle':p.is_next?'next':p.kind==='origin'?'origin':p.kind==='destination'?'destination':'stop';
   var extra=m.audience!=='public'&&(p.boarding||p.dropoff)?'<br><small>'+(p.boarding?'↑'+p.boarding+' ':'')+(p.dropoff?'↓'+p.dropoff:'')+'</small>':'';
   return '<li>'+pin(cls,p.is_current?'▶':'')+'<b>'+esc(p.name)+'</b><br><small>'+esc(p.eta||'')+'</small>'+extra+'</li>'}).join('')+'</ol></div>'}
 function render(d){
  cur=d;var t=d.trip,h='<h2>'+esc(d.skit)+'</h2><div class="pb-fv-grid">'+cell(T.vehicle_id,d.skit)+cell(T.fleet_no,d.fleet)+cell(T.model,d.model)+cell(T.capacity,d.capacity)+cell(T.driver,(t&&t.driver)||d.assigned_driver);
  if(!t){body.innerHTML=h+cell(T.status,d.status)+'</div><p class="pb-note">'+esc(T.no_trip)+'</p>';return}
  var dir=t.direction?T.dir[t.direction]:T.dir.unknown;
  h+=cell(T.passengers,t.occupied)+cell(T.slots,t.available)+cell(T.route,t.route)+cell(T.direction,dir)+cell(T.departure,t.departs_label+' · '+t.departs_date)+cell(T.status,(T.status_map&&T.status_map[t.trip_status])||t.trip_status_label)+
   cell(T.next_station,(d.map.points.filter(function(p){return p.is_next})[0]||{}).name)+'</div>';
  h+='<div><span class="pb-tag-preview">'+esc(T.route_preview)+'</span> <span class="pb-badge '+t.availability+'">'+esc(T.avail[t.availability])+'</span></div><p class="pb-note">'+esc(T.preview_note)+'</p>';
  h+='<div class="pb-map" id="pb-map" role="region" aria-label="'+esc(T.route_preview)+'"></div>'+legend(d.map)+(d.map.audience==='public'?'<p class="pb-note">'+esc(T.private_note)+'</p>':'');
  if(!d.map.has_coordinates)h+='<p class="pb-note">'+esc(T.no_coords)+'</p>';
  body.innerHTML=h;var el=document.getElementById('pb-map');
  if(d.map.has_coordinates&&window.L){try{drawLeaflet(el,d.map)}catch(e){drawDiagram(el,d.map)}}else drawDiagram(el,d.map)}
 function load(code){var n=++seq;body.setAttribute('aria-busy','true');body.innerHTML='<p class="pb-note">'+esc(T.map_loading)+'…</p>';
  fetch(url.replace('__CODE__',encodeURIComponent(code)),{headers:{Accept:'application/json'},credentials:'same-origin'}).then(function(r){if(!r.ok)throw 0;return r.json()})
   .then(function(d){if(n===seq)render(d)}).catch(function(){if(n===seq)body.innerHTML='<p class="pb-note">'+esc(T.map_error)+'</p>'}).finally(function(){body.removeAttribute('aria-busy')})}
 var last=null;new MutationObserver(function(){var s=rail.querySelector('.is-selected');if(s&&s.dataset.code!==last){last=s.dataset.code;load(last)}}).observe(rail,{subtree:true,attributes:true,attributeFilter:['class']});
})();
