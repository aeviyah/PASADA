<x-filament-panels::page>
  <div class="psd-glass-card driver-scan-panel" x-data="{ online: navigator.onLine }" x-init="window.addEventListener('online', () => online = true); window.addEventListener('offline', () => online = false)">
    <p><span class="psd-status" x-text="online ? 'Online' : 'Offline'" role="status"></span></p>
    <p>When disconnected, use the <a href="{{ route('driver.offline') }}">Driver Offline Operations</a> page. It keeps the assigned manifest and queues actions for later sync.</p>
    <label for="tripId">Trip</label>
    <select id="tripId" wire:model.live="tripId" class="psd-select" style="width:100%;min-height:48px" required aria-required="true">
      <option value="">Select trip…</option>
      @foreach($this->getTrips() as $trip)<option value="{{ $trip->id }}">{{ $trip->reference }} · {{ $trip->route->name }}</option>@endforeach
    </select>
    @error('tripId')<p class="pz-field-error" role="alert">{{ $message }}</p>@enderror
    <label for="stationId">Station where rider boards / alights</label>
    <select id="stationId" wire:model="stationId" class="psd-select" style="width:100%;min-height:48px" required aria-required="true">
      <option value="">Select station…</option>
      @foreach($this->getStations() as $station)<option value="{{ $station->id }}">{{ $station->name }}</option>@endforeach
    </select>
    @error('stationId')<p class="pz-field-error" role="alert">{{ $message }}</p>@enderror
    <div id="qr-reader" style="max-width:360px;margin:1rem auto"></div>
    <label for="pz-token">QR token or TKT- reference</label>
    <input class="driver-scan-token" type="text" wire:model="token" id="pz-token" placeholder="Scan or type ticket reference" autocomplete="off" maxlength="100" required aria-required="true">
    @error('token')<p class="pz-field-error" role="alert">{{ $message }}</p>@enderror
    <div class="driver-scan-actions">
      <button class="btn primary" style="flex:1;min-height:56px" wire:click="process('board')">Board rider</button>
      <button class="btn" style="flex:1;min-height:56px" wire:click="process('alight')">Alight rider</button>
    </div>
    <small>Camera scanning uses the bundled html5-qrcode library when supported. Manual entry remains available.</small>
  </div>
  <script>
    (function(){ var s=document.createElement('script'); s.src='/js/html5-qrcode.min.js'; s.onload=function(){ try{ var q=new Html5QrcodeScanner('qr-reader',{fps:10,qrbox:220}); q.render(function(t){ var input=document.getElementById('pz-token'); input.value=t; input.dispatchEvent(new Event('input',{bubbles:true})); }); }catch(e){} }; document.head.appendChild(s); })();
  </script>
</x-filament-panels::page>
