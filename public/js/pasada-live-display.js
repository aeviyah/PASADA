/* PASADA Live Trolley Display: carousel + trolley animation + optional synthesized sound. No audio files needed. */
(function(){
 document.querySelectorAll('[data-live-display]').forEach(function(root){
  var T=JSON.parse(root.dataset.i18n||'{}'),src=root.dataset.src,slides=JSON.parse(root.dataset.initial||'[]');
  var stage=root.querySelector('.pb-ld-stage'),panes=root.querySelector('.pb-ld-panes'),dots=root.querySelector('.pb-ld-dots'),
      live=root.querySelector('[data-live]'),snd=root.querySelector('[data-sound]'),play=root.querySelector('[data-play]'),
      stamp=root.querySelector('[data-stamp]');
  var reduce=matchMedia('(prefers-reduced-motion: reduce)').matches,i=0,timer=null,auto=!reduce,hover=false,busy=false;
  var soundOn=false;try{soundOn=localStorage.getItem('pasada-sound')==='1'}catch(e){}
  var ac=null;
  function ctx(){if(!ac){var C=window.AudioContext||window.webkitAudioContext;if(C)ac=new C()}return ac}
  function chug(){if(!soundOn)return;var a=ctx();if(!a)return;if(a.state==='suspended')a.resume();
    var n=a.sampleRate*0.5,b=a.createBuffer(1,n,a.sampleRate),d=b.getChannelData(0);
    for(var k=0;k<n;k++){var env=Math.max(0,Math.sin(k/n*Math.PI*4))*(1-k/n);d[k]=(Math.random()*2-1)*env}
    var s=a.createBufferSource();s.buffer=b;var f=a.createBiquadFilter();f.type='lowpass';f.frequency.value=380;var g=a.createGain();g.gain.value=0.05;
    s.connect(f);f.connect(g);g.connect(a.destination);s.start();
    setTimeout(function(){ding(a)},520)}
  function ding(a){var o=a.createOscillator(),g=a.createGain();o.type='sine';o.frequency.value=880;g.gain.setValueAtTime(0.04,a.currentTime);g.gain.exponentialRampToValueAtTime(0.0001,a.currentTime+0.5);o.connect(g);g.connect(a.destination);o.start();o.stop(a.currentTime+0.5)}
  function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
  function pane(s,n){
    var seats='';for(var k=0;k<s.capacity&&k<40;k++)seats+='<i class="'+(k<s.occupied?'x':'')+'"></i>';
    var dir=s.direction?T.dir[s.direction]:T.dir.unknown,st=(T.status&&T.status[s.trip_status])||s.trip_status_label;
    return '<article class="pb-ld-pane" role="group" aria-roledescription="slide" aria-label="'+(n+1)+' / '+slides.length+'" data-ref="'+esc(s.trip)+'">'+
     '<div class="pb-ld-head"><span class="pb-ld-id">'+esc(s.skit)+'</span><span class="pb-badge '+s.availability+'">'+esc(T.avail[s.availability])+'</span></div>'+
     '<div class="pb-ld-dest"><small>'+esc(T.from)+' '+esc(s.origin)+' · '+esc(s.route)+'</small>'+esc(T.destination)+' '+esc(s.destination)+'</div>'+
     '<div class="pb-ld-grid">'+
      cell(T.direction,dir)+cell(T.driver,s.driver||'—')+cell(T.departs,(s.departs_label||'—')+' · '+(s.departs_date||''))+cell(T.trip_status,st)+
      cell(T.capacity,s.capacity)+cell(T.occupied,s.occupied)+cell(T.slots,'<b data-slots>'+s.available+'</b>',true)+'</div>'+
     '<div class="pb-seats" aria-hidden="true">'+seats+'</div></article>'}
  function cell(l,v,raw){return '<div class="pb-ld-cell"><span>'+esc(l)+'</span><b>'+(raw?v:esc(v))+'</b></div>'}
  function build(){
    panes.innerHTML=slides.map(pane).join('');dots.innerHTML=slides.map(function(s,n){return '<button type="button" aria-label="'+esc(s.skit)+'" data-i="'+n+'"></button>'}).join('');
    var empty=stage.querySelector('.pb-ld-empty');if(empty)empty.hidden=slides.length>0;
    root.querySelectorAll('[data-nav]').forEach(function(b){b.disabled=slides.length<2});
    i=Math.min(i,Math.max(0,slides.length-1));show(i,0,true)}
  function show(n,dir,instant){
    var ps=panes.children;if(!ps.length)return;var old=panes.querySelector('.is-on'),nw=ps[n];
    if(old&&old!==nw){
      if(!reduce&&!instant&&old.animate){busy=true;root.classList.add('is-moving');chug();
        old.animate([{opacity:1,transform:'none'},{opacity:0,transform:'translateX('+(-40*dir)+'px)'}],{duration:600,easing:'cubic-bezier(.22,.8,.25,1)'});
        nw.classList.add('is-on');nw.animate([{opacity:0,transform:'translateX('+(60*dir)+'px)'},{opacity:1,transform:'none'}],{duration:800,easing:'cubic-bezier(.22,.8,.25,1)'});
        old.classList.remove('is-on');setTimeout(function(){root.classList.remove('is-moving');busy=false},900)}
      else{old.classList.remove('is-on');nw.classList.add('is-on')}}
    else nw.classList.add('is-on');
    i=n;card(slides[n]);[].forEach.call(dots.children,function(d,k){d.setAttribute('aria-current',k===n?'true':'false')});
    var sk=root.querySelector('.psd-skit [data-skit-label]');if(live)live.textContent=slides[n]?(slides[n].skit+' → '+slides[n].destination+' · '+T.avail[slides[n].availability]+' · '+slides[n].available+' '+T.slots):''}
  var drv=root.querySelector('[data-driver]'),zoom=root.querySelector('[data-zoom]');
  function card(s){if(!drv||!s)return;var nm=s.driver||'—';root.querySelector('[data-d-name]').textContent=nm;
    root.querySelector('[data-d-av]').textContent=(nm.trim()[0]||'?').toUpperCase();root.querySelector('[data-d-code]').textContent=s.driver_code||'—';
    root.querySelector('[data-d-skit]').textContent=s.skit+' · '+(s.model||'');root.querySelector('[data-d-route]').textContent=s.route+' · '+(s.departs_label||'')}
  if(drv)drv.addEventListener('click',function(){var f=drv.classList.toggle('is-flipped');drv.setAttribute('aria-pressed',String(f))});
  if(zoom)zoom.addEventListener('click',function(){var s=slides[i];if(!s||!window.PasadaViewer)return;var svg=zoom.querySelector('svg');
    PasadaViewer({title:s.skit+' → '+s.destination,sub:(s.route||'')+' · '+(s.driver||''),svg:svg?svg.outerHTML:'',capacity:s.capacity,occupied:s.occupied,trigger:zoom,
      facts:[[T.driver,s.driver||'—'],[T.departs,(s.departs_label||'—')+' · '+(s.departs_date||'')],[T.capacity,s.capacity],[T.slots,s.available]]})});
  function go(d){if(!slides.length||busy)return;show((i+d+slides.length)%slides.length,d)}
  function tick(){clearInterval(timer);if(auto&&!reduce&&slides.length>1)timer=setInterval(function(){if(!hover&&!document.hidden)go(1)},7000)}
  root.querySelectorAll('[data-nav]').forEach(function(b){b.addEventListener('click',function(){go(+b.dataset.nav);tick()})});
  dots.addEventListener('click',function(e){var b=e.target.closest('button');if(b){var n=+b.dataset.i;show(n,n>i?1:-1);tick()}});
  root.addEventListener('mouseenter',function(){hover=true});root.addEventListener('mouseleave',function(){hover=false});root.addEventListener('focusin',function(){hover=true});root.addEventListener('focusout',function(){hover=false});
  root.addEventListener('keydown',function(e){if(e.key==='ArrowRight')go(1);if(e.key==='ArrowLeft')go(-1)});
  if(play){play.disabled=reduce;play.addEventListener('click',function(){auto=!auto;play.setAttribute('aria-pressed',String(auto));play.textContent=auto?T.pause:T.play;tick()});play.setAttribute('aria-pressed',String(auto));play.textContent=auto?T.pause:T.play}
  function paintSound(){if(snd){snd.setAttribute('aria-pressed',String(soundOn));snd.textContent=(soundOn?'🔊 ':'🔇 ')+(soundOn?T.sound_on:T.sound_off)}}
  if(snd){snd.addEventListener('click',function(){soundOn=!soundOn;try{localStorage.setItem('pasada-sound',soundOn?'1':'0')}catch(e){}paintSound();if(soundOn){var a=ctx();if(a&&a.state==='suspended')a.resume();chug()}});paintSound()}
  function refresh(){fetch(src,{headers:{Accept:'application/json'},cache:'no-store'}).then(function(r){if(!r.ok)throw 0;return r.json()}).then(function(j){
     var same=j.slides.length===slides.length&&j.slides.every(function(s,k){return s.trip===slides[k].trip});slides=j.slides;
     if(same){[].forEach.call(panes.children,function(p,k){var s=slides[k],on=p.classList.contains('is-on');var np=document.createElement('div');np.innerHTML=pane(s,k);var a=np.firstChild;a.classList.toggle('is-on',on);panes.replaceChild(a,p)});show(i,0,true)}else build();
     if(stamp)stamp.textContent=T.updated+' '+new Date().toLocaleTimeString(T.locale||'en-PH', {hour:'2-digit',minute:'2-digit'});root.classList.remove('is-offline')}).catch(function(){root.classList.add('is-offline');if(stamp)stamp.textContent=T.offline})}
  build();tick();setInterval(refresh,30000);
 });
})();
