<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-100">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Admin') — LocalMistry</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            navy: { DEFAULT: '#0a1f5c', dark: '#061244', light: '#1a3a8f' },
            gold: { DEFAULT: '#f5a623', light: '#fbbf24', dark: '#d97706' },
          },
          fontFamily: { sans: ['Inter', 'ui-sans-serif', 'sans-serif'] },
        }
      }
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    :focus-visible { outline: 2px solid #f5a623; outline-offset: 2px; }
    ::-webkit-scrollbar { width: 5px; height: 5px; }
    ::-webkit-scrollbar-thumb { background: #f5a623; border-radius: 99px; }
    .nav-link { display:flex; align-items:center; gap:.625rem; padding:.5rem .875rem; border-radius:.625rem; font-size:.8125rem; font-weight:500; color:#94a3b8; transition:background .18s, color .18s; }
    .nav-link:hover { background:rgba(245,166,35,.12); color:#f5a623; }
    .nav-link.active { background:rgba(245,166,35,.18); color:#f5a623; font-weight:600; }
    .stat-card { background:#fff; border-radius:1rem; padding:1.5rem; border:1px solid #e2e8f0; box-shadow:0 1px 8px rgba(10,31,92,.06); }
  </style>
  @yield('head')
</head>

<body class="h-full font-sans antialiased bg-slate-100">

<div class="flex h-screen overflow-hidden" id="app-shell">

  <!-- ═══ SIDEBAR ═══ -->
  <aside id="sidebar"
         class="flex flex-col w-64 shrink-0 bg-[#0a1f5c] transition-transform duration-300 ease-in-out z-30 fixed inset-y-0 left-0 lg:static lg:translate-x-0 -translate-x-full"
         aria-label="Sidebar navigation">

    <!-- Brand -->
    <div class="flex items-center gap-3 px-5 py-5 border-b border-white/10">
      <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gold font-extrabold text-white text-lg shadow">L</span>
      <div>
        <p class="font-bold text-white text-sm leading-none">LocalMistry</p>
        <p class="text-[10px] text-white/40 mt-0.5">Admin Panel</p>
      </div>
      <button id="closeSidebar" class="ml-auto text-white/40 hover:text-white lg:hidden" aria-label="Close sidebar">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>

    <!-- Nav -->
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
      <p class="px-3 pt-1 pb-2 text-[10px] font-semibold uppercase tracking-widest text-white/30">Main</p>

      <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        Dashboard
      </a>

      <p class="px-3 pt-4 pb-2 text-[10px] font-semibold uppercase tracking-widest text-white/30">Manage</p>

      <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        Products
      </a>

      <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
        Categories
      </a>

      <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services*') ? 'active' : '' }}">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>
        Services
      </a>

      <a href="{{ route('admin.inquiries.index') }}" class="nav-link {{ request()->routeIs('admin.inquiries*') ? 'active' : '' }}">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        Inquiries
        @php $unread = \App\Models\ContactInquiry::whereNull('read_at')->count(); @endphp
        @if($unread > 0)
          <span class="ml-auto rounded-full bg-red-500 px-1.5 py-0.5 text-[10px] font-bold text-white">{{ $unread }}</span>
        @endif
      </a>

      <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        Users
      </a>

      <p class="px-3 pt-4 pb-2 text-[10px] font-semibold uppercase tracking-widest text-white/30">Site</p>

      <a href="{{ route('home') }}" target="_blank" class="nav-link">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
        View Website
        <svg class="h-3 w-3 ml-auto opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
      </a>
    </nav>

    <!-- User / Logout -->
    <div class="border-t border-white/10 px-4 py-4">
      <div class="flex items-center gap-3">
        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gold/20 text-gold font-bold text-sm">
          {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
        </div>
        <div class="min-w-0 flex-1">
          <p class="truncate text-xs font-semibold text-white">{{ auth()->user()->name ?? 'Admin' }}</p>
          <p class="truncate text-[10px] text-white/40">{{ auth()->user()->email ?? '' }}</p>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" class="text-white/40 hover:text-red-400 transition" title="Logout">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          </button>
        </form>
      </div>
    </div>
  </aside>

  <!-- Overlay (mobile) -->
  <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden" aria-hidden="true"></div>

  <!-- ═══ MAIN AREA ═══ -->
  <div class="flex flex-1 flex-col min-w-0 overflow-hidden">

    <!-- Top bar -->
    <header class="flex items-center gap-4 bg-white border-b border-slate-200 px-4 sm:px-6 h-14 shrink-0 shadow-sm">
      <button id="openSidebar" class="text-slate-500 hover:text-navy lg:hidden" aria-label="Open sidebar">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <h1 class="text-sm font-semibold text-slate-700">@yield('page-title', 'Dashboard')</h1>
      <div class="ml-auto flex items-center gap-3">
        <span class="hidden sm:inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-[11px] font-semibold text-green-700">
          <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span> Live
        </span>
      </div>
    </header>

    <!-- Page content -->
    <main class="flex-1 overflow-y-auto px-4 sm:px-6 py-6">

      @if(session('success'))
        <div class="mb-4 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
          {{ session('success') }}
        </div>
      @endif
      @if(session('error'))
        <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 flex items-center gap-2">
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          {{ session('error') }}
        </div>
      @endif

      @yield('content')
    </main>
  </div>
</div>

<script>
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');
  document.getElementById('openSidebar')?.addEventListener('click', () => {
    sidebar.classList.remove('-translate-x-full');
    overlay.classList.remove('hidden');
  });
  function closeSidebar() {
    sidebar.classList.add('-translate-x-full');
    overlay.classList.add('hidden');
  }
  document.getElementById('closeSidebar')?.addEventListener('click', closeSidebar);
  overlay?.addEventListener('click', closeSidebar);
</script>
@yield('scripts')
</body>
</html>
