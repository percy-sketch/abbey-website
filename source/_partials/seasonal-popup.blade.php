{{-- Seasonal pop-up (see seasonalPopups in config.php). Rendered into the page only
     while in season at build time; the script below also checks the Eastern-time date
     in the visitor's browser, so it switches off on its own after 'end'. --}}
@php
  $today = (new DateTime('now', new DateTimeZone('America/New_York')))->format('Y-m-d');
  $popup = collect($page->seasonalPopups ?? [])->first(fn ($p) => $today <= $p['end']);
@endphp
@if ($popup)
<dialog data-seasonal-popup data-id="{{ $popup['id'] }}" data-start="{{ $popup['start'] }}" data-end="{{ $popup['end'] }}"
  aria-labelledby="seasonal-popup-caption"
  class="p-0 m-auto w-[min(26rem,calc(100vw-2rem))] max-h-[calc(100vh-2rem)] overflow-y-auto rounded-xl bg-[#f4eee3] shadow-2xl backdrop:bg-black/60 backdrop:backdrop-blur-[2px]">
  <div class="relative">
    <img src="{{ $page->baseUrl }}assets/images/{{ $popup['image'] }}" alt="{{ $popup['alt'] }}" class="block w-full h-auto" width="791" height="992">
    <button type="button" data-seasonal-close aria-label="Close"
      class="absolute top-3 right-3 w-9 h-9 rounded-full border-2 border-white text-white text-2xl leading-none pb-0.5 flex items-center justify-center bg-black/20 hover:bg-black/40 transition-colors">&times;</button>
  </div>
  <div class="px-6 py-4 text-center">
    <p id="seasonal-popup-caption" class="font-serif text-lg sm:text-xl text-abbey-midnight">{!! $popup['caption'] !!}</p>
    @if (!empty($popup['button']))
      <a href="{{ $page->baseUrl }}{{ ltrim($popup['url'], '/') }}" data-seasonal-go class="btn rounded-full mt-4 px-8">{{ $popup['button'] }}</a>
    @endif
  </div>
</dialog>
<script>
  (function () {
    var d = document.querySelector('[data-seasonal-popup]');
    if (!d || typeof d.showModal !== 'function') return;
    var today = new Intl.DateTimeFormat('en-CA', { timeZone: 'America/New_York' }).format(new Date());
    var key = 'abbey-popup-' + d.dataset.id;
    var seen = false;
    try { seen = localStorage.getItem(key) === 'closed'; } catch (e) {}
    if (seen || today < d.dataset.start || today > d.dataset.end) { d.remove(); return; }
    var remember = function () { try { localStorage.setItem(key, 'closed'); } catch (e) {} };
    d.addEventListener('close', remember);
    d.querySelector('[data-seasonal-close]').addEventListener('click', function () { d.close(); });
    var go = d.querySelector('[data-seasonal-go]');
    if (go) go.addEventListener('click', remember);
    d.addEventListener('click', function (e) { if (e.target === d) d.close(); });
    setTimeout(function () { d.showModal(); d.querySelector('[data-seasonal-close]').blur(); }, 1200);
  })();
</script>
@endif
