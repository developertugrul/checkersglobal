// Places Autocomplete (New API v1) via backend proxy
(function(){
  console.log('[places-v1] init script');
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  const csrf = csrfMeta ? csrfMeta.getAttribute('content') : null;
  const headers = {'Content-Type': 'application/json'};
  if (csrf) headers['X-CSRF-TOKEN'] = csrf;

  function uid() { return 'st_' + Math.random().toString(36).slice(2); }

  function makeContainer(input) {
    var c = document.createElement('div');
    c.className = 'cgn-ac-container';
    c.style.position = 'absolute';
    c.style.left = '0';
    c.style.right = '0';
    c.style.top = (input.offsetTop + input.offsetHeight + 6) + 'px';
    c.style.background = '#fff';
    c.style.border = '1px solid #e5e7eb';
    c.style.borderRadius = '8px';
    c.style.boxShadow = '0 8px 16px rgba(0,0,0,.08)';
    c.style.zIndex = '2147483646';
    c.style.maxHeight = '280px';
    c.style.overflowY = 'auto';
    c.style.display = 'none';
    if (input.parentElement) {
      input.parentElement.style.position = 'relative';
      input.parentElement.appendChild(c);
    }
    return c;
  }

  function attachAutocomplete(inputId, hiddenIds, setWire) {
    var input = document.getElementById(inputId);
    if (!input) return;
    if (input.__cgnBound) return; input.__cgnBound = true;
    var cont = makeContainer(input);
    var token = uid();
    var last = ''; var timer = null;
    console.log('[places-v1] binding', inputId);

    async function query(q) {
      try {
        var body = {
          input: q,
          languageCode: document.documentElement.lang || 'tr',
          includedRegionCodes: ['TR','US','DE','GB','FR','IT','ES','RU'],
          sessionToken: token
        };
        var resp = await fetch('/api/places/autocomplete', {
          method: 'POST', headers: headers, body: JSON.stringify(body)
        });
        console.log('[places-v1] autocomplete POST', body, resp.status);
        var j = await resp.json();
        console.log('[places-v1] autocomplete response', j);
        if (!j.ok) throw new Error(j.error || 'autocomplete failed');
        return j.suggestions || [];
      } catch (e) {
        console.error('autocomplete error', e);
        return [];
      }
    }

    async function getDetails(placeId) {
      console.log('[places-v1] details POST', placeId);
      var resp = await fetch('/api/places/details', {
        method: 'POST', headers: headers, body: JSON.stringify({ placeId: placeId, languageCode: document.documentElement.lang || 'tr', sessionToken: token })
      });
      var j = await resp.json();
      console.log('[places-v1] details response', j);
      return j;
    }

    function render(items) {
      cont.innerHTML = '';
      if (!items.length) { cont.style.display = 'none'; return; }
      items.forEach(function(it){
        var row = document.createElement('div');
        row.className = 'cgn-ac-item';
        row.style.padding = '10px 12px';
        row.style.cursor = 'pointer';
        row.style.display = 'flex';
        row.style.alignItems = 'center';
        row.innerHTML = '<span style="color:#0080FF;margin-right:8px;">\u25CF</span><span style="font-size:14px;color:#2b2f33;"></span>';
        row.querySelector('span:last-child').textContent = it.text;
        row.addEventListener('mouseenter', function(){ row.style.background = '#f8fafc'; });
        row.addEventListener('mouseleave', function(){ row.style.background = '#fff'; });
        row.addEventListener('click', async function(){
          try {
            var details = await getDetails(it.placeId);
            if (details && details.ok) {
              input.value = details.address || it.text || '';
              setWire('text', input.value);
              setWire('placeId', details.placeId || it.placeId);
              setWire('lat', details.lat);
              setWire('lng', details.lng);
              // also update hidden inputs for legacy code
              var idHid = hiddenIds.id, latHid = hiddenIds.lat, lngHid = hiddenIds.lng, txtHid = hiddenIds.text;
              var hid = function(id, val){ var el = document.getElementById(id); if (el) { el.value = (val==null?'':val); el.dispatchEvent(new Event('input')); el.dispatchEvent(new Event('change')); } };
              hid(idHid, details.placeId || it.placeId || '');
              hid(latHid, details.lat);
              hid(lngHid, details.lng);
              if (txtHid) hid(txtHid, input.value);
              input.dispatchEvent(new Event('change'));
              input.dispatchEvent(new Event('place_changed'));
            }
          } finally {
            cont.style.display = 'none';
          }
        });
        cont.appendChild(row);
      });
      cont.style.display = 'block';
    }

    input.addEventListener('input', function(){
      var v = input.value.trim();
      if (v === last) return;
      last = v;
      if (timer) clearTimeout(timer);
      if (v.length < 3) { cont.style.display = 'none'; return; }
      timer = setTimeout(async function(){
        var items = await query(v);
        render(items);
      }, 200);
    });

    input.addEventListener('keydown', function(e){
      if (e.key === 'Escape') cont.style.display = 'none';
      if (e.key === 'Enter') e.preventDefault();
    });

    document.addEventListener('click', function(e){
      if (!cont.contains(e.target) && e.target !== input) cont.style.display = 'none';
    });
  }

  // Wire adapters for Livewire $wire
  window.initPlacesV1ForWizard = function (wire) {
    console.log('[places-v1] initPlacesV1ForWizard called');
    attachAutocomplete('from-input', { id: 'from-place-id', lat: 'from-lat', lng: 'from-lng', text: 'from-text' }, function(kind, val){
      try {
        if (kind === 'text') wire.set('from', val);
        if (kind === 'placeId') wire.set('fromPlaceId', val);
        if (kind === 'lat') wire.set('fromLat', val);
        if (kind === 'lng') wire.set('fromLng', val);
      } catch (e) {}
    });
    attachAutocomplete('to-input', { id: 'to-place-id', lat: 'to-lat', lng: 'to-lng', text: 'to-text' }, function(kind, val){
      try {
        if (kind === 'text') wire.set('to', val);
        if (kind === 'placeId') wire.set('toPlaceId', val);
        if (kind === 'lat') wire.set('toLat', val);
        if (kind === 'lng') wire.set('toLng', val);
      } catch (e) {}
    });
    try { window.dispatchEvent(new Event('places-v1-ready')); } catch (e) {}
  };

  // No-Livewire variant: only updates hidden inputs (which should be wire:model bound)
  window.initPlacesV1NoWire = function () {
    console.log('[places-v1] initPlacesV1NoWire called');
    attachAutocomplete('from-input', { id: 'from-place-id', lat: 'from-lat', lng: 'from-lng', text: 'from-text' }, function(){});
    attachAutocomplete('to-input', { id: 'to-place-id', lat: 'to-lat', lng: 'to-lng', text: 'to-text' }, function(){});
    try { window.dispatchEvent(new Event('places-v1-ready')); } catch (e) {}
  };

  // Auto-init only if legacy Google binder is not declared
  document.addEventListener('DOMContentLoaded', function(){
    if (typeof window.initPlacesAutocomplete === 'function') {
      console.log('[places-v1] skipping because legacy initPlacesAutocomplete is present');
      return;
    }
    window.initPlacesV1NoWire();
  });
})();

