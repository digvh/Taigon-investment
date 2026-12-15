@php
    $variant = $variant ?? 'dark';
    $animate = $animate ?? true;
    $uid = $uid ?? ($variant . '-' . ($animate ? 'anim' : 'static'));
    $isDark = $variant === 'dark';
@endphp
<svg xmlns="http://www.w3.org/2000/svg"
     viewBox="0 0 460 120"
     preserveAspectRatio="xMinYMid meet"
     class="taigon-logo-svg {{ $animate ? 'taigon-logo-animated' : 'taigon-logo-static' }}"
     role="img"
     aria-label="Taigon Investments - Flexible Technology">
  <defs>
    <linearGradient id="tgn-green-{{ $uid }}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{{ $isDark ? '#34d399' : '#10b981' }}"/>
      <stop offset="55%" stop-color="{{ $isDark ? '#10b981' : '#009846' }}"/>
      <stop offset="100%" stop-color="{{ $isDark ? '#059669' : '#047857' }}"/>
    </linearGradient>
    <linearGradient id="tgn-navy-{{ $uid }}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{{ $isDark ? '#2563eb' : '#0b3d91' }}"/>
      <stop offset="60%" stop-color="{{ $isDark ? '#0f3a8a' : '#062c70' }}"/>
      <stop offset="100%" stop-color="{{ $isDark ? '#09255c' : '#00235e' }}"/>
    </linearGradient>
  </defs>

  <g transform="translate(6, 0)">
    <path class="taigon-logo-arc"
          d="M 96.4 33.55 A 45 45 0 1 0 93.44 90.11"
          fill="none"
          stroke="url(#tgn-green-{{ $uid }})"
          stroke-width="11"
          stroke-linecap="round"/>
    <g class="taigon-logo-t">
      <path d="M 25 62 C 33 46, 52 40, 74 37 C 87 35, 97 29, 102 22 C 103 33, 93 43, 76 46 C 56 50, 40 55, 25 62 Z"
            fill="url(#tgn-navy-{{ $uid }})"
            @if($isDark) stroke="#60a5fa" stroke-opacity="0.45" stroke-width="1" @endif/>
      <path d="M 52 53.5 L 68 49.5 L 68 91.5 L 52 95 Z"
            fill="url(#tgn-navy-{{ $uid }})"
            @if($isDark) stroke="#60a5fa" stroke-opacity="0.45" stroke-width="1" @endif/>
    </g>
  </g>

  <g font-family="'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif">
    <text class="taigon-word-main" x="128" y="58" font-size="44" font-weight="900" letter-spacing="1.5"
          fill="{{ $isDark ? '#f8fafc' : '#00235e' }}">TAIGON</text>
    <text class="taigon-word-sub" x="130" y="82" font-size="18.5" font-weight="700" letter-spacing="4.6"
          fill="{{ $isDark ? '#cbd5e1' : '#0b3d91' }}">INVESTMENTS</text>
    <text class="taigon-word-tag" x="131" y="102" font-size="10.8" font-weight="600" letter-spacing="3.6"
          fill="{{ $isDark ? '#34d399' : '#475569' }}">FLEXIBLE TECHNOLOGY</text>
  </g>
</svg>
