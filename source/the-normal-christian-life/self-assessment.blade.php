---
extends: _layouts.master
section: content
title: Where Am I? A Self-Assessment
description: The Normal Christian Life self-assessment. Twelve questions that show where you are strongest and where God may be inviting you to grow.
---

@section('content')
@php
  // Google Apps Script web app that saves results to the
  // "Normal Christian Life Self-Assessment – Responses" sheet and emails them.
  // Leave empty and the email form stays hidden (results still show on the page).
  $endpoint = 'https://script.google.com/macros/s/AKfycbyL3GSDhT-XSc5F5pan9ILsY_AfVh2sdruiDpDf8wK4fMl0DBfSVivvGW6SpX6Z1Ues/exec';

  $movements = [
    'hear'  => ['name' => 'Hear God’s Voice', 'short' => 'Hear',  'icon' => 'hear-dove.png'],
    'know'  => ['name' => 'Know Who We Are',  'short' => 'Know',  'icon' => 'know-compass.png'],
    'bless' => ['name' => 'Bless Others',     'short' => 'Bless', 'icon' => 'bless-chalice.png'],
    'grow'  => ['name' => 'Grow in Faith',    'short' => 'Grow',  'icon' => 'grow-hill.png'],
  ];
  $lines = [
    ['Know that God is real', 'hear'],
    ['Experience His love', 'know'],
    ['Receive His forgiveness, and so forgive others', 'grow'],
    ['Hear His voice and enjoy time with Him', 'hear'],
    ['Behave like a son or daughter of God', 'know'],
    ['Have confidence in what God is calling you to do', 'know'],
    ['Worship Him for who He is', 'hear'],
    ['Know your gifts and how to use them in the Body', 'know'],
    ['Allow God to heal you in mind, body, and soul', 'grow'],
    ['Be empowered by the Holy Spirit', 'grow'],
    ['Participate in the good works He prepared for you', 'bless'],
    ['Expect His reign on earth as in heaven', 'bless'],
  ];
  $img = fn ($f) => $page->baseUrl . 'assets/images/normal-christian-life/' . $f;
  $home = $page->baseUrl . 'the-normal-christian-life';
