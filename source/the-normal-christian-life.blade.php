---
extends: _layouts.master
section: content
title: The Normal Christian Life
description: Normative Christianity — the rhythm of a faithful Christian life. Hear God's voice, know who we are, bless others, grow in faith.
noindex: true
---

@section('content')
@php
  // ------------------------------------------------------------------------
  // The Normal Christian Life (Normative Christianity)
  // Content comes from the Normative Christianity handout and walkthrough deck.
  //
  // To connect a new teaching to a movement, add it to that movement's
  // 'resources' list below. Each resource is one of:
  //   ['type' => 'video', 'title' => '…', 'youtube' => 'VIDEO_ID', 'blurb' => '…']
  //   ['type' => 'link',  'title' => '…', 'url' => '/page-or-https-link', 'blurb' => '…', 'cta' => 'Button text']
  // The first resource in each list is shown large; the rest show as smaller cards.
  // ------------------------------------------------------------------------
  $featuredVideo = ['id' => 'i0WzJ2gr6ec', 'title' => 'The Normal Christian Life'];

  $esv = fn ($ref) => 'https://www.biblegateway.com/passage/?search=' . rawurlencode($ref) . '&version=ESV';

  $movements = [
    [
      'key' => 'hear', 'numeral' => 'I', 'short' => 'Hear', 'title' => 'Hear God’s Voice',
      'icon' => 'hear-dove.png', 'iconAlt' => 'Dove',
      'lead' => 'We have an ongoing yearning to hear the voice of God through:',
      'points' => [
        ['Prayer', 'in its many forms'],
        ['Scripture', 'as revelatory'],
        ['Circumstances', 'trusting in His providence'],
        ['The Body of Christ', 'our Christian community'],
        ['Worship', 'individual, corporate, and sacramental, as we abide in His presence'],
      ],
      'verse' => 'My sheep hear my voice, and I know them, and they follow me.', 'ref' => 'John 10:27',
      'resources' => [
        ['type' => 'video', 'title' => 'Going Deeper: Inductive Bible Study', 'youtube' => '9suapud4WOw',
         'blurb' => 'Three questions that let Scripture speak for itself: What does it say? What does it mean? What does it mean for me?'],
      ],
    ],
    [
      'key' => 'know', 'numeral' => 'II', 'short' => 'Know', 'title' => 'Know Who We Are',
      'icon' => 'know-compass.png', 'iconAlt' => 'Compass',
      'lead' => 'As He speaks to us, we know who we are in Christ:',
      'points' => [
        ['Our identity', 'we are adopted sons and daughters of God'],
        ['Our gifts', 'we know and steward all our gifts from God: natural, spiritual, and learned'],
        ['Our story', 'we understand our personalities and the values and purposes God has placed in us, shaped through the story of our lives'],
        ['Our team', 'we team up with the Body of Christ to do the work God has prepared for us'],
      ],
      'verse' => 'See what kind of love the Father has given to us, that we should be called children of God; and so we are.', 'ref' => '1 John 3:1',
      'resources' => [
        ['type' => 'link', 'title' => 'Knowing Your Place in the Body', 'url' => '/knowing-your-place/',
         'youtube' => 'J4lyMYf3DQ4', 'videoTitle' => 'Building the Body',
         'blurb' => 'Discover your personality, your Spiritual Lens (Romans 12) and your Spiritual Location (Ephesians 4), and see where you fit in the Body of Christ. Take the online assessment and get your results right away.',
         'cta' => 'Take the assessment'],
      ],
    ],
    [
      'key' => 'bless', 'numeral' => 'III', 'short' => 'Bless', 'title' => 'Bless Others',
      'icon' => 'bless-chalice.png', 'iconAlt' => 'Chalice',
      'lead' => 'Because of whose we are and the grace we have received, we bless others. This is our ministry as the priesthood of all believers:',
      'points' => [
        ['The gospel in word and deed', 'we present the gospel in words (testimony) and deeds (good works)'],
        ['Words and service', 'we bless people with our words and service, regularly'],
        ['Prayer for healing', 'we pray for health and healing for all people'],
        ['Hope in suffering', 'we embrace suffering with an eternal perspective, and help others do the same'],
        ['Invitation', 'we invite others into this way of life. This is discipleship.'],
      ],
      'verse' => 'But you are a chosen race, a royal priesthood, a holy nation, a people for his own possession.', 'ref' => '1 Peter 2:9',
      'resources' => [
        ['type' => 'video', 'title' => 'Engaging Discipleship', 'youtube' => 'cY1FO1ZEAds',
         'blurb' => 'Nobody learns to drive from the manual alone. The five building blocks of inviting others into discipleship: Intention, Incarnation, Inspiration, Invocation and Invitation.'],
      ],
    ],
    [
      'key' => 'grow', 'numeral' => 'IV', 'short' => 'Grow', 'title' => 'Grow in Faith',
      'icon' => 'grow-hill.png', 'iconAlt' => 'Three crosses on a hill',
      'lead' => 'As we minister and serve, we keep growing, embracing habits and rhythms of:',
      'points' => [
        ['Repentance and reconciliation', 'repenting of sins known and hidden, receiving God’s forgiveness, and reconciling wherever possible'],
        ['Truth', 'identifying the lies we believe from the pain of our past'],
        ['Healing', 'seeking healing of mind, body, and soul'],
        ['Rest', 'keeping Sabbath, remembering our strength comes from the Lord'],
        ['Spiritual authority', 'growing in authority to overcome all that sets itself against God and His will'],
      ],
      'verse' => 'But grow in the grace and knowledge of our Lord and Savior Jesus Christ.', 'ref' => '2 Peter 3:18',
      'resources' => [
        ['type' => 'video', 'title' => 'Steward Your Time: 5–95', 'youtube' => 'yQWtH9allWQ',
         'blurb' => 'Of roughly 100 waking hours a week, give at least five to worship, small group and time with God.'],
      ],
    ],
  ];


  $img = fn ($f) => $page->baseUrl . 'assets/images/normal-christian-life/' . $f;
  $href = fn ($u) => str_starts_with($u, 'http') ? $u : $page->baseUrl . ltrim($u, '/');
