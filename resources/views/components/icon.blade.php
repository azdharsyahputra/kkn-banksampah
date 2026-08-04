@props(['name'])

<svg {{ $attributes->merge(['class' => 'size-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('dashboard') <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/> @break
        @case('recycle') <path d="m7.4 7.4 2-3.4 2 3.4M9.4 4a7 7 0 0 1 6.7 2.9l1.2 2"/><path d="m17.1 8.2 3.9.1-1.8 3.5M21 8.3a7 7 0 0 1-1 7.2l-1.2 1.8"/><path d="m16.2 17.8-2 3.4-2-3.4m2 3.4a7 7 0 0 1-6.6-3.1l-1.2-2"/><path d="m6.7 16.9-3.9-.1 1.8-3.5M2.8 16.8A7 7 0 0 1 4 9.6l1.2-1.7"/> @break
        @case('users') <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/> @break
        @case('card') <rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h2"/> @break
        @case('wallet') <path d="M20 7V5a2 2 0 0 0-2-2H5a3 3 0 0 0 0 6h15v10a2 2 0 0 1-2 2H5a3 3 0 0 1-3-3V6"/><path d="M16 13h4"/> @break
        @case('history') <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/> @break
        @case('bell') <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M13.7 21a2 2 0 0 1-3.4 0"/> @break
        @case('user-cog') <circle cx="9" cy="7" r="4"/><path d="M3 21v-2a6 6 0 0 1 9-5.2M19 16v6M22 19h-6"/> @break
        @case('settings') <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6v.2h-4V21a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 0 0 .3-1.9A1.7 1.7 0 0 0 3 14H2.8v-4H3a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1a1.7 1.7 0 0 0 1.9.3A1.7 1.7 0 0 0 10 3V2.8h4V3a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1h.2v4H21a1.7 1.7 0 0 0-1.6 1Z"/> @break
        @case('bank') <path d="m3 10 9-6 9 6M5 10v8M9 10v8M15 10v8M19 10v8M3 18h18M2 21h20"/> @break
        @case('receipt') <path d="M6 2v20l3-2 3 2 3-2 3 2V2l-3 2-3-2-3 2-3-2Z"/><path d="M9 9h6M9 13h6"/> @break
        @case('search') <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/> @break
        @case('help') <circle cx="12" cy="12" r="9"/><path d="M9.7 9a2.5 2.5 0 1 1 3.5 2.3c-.8.4-1.2.8-1.2 1.7M12 17h.01"/> @break
        @case('chevrons') <path d="m7 9 5-5 5 5M17 15l-5 5-5-5"/> @break
        @case('chevron-down') <path d="m6 9 6 6 6-6"/> @break
        @case('calendar') <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/> @break
        @case('plus') <path d="M12 5v14M5 12h14"/> @break
        @case('menu') <path d="M4 6h16M4 12h16M4 18h16"/> @break
        @case('close') <path d="m6 6 12 12M18 6 6 18"/> @break
        @case('user-search') <circle cx="9" cy="8" r="3"/><path d="M3 19a6 6 0 0 1 12 0M16 16l4 4M18 14a3 3 0 1 1 0-6"/> @break
        @case('user') <circle cx="12" cy="8" r="3.5"/><path d="M5 21a7 7 0 0 1 14 0"/> @break
        @case('qr') <path d="M4 4h5v5H4zM15 4h5v5h-5zM4 15h5v5H4zM15 15h2M20 15v5M15 20h2M12 12h2v2h-2zM18 11h2"/> @break
        @case('basket') <path d="M4 10h16l-1.5 10h-13L4 10Z"/><path d="m8 10 4-6 4 6M9 14h.01M15 14h.01"/> @break
        @case('circle-plus') <circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/> @break
        @case('circle-check') <circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/> @break
        @case('leaf') <path d="M20.5 3.5C13 3.8 6.1 6.3 4.3 11.3c-1.2 3.4.8 6.5 4.5 6.5 4.6 0 8.5-5.8 9.7-10.5"/><path d="M3.5 21c2.6-4.2 5.8-6.8 10.3-8.8"/> @break
        @case('mail') <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/> @break
        @case('lock') <rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 15v2"/> @break
        @case('eye') <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/> @break
        @case('arrow-right') <path d="M5 12h14M13 6l6 6-6 6"/> @break
        @case('user-plus') <path d="M15 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8" cy="7" r="4"/><path d="M19 8v6M16 11h6"/> @break
        @case('map-pin') <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/> @break
        @case('download') <path d="M12 3v12M7 10l5 5 5-5M4 21h16"/> @break
        @case('printer') <path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v7H6z"/> @break
        @case('more-horizontal') <circle cx="5" cy="12" r="1" fill="currentColor"/><circle cx="12" cy="12" r="1" fill="currentColor"/><circle cx="19" cy="12" r="1" fill="currentColor"/> @break
        @case('refresh') <path d="M20 11a8 8 0 0 0-14-5L4 8M4 4v4h4M4 13a8 8 0 0 0 14 5l2-2M20 20v-4h-4"/> @break
        @case('info') <circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/> @break
        @case('lightbulb') <path d="M9 18h6M10 22h4M8.5 14.5A6 6 0 1 1 16 14c-.8.7-1 1.5-1 2H9c0-.6-.2-1-.5-1.5Z"/> @break
        @case('edit') <path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/> @break
        @case('trash') <path d="M4 7h16M10 11v6M14 11v6M6 7l1 14h10l1-14M9 7V4h6v3"/> @break
        @case('trending-up') <path d="m3 17 6-6 4 4 8-8M16 7h5v5"/> @break
        @case('trending-down') <path d="m3 7 6 6 4-4 8 8M16 17h5v-5"/> @break
        @case('chart') <path d="M4 19V5M4 19h17M8 16v-4M12 16V8M16 16v-6M20 16v-3"/> @break
        @case('shield') <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/> @break
        @case('activity') <path d="M3 12h4l2-6 4 12 2-6h6"/> @break
        @case('save') <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/> @break
        @case('building') <path d="M3 21h18M5 21V5l7-3 7 3v16M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"/> @break
    @endswitch
</svg>
