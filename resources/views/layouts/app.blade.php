<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- SEO -->
  <title>@yield('title', 'LocalMistry | Hire Experts & Get Your Job Done')</title>
  <meta name="description" content="@yield('description', 'LocalMistry connects you with verified home service experts — electricians, plumbers, cleaners, salon professionals and more.')" />
  <meta name="robots" content="index, follow" />

  <!-- Open Graph -->
  <meta property="og:title" content="@yield('title', 'LocalMistry | Hire Experts & Get Your Job Done')" />
  <meta property="og:type" content="website" />
  <meta property="og:image" content="{{ asset('images/hero.jpeg') }}" />

  <!-- Favicons -->
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}" />
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}" />
  <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            navy: { DEFAULT: '#0a1f5c', dark: '#061244', light: '#1a3a8f' },
            gold: { DEFAULT: '#f5a623', light: '#fbbf24', dark: '#d97706' },
            sky:  '#e8f0fe',
          },
          fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
        }
      }
    };
  </script>

  <style>
    :focus-visible { outline: 3px solid #f5a623; outline-offset: 3px; }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-thumb { background: #f5a623; border-radius: 99px; }
    .card-hover { transition: transform .28s ease, box-shadow .28s ease; }
    .card-hover:hover { transform: translateY(-5px); box-shadow: 0 16px 40px rgba(10,31,92,.14); }
    .wave-bottom { position: relative; }
    .wave-bottom::after {
      content: '';
      position: absolute;
      bottom: -1px; left: 0;
      width: 100%; height: 60px;
      background: url("data:image/svg+xml,%3Csvg viewBox='0 0 1440 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z' fill='%23ffffff'/%3E%3C/svg%3E") no-repeat bottom;
      background-size: cover;
      pointer-events: none;
    }
    .step-line { background: repeating-linear-gradient(90deg,#f5a623 0 10px,transparent 10px 18px); }
    .star { color: #f5a623; }
    @keyframes floatY  { 0%,100%{transform:translateY(0px) rotate(0deg)}  50%{transform:translateY(-14px) rotate(8deg)} }
    @keyframes floatY2 { 0%,100%{transform:translateY(0px) rotate(0deg)}  50%{transform:translateY(-18px) rotate(-10deg)} }
    @keyframes spinSlow { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }
    @keyframes pulseFade { 0%,100%{opacity:.55;transform:scale(1)} 50%{opacity:.9;transform:scale(1.12)} }
    .float-1 { animation: floatY  4.2s ease-in-out infinite; }
    .float-2 { animation: floatY2 5.8s ease-in-out infinite 1.1s; }
    .spin-slow { animation: spinSlow 12s linear infinite; }
    .pulse-fade { animation: pulseFade 3.5s ease-in-out infinite; }
    @media (prefers-reduced-motion:reduce) { *,*::before,*::after { animation-duration:.01ms !important; transition-duration:.01ms !important; } }
    @yields('styles')
  </style>

  @yield('head')
</head>

<body class="bg-white text-slate-800 font-sans antialiased dark:bg-slate-950 dark:text-slate-100">

  <!-- Dark-mode init (before render to prevent flash) -->
  <script>
    (function(){
      var saved = localStorage.getItem('theme');
      if(saved==='dark'||(!saved&&window.matchMedia('(prefers-color-scheme:dark)').matches)){
        document.documentElement.classList.add('dark');
      }
    }());
  </script>

  <!-- Skip link -->
  <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[200]
                          focus:rounded-lg focus:bg-navy focus:px-4 focus:py-2 focus:text-sm
                          focus:font-semibold focus:text-white">Skip to content</a>

  <!-- ═══ NAVBAR ═══ -->
  @php $route = request()->route()->getName(); @endphp
  <header class="sticky top-0 z-50 bg-navy shadow-lg">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8"
         aria-label="Primary navigation">

      <!-- Logo -->
      <a href="{{ route('home') }}" class="flex items-center gap-2" aria-label="LocalMistry home">
        <img src="{{ asset('images/logo-60x60.png') }}" alt="LocalMistry logo"
             class="h-9 w-9 rounded-lg object-cover" width="36" height="36"
             onerror="this.style.display='none'" />
        <span class="text-lg font-extrabold text-white tracking-tight">
          Local<span class="text-gold">Mistry</span>
        </span>
      </a>

      <!-- Desktop nav -->
      <div class="hidden items-center gap-6 lg:flex">
        <a href="{{ route('home') }}"
           class="text-sm font-medium transition hover:text-gold {{ $route==='home' ? 'text-gold border-b-2 border-gold pb-0.5' : 'text-white/80' }}">Home</a>
        <a href="{{ route('services') }}"
           class="text-sm font-medium transition hover:text-gold {{ $route==='services' ? 'text-gold border-b-2 border-gold pb-0.5' : 'text-white/80' }}">Services</a>
        <a href="{{ route('products') }}"
           class="text-sm font-medium transition hover:text-gold {{ $route==='products' ? 'text-gold border-b-2 border-gold pb-0.5' : 'text-white/80' }}">Products</a>
        <a href="{{ route('about') }}"
           class="text-sm font-medium transition hover:text-gold {{ $route==='about' ? 'text-gold border-b-2 border-gold pb-0.5' : 'text-white/80' }}">About</a>
        <a href="{{ route('contact') }}"
           class="text-sm font-medium transition hover:text-gold {{ $route==='contact' ? 'text-gold border-b-2 border-gold pb-0.5' : 'text-white/80' }}">Contact</a>
      </div>

      <!-- Desktop CTA -->
      <div class="hidden items-center gap-3 lg:flex">
        <button id="theme-toggle" type="button" aria-label="Toggle dark mode" aria-pressed="false"
                class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20">
          <svg id="icon-moon" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
          </svg>
          <svg id="icon-sun" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
          </svg>
        </button>
        <a href="{{ route('contact') }}"
           class="rounded-full bg-gold px-5 py-2 text-sm font-semibold text-white shadow-md transition hover:bg-gold-dark hover:-translate-y-0.5">
          + Get a Quote
        </a>
      </div>

      <!-- Mobile controls -->
      <div class="flex items-center gap-2 lg:hidden">
        <button id="theme-toggle-mob" type="button" aria-label="Toggle dark mode"
                class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white">
          <svg id="icon-moon-mob" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
          </svg>
          <svg id="icon-sun-mob" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
          </svg>
        </button>
        <button id="hamburger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu"
                class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white">
          <svg id="ham-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
          </svg>
          <svg id="ham-close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        </button>
      </div>
    </nav>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden border-t border-white/10 bg-navy px-4 pb-5 pt-3 lg:hidden">
      <ul class="space-y-1">
        <li><a href="{{ route('home') }}"     class="mobile-link block rounded-lg px-3 py-2.5 text-sm font-medium text-white/80 hover:bg-white/10 hover:text-gold">Home</a></li>
        <li><a href="{{ route('services') }}"  class="mobile-link block rounded-lg px-3 py-2.5 text-sm font-medium text-white/80 hover:bg-white/10 hover:text-gold">Services</a></li>
        <li><a href="{{ route('products') }}"  class="mobile-link block rounded-lg px-3 py-2.5 text-sm font-medium text-white/80 hover:bg-white/10 hover:text-gold">Products</a></li>
        <li><a href="{{ route('about') }}"     class="mobile-link block rounded-lg px-3 py-2.5 text-sm font-medium text-white/80 hover:bg-white/10 hover:text-gold">About</a></li>
        <li><a href="{{ route('contact') }}"   class="mobile-link block rounded-lg px-3 py-2.5 text-sm font-medium text-white/80 hover:bg-white/10 hover:text-gold">Contact</a></li>
      </ul>
      <div class="mt-4 flex gap-3">
        <a href="{{ route('contact') }}" class="flex-1 rounded-full border border-gold py-2.5 text-center text-sm font-semibold text-gold">Login</a>
        <a href="{{ route('contact') }}" class="flex-1 rounded-full bg-gold py-2.5 text-center text-sm font-semibold text-white">Get a Quote</a>
      </div>
    </div>
  </header>

  <!-- Page content -->
  <main id="main">
    @yield('content')
  </main>

  <!-- ═══ FOOTER ═══ -->
  <footer class="bg-navy pt-14 pb-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1fr_1fr]">

        <!-- Brand -->
        <div>
          <a href="{{ route('home') }}" class="flex items-center gap-2">
            <img src="{{ asset('images/logo.png') }}" alt="LocalMistry logo"
                 class="h-9 w-9 rounded-lg object-cover" loading="lazy" width="36" height="36"
                 onerror="this.style.display='none'" />
            <span class="text-lg font-extrabold text-white">Local<span class="text-gold">Mistry</span></span>
          </a>
          <p class="mt-4 max-w-xs text-sm leading-relaxed text-white/55">
            India's trusted home-service marketplace. Connecting households with verified professionals since 2018.
          </p>
          <div class="mt-5 flex gap-3">
            <a href="#" aria-label="Facebook" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white/70 transition hover:bg-gold hover:text-white">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
            <a href="#" aria-label="Twitter" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white/70 transition hover:bg-gold hover:text-white">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
            <a href="#" aria-label="Instagram" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white/70 transition hover:bg-gold hover:text-white">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            </a>
            <a href="#" aria-label="LinkedIn" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white/70 transition hover:bg-gold hover:text-white">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
            </a>
          </div>
        </div>

        <!-- Site links -->
        <div>
          <h2 class="text-xs font-bold uppercase tracking-widest text-white/50">Site Links</h2>
          <ul class="mt-4 space-y-2.5 text-sm text-white/65">
            <li><a href="{{ route('home') }}"     class="transition hover:text-gold">Home</a></li>
            <li><a href="{{ route('services') }}"  class="transition hover:text-gold">Services</a></li>
            <li><a href="{{ route('about') }}"     class="transition hover:text-gold">About</a></li>
            <li><a href="{{ route('contact') }}"   class="transition hover:text-gold">Contact</a></li>
          </ul>
        </div>

        <!-- Popular orders -->
        <div>
          <h2 class="text-xs font-bold uppercase tracking-widest text-white/50">Popular Orders</h2>
          <ul class="mt-4 space-y-2.5 text-sm text-white/65">
            <li><a href="{{ route('services') }}" class="transition hover:text-gold">Salon at Home</a></li>
            <li><a href="{{ route('services') }}" class="transition hover:text-gold">Deep Cleaning</a></li>
            <li><a href="{{ route('services') }}" class="transition hover:text-gold">AC Service</a></li>
            <li><a href="{{ route('services') }}" class="transition hover:text-gold">Electrician</a></li>
            <li><a href="{{ route('services') }}" class="transition hover:text-gold">Plumber</a></li>
          </ul>
        </div>

        <!-- Categories -->
        <div>
          <h2 class="text-xs font-bold uppercase tracking-widest text-white/50">Categories</h2>
          <ul class="mt-4 space-y-2.5 text-sm text-white/65">
            <li><a href="{{ route('services') }}" class="transition hover:text-gold">Carpenter</a></li>
            <li><a href="{{ route('services') }}" class="transition hover:text-gold">Painting</a></li>
            <li><a href="{{ route('services') }}" class="transition hover:text-gold">Interior</a></li>
            <li><a href="{{ route('services') }}" class="transition hover:text-gold">False Ceiling</a></li>
            <li><a href="{{ route('services') }}" class="transition hover:text-gold">CCTV</a></li>
          </ul>
        </div>

        <!-- Contact info -->
        <div>
          <h2 class="text-xs font-bold uppercase tracking-widest text-white/50">Contact Info</h2>
          <ul class="mt-4 space-y-3 text-sm text-white/65">
            <li>Sukanta Sarani By Ln, South Babupara, Pradip Nagar, Siliguri, West Bengal 734005</li>
            <li><a href="tel:+919832728228" class="transition hover:text-gold">+91 98327 28228</a></li>
            <li><a href="mailto:info@localmistry.com" class="transition hover:text-gold">info@localmistry.com</a></li>
          </ul>
        </div>
      </div>

      <!-- Bottom bar -->
      <div class="mt-12 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-7 text-xs text-white/40 sm:flex-row">
        <p>&copy; {{ date('Y') }} LocalMistry. All rights reserved.</p>
        <div class="flex gap-5">
          <a href="{{ route('privacy') }}" class="hover:text-gold transition">Privacy Policy</a>
          <a href="{{ route('terms') }}"   class="hover:text-gold transition">Terms of Service</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- ═══ GLOBAL JS ═══ -->
  <script>
    /* Dark mode toggle */
    function syncThemeIcons(){
      var dark = document.documentElement.classList.contains('dark');
      ['icon-moon','icon-moon-mob'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.toggle('hidden',dark); });
      ['icon-sun','icon-sun-mob'].forEach(function(id){  var el=document.getElementById(id); if(el) el.classList.toggle('hidden',!dark); });
    }
    syncThemeIcons();
    ['theme-toggle','theme-toggle-mob'].forEach(function(id){
      document.getElementById(id)?.addEventListener('click',function(){
        document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', document.documentElement.classList.contains('dark')?'dark':'light');
        syncThemeIcons();
      });
    });

    /* Mobile hamburger */
    (function(){
      var ham=document.getElementById('hamburger');
      var menu=document.getElementById('mobile-menu');
      var open=document.getElementById('ham-open');
      var close=document.getElementById('ham-close');
      if(!ham||!menu) return;
      function toggle(show){
        menu.classList.toggle('hidden',!show);
        open.classList.toggle('hidden',show);
        close.classList.toggle('hidden',!show);
        ham.setAttribute('aria-expanded',String(show));
      }
      ham.addEventListener('click',function(){ toggle(menu.classList.contains('hidden')); });
      menu.querySelectorAll('.mobile-link').forEach(function(l){ l.addEventListener('click',function(){ toggle(false); }); });
      document.addEventListener('keydown',function(e){ if(e.key==='Escape') toggle(false); });
    }());
  </script>

  @yield('scripts')
</body>
</html>