@endphp

  <div class="bg-abbey-parchment/40 border-b border-abbey-parchment">
    <div class="max-w-6xl mx-auto px-6 md:px-12 pt-12 pb-10 text-center">
      <a href="{{ $home }}" class="font-sans text-xs uppercase tracking-[0.3em] text-abbey-green hover:underline">&larr; The Normal Christian Life</a>
      <h1 class="font-serif text-5xl md:text-7xl text-abbey-midnight mt-3 leading-none">Where am I?</h1>
      <p class="font-serif text-xl md:text-2xl italic text-abbey-midnight/80 mt-4">A self-assessment</p>
    </div>
  </div>

  <section class="max-w-6xl mx-auto px-6 md:px-12 py-12">
    <p class="max-w-3xl mx-auto text-center font-serif text-lg text-abbey-midnight/85">
      Choose a number for each line, with 10 being the highest. You may also invite someone who knows you well to rate you.
      Don&rsquo;t focus on the total; notice where you are highest and where you are lowest.
    </p>

    <ol class="max-w-4xl mx-auto mt-10 divide-y divide-abbey-parchment border-y border-abbey-parchment" data-ncl-assessment>
      @foreach ($lines as $n => $line)
        <li class="py-4 grid gap-3 md:grid-cols-[1fr_auto] md:items-center" data-movement="{{ $line[1] }}">
          <div class="flex gap-3 items-baseline">
            <span class="font-serif text-abbey-sage w-6 text-right shrink-0">{{ $n + 1 }}</span>
            <span class="font-serif text-lg text-abbey-midnight">{{ $line[0] }}</span>
          </div>
          <div class="flex flex-wrap gap-1 pl-9 md:pl-0" role="radiogroup" aria-label="{{ $line[0] }}">
            @for ($v = 1; $v <= 10; $v++)
              <button type="button" role="radio" aria-checked="false" data-value="{{ $v }}"
                class="w-8 h-8 rounded-full border border-abbey-parchment font-sans text-sm text-abbey-midnight hover:border-abbey-green aria-checked:bg-abbey-green aria-checked:border-abbey-green aria-checked:text-white">{{ $v }}</button>
            @endfor
          </div>
        </li>
      @endforeach
    </ol>

    {{-- Results: appear after the first answer. "Last time" shows if this device has an earlier result. --}}
    <div class="max-w-4xl mx-auto mt-10 hidden" data-ncl-results aria-live="polite">
      <h2 class="font-serif text-3xl text-abbey-midnight text-center">Your four movements</h2>
      <p class="font-sans text-xs text-abbey-sage text-center mt-1" data-ncl-progress></p>
      <div class="grid gap-4 grid-cols-2 sm:grid-cols-4 mt-6">
        @foreach ($movements as $key => $m)
          <a href="{{ $home }}#{{ $key }}" class="rounded-xl border border-abbey-parchment p-4 text-center hover:border-abbey-green" data-result="{{ $key }}">
            <img src="{{ $img($m['icon']) }}" alt="" class="w-10 h-auto mx-auto">
            <p class="font-serif text-lg text-abbey-midnight mt-1">{{ $m['short'] }}</p>
            <p class="font-sans text-2xl text-abbey-green" data-avg>&ndash;</p>
            <p class="font-sans text-xs text-abbey-midnight/70 mt-1 hidden" data-prev></p>
          </a>
        @endforeach
      </div>
      <p class="font-serif text-lg text-abbey-midnight text-center mt-6" data-summary></p>

      {{-- Send results: shows once all twelve are answered. --}}
      <form class="hidden mt-10 rounded-2xl bg-abbey-parchment/25 border border-abbey-parchment p-6 md:p-8" data-ncl-send novalidate>
        <h3 class="font-serif text-2xl text-abbey-midnight">Email my results</h3>
        <p class="font-sans text-sm text-abbey-midnight/80 mt-1">
          We&rsquo;ll email your results to you and keep them on file. If you take this again later
          with the same email, your next results will show how you&rsquo;ve changed.
        </p>
        <div class="grid gap-4 sm:grid-cols-3 mt-5">
          <label class="block font-sans text-sm text-abbey-midnight">First name
            <input name="first" required autocomplete="given-name" class="mt-1 w-full rounded-lg border border-abbey-parchment px-3 py-2 text-base focus:border-abbey-green focus:outline-none">
          </label>
          <label class="block font-sans text-sm text-abbey-midnight">Last name
            <input name="last" required autocomplete="family-name" class="mt-1 w-full rounded-lg border border-abbey-parchment px-3 py-2 text-base focus:border-abbey-green focus:outline-none">
          </label>
          <label class="block font-sans text-sm text-abbey-midnight">Email
            <input name="email" type="email" required autocomplete="email" class="mt-1 w-full rounded-lg border border-abbey-parchment px-3 py-2 text-base focus:border-abbey-green focus:outline-none">
          </label>
        </div>
        <button type="submit" class="mt-5 bg-abbey-green text-white font-sans text-sm px-6 py-3 rounded-full hover:opacity-90 disabled:opacity-50">Send my results</button>
        <p class="font-sans text-sm mt-3" data-ncl-status></p>
      </form>
    </div>
  </section>

  <section class="border-t border-abbey-parchment bg-abbey-parchment/20">
    <div class="max-w-6xl mx-auto px-6 md:px-12 py-14 grid gap-10 md:grid-cols-2">
      <div>
        <h2 class="font-serif text-3xl text-abbey-midnight">Reflect &amp; respond</h2>
        <ol class="mt-5 space-y-3 font-serif text-lg text-abbey-midnight list-decimal pl-6">
          <li>What is God saying to you through this exercise?</li>
          <li>What might He want you to do with what you&rsquo;ve noticed?</li>
          <li>Who can help you in this process?</li>
          <li>What questions do you now have for God?</li>
        </ol>
      </div>
      <div>
        <h2 class="font-serif text-3xl text-abbey-midnight">Take your next step</h2>
        <p class="font-serif text-lg text-abbey-midnight mt-5">
          Bring your results to your small group or a member of the clergy, and talk through where you are highest and lowest.
        </p>
        <div class="flex flex-wrap gap-3 mt-6">
          <a href="{{ $home }}" class="inline-block border border-abbey-green text-abbey-green font-sans text-sm px-6 py-3 rounded-full hover:bg-abbey-green hover:text-white">Back to the four movements</a>
          <a href="{{ $page->baseUrl }}contact" class="inline-block bg-abbey-green text-white font-sans text-sm px-6 py-3 rounded-full hover:opacity-90">Get in touch</a>
        </div>
      </div>
    </div>
  </section>

  <script>
    (function () {
      var ENDPOINT = @json($endpoint);
      var NAMES = @json(array_map(fn ($m) => $m['name'], $movements));
      var KEY = 'abbey-ncl-assessments';   // past results kept on this device only
      var list = document.querySelector('[data-ncl-assessment]');
      var results = document.querySelector('[data-ncl-results]');
      var form = document.querySelector('[data-ncl-send]');
      var status = document.querySelector('[data-ncl-status]');
      var items = [].slice.call(list.querySelectorAll('li'));
      var today = new Intl.DateTimeFormat('en-CA').format(new Date());

      function load() { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; } }
      function store(h) { try { localStorage.setItem(KEY, JSON.stringify(h.slice(-20))); } catch (e) {} }
      var history = load();
      var previous = history.filter(function (r) { return r.date !== today; }).pop();   // latest from an earlier day

      list.addEventListener('click', function (e) {
        var btn = e.target.closest('button[data-value]');
        if (!btn) return;
        btn.parentElement.querySelectorAll('button').forEach(function (b) {
          b.setAttribute('aria-checked', b === btn ? 'true' : 'false');
        });
        btn.closest('li').dataset.score = btn.dataset.value;
        update();
      });

      function scores() { return items.map(function (li) { return li.dataset.score ? Number(li.dataset.score) : null; }); }
      function averages(s) {
        var sum = {}, n = {};
        items.forEach(function (li, i) {
          if (s[i] == null) return;
          var m = li.dataset.movement; sum[m] = (sum[m] || 0) + s[i]; n[m] = (n[m] || 0) + 1;
        });
        var out = {}; Object.keys(sum).forEach(function (m) { out[m] = sum[m] / n[m]; }); return out;
      }
      function nice(d) { return new Date(d + 'T12:00:00').toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }); }

      function update() {
        var s = scores(), avg = averages(s), answered = s.filter(function (v) { return v != null; }).length;
        results.classList.remove('hidden');
        document.querySelector('[data-ncl-progress]').textContent = answered < s.length ? answered + ' of ' + s.length + ' answered' : '';

        Object.keys(NAMES).forEach(function (m) {
          var card = results.querySelector('[data-result="' + m + '"]');
          card.querySelector('[data-avg]').textContent = avg[m] != null ? avg[m].toFixed(1) : '–';
          card.classList.remove('border-abbey-green', 'bg-abbey-green/5', 'border-abbey-gold', 'bg-abbey-gold/10');
          var p = card.querySelector('[data-prev]');
          if (previous && previous.avg[m] != null) {
            var diff = avg[m] != null ? avg[m] - previous.avg[m] : null;
            p.textContent = 'Last time ' + previous.avg[m].toFixed(1) +
              (diff == null || Math.abs(diff) < 0.05 ? '' : (diff > 0 ? '  ▲ ' : '  ▼ ') + Math.abs(diff).toFixed(1));
            p.classList.remove('hidden');
          }
        });

        var ranked = Object.keys(avg).sort(function (a, b) { return avg[b] - avg[a]; });
        var summary = results.querySelector('[data-summary]');
        summary.innerHTML = previous ? '<span class="block font-sans text-xs text-abbey-sage mb-2">Compared with your results from ' + nice(previous.date) + ' on this device</span>' : '';
        if (ranked.length > 1) {
          var hi = ranked[0], lo = ranked[ranked.length - 1];
          results.querySelector('[data-result="' + hi + '"]').classList.add('border-abbey-green', 'bg-abbey-green/5');
          if (avg[lo] < avg[hi]) results.querySelector('[data-result="' + lo + '"]').classList.add('border-abbey-gold', 'bg-abbey-gold/10');
          summary.innerHTML += 'Strongest right now: <strong>' + NAMES[hi] + '</strong>.' +
            (avg[lo] < avg[hi] ? ' Where God may be inviting you to grow: <strong>' + NAMES[lo] + '</strong>.' : '');
        }

        if (answered === s.length) {
          if (ENDPOINT) form.classList.remove('hidden');   // the email form appears once sending is switched on
          // Keep today's result on this device for next time (one per day).
          history = history.filter(function (r) { return r.date !== today; });
          history.push({ date: today, scores: s, avg: avg });
          store(history);
        }
      }

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var f = form.elements;
        if (!f.first.value.trim() || !f.last.value.trim() || !f.email.checkValidity()) {
          status.textContent = 'Please fill in your first name, last name and a valid email.';
          status.className = 'font-sans text-sm mt-3 text-abbey-red';
          return;
        }
        var s = scores(), avg = averages(s), ranked = Object.keys(avg).sort(function (a, b) { return avg[b] - avg[a]; });
        if (!ENDPOINT) {
          status.textContent = 'Preview mode: sending isn’t switched on yet, so nothing was sent.';
          status.className = 'font-sans text-sm mt-3 text-abbey-midnight/80';
          return;
        }
        form.querySelector('button').disabled = true;
        status.textContent = 'Sending…'; status.className = 'font-sans text-sm mt-3 text-abbey-midnight/80';
        fetch(ENDPOINT, {
          method: 'POST', mode: 'no-cors', headers: { 'Content-Type': 'text/plain;charset=utf-8' },
          body: JSON.stringify({ first: f.first.value.trim(), last: f.last.value.trim(), email: f.email.value.trim(), scores: s,
                                 strongest: NAMES[ranked[0]], growth: NAMES[ranked[ranked.length - 1]] })
        }).then(function () {
          status.textContent = 'Sent. Check your inbox for your results. Thank you!';
          status.className = 'font-sans text-sm mt-3 text-abbey-green';
        }).catch(function () {
          form.querySelector('button').disabled = false;
          status.textContent = 'Something went wrong sending your results. Please try again.';
          status.className = 'font-sans text-sm mt-3 text-abbey-red';
        });
      });

      // Show last time's numbers before they start, if this device has them.
      if (previous) update();
    })();
  </script>
@endsection