@endphp

  {{-- ============================== HERO + CYCLE GRAPHIC ============================== --}}
  <div class="bg-abbey-parchment/40 border-b border-abbey-parchment">
    <div class="max-w-6xl mx-auto px-6 md:px-12 pt-14 pb-12 text-center">
      <p class="font-sans text-xs uppercase tracking-[0.3em] text-abbey-green">The Normal Christian Life</p>
      <h1 class="font-serif text-5xl md:text-7xl text-abbey-midnight mt-3 leading-none">Normative Christianity</h1>
      <p class="font-serif text-xl md:text-2xl italic text-abbey-midnight/80 mt-4">The Rhythm of a Faithful Christian Life</p>

      {{-- The cycle: four movements around The Abbey logomark. Each icon jumps to its movement. --}}
      <nav aria-label="The four movements" class="relative mx-auto mt-10 w-full max-w-[460px] aspect-square">
        <svg viewBox="0 0 400 400" class="absolute inset-0 w-full h-full" aria-hidden="true">
          <defs>
            <marker id="ncl-arrow" viewBox="0 0 10 10" refX="6" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse">
              <path d="M0,0 L10,5 L0,10 z" fill="#8b9576"/>
            </marker>
          </defs>
          {{-- Four clockwise arcs between the movements (radius 140, gaps around each icon). --}}
          <g fill="none" stroke="#8b9576" stroke-width="2" stroke-dasharray="5 6" marker-end="url(#ncl-arrow)">
            <path d="M 259.2 73.1 A 140 140 0 0 1 326.9 140.8"/>
            <path d="M 304.0 293.7 A 140 140 0 0 1 256.9 327.9"/>
            <path d="M 143.1 327.9 A 140 140 0 0 1 96.0 293.7"/>
            <path d="M 73.1 140.8 A 140 140 0 0 1 140.8 73.1"/>
          </g>
        </svg>

        <img src="{{ $page->baseUrl }}assets/images/abbey-logomark.png" alt="The Abbey"
             class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[24%] h-auto">

        @php
          // Positions around the circle: top, right, bottom, left.
          $spots = [
            'hear'  => 'left-1/2 top-[15%] -translate-x-1/2 -translate-y-1/2',
            'know'  => 'left-[85%] top-1/2 -translate-x-1/2 -translate-y-1/2',
            'bless' => 'left-1/2 top-[85%] -translate-x-1/2 -translate-y-1/2',
            'grow'  => 'left-[15%] top-1/2 -translate-x-1/2 -translate-y-1/2',
          ];
        @endphp
        @foreach ($movements as $m)
          <a href="#{{ $m['key'] }}" class="group absolute {{ $spots[$m['key']] }} flex flex-col items-center w-[26%]">
            <span class="flex items-center justify-center w-full aspect-square rounded-full bg-white border-2 border-abbey-green/70 shadow-sm group-hover:border-abbey-green group-hover:shadow-md group-focus-visible:ring-4 group-focus-visible:ring-abbey-gold transition">
              <img src="{{ $img($m['icon']) }}" alt="" class="w-[68%] h-auto">
            </span>
            <span class="font-serif text-base md:text-lg text-abbey-midnight mt-1 whitespace-nowrap group-hover:text-abbey-green">
              {{ $m['numeral'] }} &middot; {{ $m['short'] }}
            </span>
          </a>
        @endforeach
      </nav>
    </div>
  </div>

  {{-- ============================== INTRO + FEATURED VIDEO ============================== --}}
  <div class="max-w-6xl mx-auto px-6 md:px-12 py-14">
    <div class="max-w-3xl mx-auto text-center">
      <p class="font-serif text-xl md:text-2xl leading-relaxed text-abbey-midnight">
        The Normal Christian Life is not an advanced spirituality for monks and mystics.
        It is the ordinary, extraordinary life available to every follower of Jesus.
      </p>
      <p class="font-serif text-lg leading-relaxed text-abbey-midnight/85 mt-5">
        It moves through four continual movements: hearing God, knowing who we are in Him, blessing others,
        and growing in grace. These are not steps we finish but a cycle we repeat, daily and across a lifetime,
        together as the Body of Christ.
      </p>
    </div>

    <div class="max-w-4xl mx-auto mt-12">
      <div class="aspect-video shadow-lg rounded-2xl overflow-hidden bg-abbey-midnight">
        <iframe class="w-full h-full"
          src="https://www.youtube-nocookie.com/embed/{{ $featuredVideo['id'] }}?rel=0"
          title="{{ $featuredVideo['title'] }}" loading="lazy" frameborder="0"
          allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
      </div>
      <p class="font-sans text-xs uppercase tracking-wide text-abbey-sage text-center mt-3">Watch: The Normal Christian Life in two minutes</p>
    </div>

    <div class="flex flex-wrap justify-center gap-3 mt-10">
      <a href="{{ $page->baseUrl }}the-normal-christian-life/self-assessment" class="inline-block bg-abbey-green text-white font-sans text-sm px-6 py-3 rounded-full hover:opacity-90">Where am I? Take the self-assessment</a>
      <a href="{{ $page->baseUrl }}assets/downloads/Normative-Christianity-Handout.pdf" target="_blank" rel="noopener"
         class="inline-block border border-abbey-green text-abbey-green font-sans text-sm px-6 py-3 rounded-full hover:bg-abbey-green hover:text-white">Download the handout (PDF)</a>
    </div>
  </div>

  {{-- ============================== THE FOUR MOVEMENTS ============================== --}}
  @foreach ($movements as $i => $m)
    <section id="{{ $m['key'] }}" class="scroll-mt-24 border-t border-abbey-parchment {{ $i % 2 ? 'bg-white' : 'bg-abbey-parchment/20' }}">
      <div class="max-w-6xl mx-auto px-6 md:px-12 py-14 grid gap-10 lg:grid-cols-[1fr_1.1fr] items-start">

        {{-- Left: the movement itself --}}
        <div>
          <div class="flex items-center gap-5">
            <span class="flex items-center justify-center w-20 h-20 shrink-0 rounded-full bg-white border-2 border-abbey-green/70">
              <img src="{{ $img($m['icon']) }}" alt="{{ $m['iconAlt'] }}" class="w-14 h-auto">
            </span>
            <div>
              <p class="font-sans text-xs uppercase tracking-[0.3em] text-abbey-green">Movement {{ $m['numeral'] }}</p>
              <h2 class="font-serif text-4xl md:text-5xl text-abbey-midnight leading-tight">{{ $m['title'] }}</h2>
            </div>
          </div>

          <p class="font-serif text-lg italic text-abbey-midnight/85 mt-6">{{ $m['lead'] }}</p>
          <ul class="mt-4 space-y-3">
            @foreach ($m['points'] as $pt)
              <li class="flex gap-3 font-serif text-lg leading-snug text-abbey-midnight">
                <span class="mt-2 h-2 w-2 shrink-0 rotate-45 bg-abbey-green" aria-hidden="true"></span>
                <span><strong class="font-semibold">{{ $pt[0] }}</strong>: {{ $pt[1] }}</span>
              </li>
            @endforeach
          </ul>

          <blockquote class="mt-8 border-l-4 border-abbey-sage pl-5">
            <p class="font-serif text-xl italic leading-snug text-abbey-midnight">&ldquo;{{ $m['verse'] }}&rdquo;</p>
            <a href="{{ $esv($m['ref']) }}" target="_blank" rel="noopener" class="inline-block font-sans text-xs uppercase tracking-wide text-abbey-green mt-2 hover:underline">{{ $m['ref'] }} (ESV)</a>
          </blockquote>
        </div>

        {{-- Right: teachings and tools connected to this movement --}}
        <div>
          <p class="font-sans text-xs uppercase tracking-[0.3em] text-abbey-sage mb-3">Go deeper</p>
          @foreach ($m['resources'] as $r => $res)
            @if ($r === 0)
              @if ($res['type'] === 'video')
                <div class="bg-white rounded-2xl shadow-md border border-abbey-parchment/60 overflow-hidden">
                  <div class="aspect-video bg-abbey-midnight">
                    <iframe class="w-full h-full" src="https://www.youtube-nocookie.com/embed/{{ $res['youtube'] }}?rel=0"
                      title="{{ $res['title'] }}" loading="lazy" frameborder="0"
                      allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                  </div>
                  <div class="p-6">
                    <h3 class="font-serif text-2xl text-abbey-midnight">{{ $res['title'] }}</h3>
                    <p class="font-sans text-sm text-abbey-midnight/80 mt-2">{{ $res['blurb'] }}</p>
                  </div>
                </div>
              @else
                {{-- Link card. With a 'youtube' ID it shows that video on top, and the button sits under it. --}}
                <div class="bg-abbey-midnight text-white rounded-2xl shadow-md overflow-hidden">
                  @if (!empty($res['youtube']))
                    <div class="aspect-video bg-black">
                      <iframe class="w-full h-full" src="https://www.youtube-nocookie.com/embed/{{ $res['youtube'] }}?rel=0"
                        title="{{ $res['videoTitle'] ?? $res['title'] }}" loading="lazy" frameborder="0"
                        allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                  @endif
                  <div class="p-8">
                    <h3 class="font-serif text-3xl !text-white">{{ $res['title'] }}</h3>
                    <p class="font-sans text-sm text-white/85 mt-3 leading-relaxed">{{ $res['blurb'] }}</p>
                    <a href="{{ $href($res['url']) }}" class="inline-block mt-6 bg-white text-abbey-midnight font-sans text-sm px-5 py-2.5 rounded-full hover:bg-abbey-parchment">{{ $res['cta'] ?? 'Open' }} &rarr;</a>
                  </div>
                </div>
              @endif
            @else
              @php $url = $res['type'] === 'video' ? 'https://www.youtube.com/watch?v=' . $res['youtube'] : $href($res['url']); @endphp
              <a href="{{ $url }}" @if ($res['type'] === 'video') target="_blank" rel="noopener" @endif
                 class="group mt-4 flex items-center gap-4 bg-white rounded-xl border border-abbey-parchment p-4 hover:border-abbey-green transition">
                @if ($res['type'] === 'video')
                  <span class="relative w-32 shrink-0 aspect-video rounded-md overflow-hidden bg-abbey-midnight">
                    <img src="https://i.ytimg.com/vi/{{ $res['youtube'] }}/mqdefault.jpg" alt="" loading="lazy" class="w-full h-full object-cover">
                    <span class="absolute inset-0 flex items-center justify-center" aria-hidden="true">
                      <span class="w-8 h-8 rounded-full bg-white/90 flex items-center justify-center text-abbey-green text-xs">&#9654;</span>
                    </span>
                  </span>
                @endif
                <span>
                  <span class="block font-serif text-lg text-abbey-midnight group-hover:text-abbey-green">{{ $res['title'] }}</span>
                  <span class="block font-sans text-sm text-abbey-midnight/75">{{ $res['blurb'] }}</span>
                </span>
              </a>
            @endif
          @endforeach
        </div>
      </div>
    </section>
  @endforeach

  {{-- ============================== THE RHYTHM ============================== --}}
  <div class="bg-abbey-midnight text-white">
    <div class="max-w-4xl mx-auto px-6 md:px-12 py-14 text-center">
      <p class="font-sans text-xs uppercase tracking-[0.3em] text-abbey-parchment">Four movements, one rhythm</p>
      <p class="font-serif text-2xl md:text-3xl leading-snug mt-4">
        Hear &rarr; Know &rarr; Bless &rarr; Grow &rarr; and back to hearing.
      </p>
      <p class="font-serif text-lg text-white/80 mt-4">Not steps we finish, but a rhythm we return to, daily and across a lifetime.</p>
    </div>
  </div>

  {{-- ============================== SELF-ASSESSMENT CTA ============================== --}}
  <section class="max-w-6xl mx-auto px-6 md:px-12 pt-16">
    <div class="rounded-2xl border border-abbey-parchment bg-abbey-parchment/25 p-8 md:p-12 text-center">
      <p class="font-sans text-xs uppercase tracking-[0.3em] text-abbey-green">Walking it out</p>
      <h2 class="font-serif text-4xl md:text-5xl text-abbey-midnight mt-2">Where am I in the rhythm?</h2>
      <p class="font-serif text-lg text-abbey-midnight/85 mt-4 max-w-2xl mx-auto">
        Twelve short questions show where you are strongest and where God may be inviting you to grow.
        It takes about three minutes, and you can have your results emailed to you.
      </p>
      <a href="{{ $page->baseUrl }}the-normal-christian-life/self-assessment" class="inline-block mt-7 bg-abbey-green text-white font-sans text-sm px-7 py-3 rounded-full hover:opacity-90">Take the self-assessment</a>
    </div>
  </section>

  {{-- ============================== CLOSING ============================== --}}
  <div class="max-w-4xl mx-auto px-6 md:px-12 py-16 text-center">
    <p class="font-serif text-2xl md:text-3xl italic leading-snug text-abbey-midnight">
      &ldquo;We do not simply attend church. We are the Church: adopted, gifted, sent, and sustained by the God who speaks.&rdquo;
    </p>
    <p class="font-sans text-sm text-abbey-midnight/80 mt-8 mb-6">Want to talk about where you are in the rhythm? We&rsquo;d love to help you find your next step.</p>
    <div class="flex flex-wrap justify-center gap-3">
      <a href="{{ $page->baseUrl }}the-map" class="inline-block border border-abbey-green text-abbey-green font-sans text-sm px-6 py-3 rounded-full hover:bg-abbey-green hover:text-white">See The Map</a>
      <a href="{{ $page->baseUrl }}contact" class="inline-block bg-abbey-green text-white font-sans text-sm px-6 py-3 rounded-full hover:opacity-90">Get in touch</a>
    </div>
  </div>

@endsection
