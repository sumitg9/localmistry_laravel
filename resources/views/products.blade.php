@extends('layouts.app')

@section('title', 'Products | LocalMistry — Professional Tools & Service Packages')
@section('description', 'Shop professional-grade home service tools, kits, and packages on LocalMistry. Electrical kits, plumbing tools, cleaning packages, CCTV systems and more.')

@section('head')
<style>
  .tab-btn {
    position: relative; padding: .5rem 1.25rem;
    font-size: .8125rem; font-weight: 600; border-radius: 9999px;
    border: 1.5px solid transparent; color: #64748b; background: transparent;
    cursor: pointer; transition: color .22s, background .22s, border-color .22s, transform .18s;
    white-space: nowrap;
  }
  .tab-btn:hover { color: #f5a623; border-color: #f5a623; transform: translateY(-1px); }
  .tab-btn.active { background: #f5a623; color: #fff; border-color: #f5a623; box-shadow: 0 6px 20px rgba(245,166,35,.35); }
  .dark .tab-btn { color: #94a3b8; }
  .dark .tab-btn:hover { color: #f5a623; }

  .p-card {
    position: relative; border-radius: 1.25rem; overflow: hidden;
    background: #fff; border: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(10,31,92,.06);
    transition: transform .34s cubic-bezier(.34,1.56,.64,1), box-shadow .34s ease;
    display: flex; flex-direction: column;
    animation: cardIn .38s cubic-bezier(.34,1.3,.64,1) both;
  }
  .dark .p-card { background: #1e293b; border-color: #334155; }
  .p-card:hover { transform: translateY(-10px) scale(1.02); box-shadow: 0 28px 56px rgba(10,31,92,.2); }
  .p-card .img-wrap { position: relative; overflow: hidden; background: #eef2ff; display: flex; align-items: center; justify-content: center; height: 180px; }
  .dark .p-card .img-wrap { background: #0f172a; }
  .p-card .img-wrap svg { transition: transform .42s cubic-bezier(.34,1.3,.64,1), filter .42s ease; }
  .p-card:hover .img-wrap svg { transform: scale(1.2) rotate(-5deg); filter: drop-shadow(0 8px 16px rgba(245,166,35,.4)); }
  .p-card .overlay { position: absolute; inset: 0; background: rgba(10,31,92,.6); display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity .28s ease; backdrop-filter: blur(2px); }
  .p-card:hover .overlay { opacity: 1; }
  .p-card .overlay button { transform: translateY(14px) scale(.9); transition: transform .3s cubic-bezier(.34,1.56,.64,1) .05s, opacity .3s ease .05s; opacity: 0; }
  .p-card:hover .overlay button { transform: translateY(0) scale(1); opacity: 1; }
  .p-card.hidden-card { display: none; }

  /* Modal */
  #product-modal { display: none; position: fixed; inset: 0; z-index: 9000; align-items: center; justify-content: center; padding: 1rem; }
  #product-modal.open { display: flex; }
  #modal-backdrop { position: absolute; inset: 0; background: rgba(10,31,92,.75); backdrop-filter: blur(6px); }
  #modal-box {
    position: relative; z-index: 1; background: #fff; border-radius: 1.5rem;
    max-width: 52rem; width: 100%; max-height: 92vh; overflow: hidden;
    display: flex; flex-direction: column;
    box-shadow: 0 40px 80px rgba(10,31,92,.35);
    transform: scale(.92) translateY(24px); opacity: 0;
    transition: transform .32s cubic-bezier(.34,1.3,.64,1), opacity .28s ease;
  }
  #product-modal.open #modal-box { transform: scale(1) translateY(0); opacity: 1; }
  @keyframes cardIn { from{opacity:0;transform:translateY(24px) scale(.95)} to{opacity:1;transform:translateY(0) scale(1)} }
  .p-card:nth-child(1){animation-delay:.05s} .p-card:nth-child(2){animation-delay:.10s}
  .p-card:nth-child(3){animation-delay:.15s} .p-card:nth-child(4){animation-delay:.20s}
  .p-card:nth-child(5){animation-delay:.25s} .p-card:nth-child(6){animation-delay:.30s}
  .p-card:nth-child(7){animation-delay:.35s} .p-card:nth-child(8){animation-delay:.40s}
  .p-card:nth-child(9){animation-delay:.45s} .p-card:nth-child(10){animation-delay:.50s}
  .p-card:nth-child(11){animation-delay:.55s} .p-card:nth-child(12){animation-delay:.60s}
  .badge { display: inline-flex; align-items: center; gap: 4px; font-size: .625rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; padding: .2rem .65rem; border-radius: 9999px; }
  .products-hero { background: linear-gradient(135deg,#0a1f5c 0%,#1a3a8f 60%,#0a1f5c 100%); position: relative; overflow: hidden; }
  .products-hero::before { content:''; position: absolute; inset: 0; background: radial-gradient(ellipse 70% 80% at 80% 50%,rgba(245,166,35,.18) 0%,transparent 70%); }
  #loader { position: fixed; top: 0; left: 0; height: 3px; background: linear-gradient(90deg,#f5a623,#fbbf24); z-index: 9999; animation: loadBar .8s ease forwards; }
  @keyframes loadBar { from{width:0} to{width:100%;opacity:0} }
</style>
@endsection

@section('content')

  <!-- Page loader -->
  <div id="loader" aria-hidden="true"></div>

  <!-- ═══ HERO BANNER ═══ -->
  <section class="products-hero py-16 sm:py-24" aria-label="Products hero">
    <div class="relative mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 text-center">
      <nav class="mb-6 flex items-center justify-center gap-2 text-xs text-white/60" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-gold transition">Home</a>
        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        <span class="text-gold font-semibold">Products</span>
      </nav>
      <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight">
        Our <span class="text-gold">Products</span>
      </h1>
      <p class="mt-4 max-w-2xl mx-auto text-base text-white/70 leading-relaxed">
        Curated kits, rentals, and service bundles trusted by thousands of homeowners. Shop quality gear or book a complete service package — all in one place.
      </p>
      <div class="mt-10 flex flex-wrap justify-center gap-6 sm:gap-12">
        @foreach ([['50+','Products'],['4.8★','Avg Rating'],['10k+','Happy Buyers'],['Free','Delivery ₹999+']] as $stat)
        <div class="text-center">
          <p class="text-3xl font-extrabold text-gold">{{ $stat[0] }}</p>
          <p class="mt-0.5 text-xs text-white/60 uppercase tracking-widest">{{ $stat[1] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ═══ PRODUCTS SECTION ═══ -->
  <section class="py-16 bg-white dark:bg-slate-950" aria-label="Products catalogue">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

      <!-- Tab filter bar -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-10">
        <div class="overflow-x-auto pb-1 -mb-1 pt-2">
          <div class="flex gap-2 min-w-max" role="tablist" aria-label="Filter by category" id="tab-bar">
            <button class="tab-btn active" data-filter="all" role="tab" aria-selected="true">All Products</button>
            @foreach($categories as $cat)
            <button class="tab-btn" data-filter="{{ $cat->slug }}" role="tab" aria-selected="false">{{ $cat->icon ? $cat->icon . ' ' : '' }}{{ $cat->name }}</button>
            @endforeach
          </div>
        </div>
        <div class="shrink-0">
          <span id="result-count" class="text-xs text-slate-500 dark:text-slate-400 font-medium"></span>
        </div>
      </div>

      <!-- Product grid -->
      <div id="product-grid" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

        @foreach ($products as $product)
        @php
          $imgUrl = !empty($product['image'])
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($product['image'])
            : null;
        @endphp
        <div class="p-card"
             data-category="{{ $product['category'] }}"
             data-price="{{ $product['price'] }}"
             data-rating="{{ $product['rating'] }}"
             data-modal-name="{{ $product['name'] }}"
             data-modal-desc="{{ $product['description'] }}"
             data-modal-badge="{{ $product['badge'] }}"
             data-modal-badge-class="{{ $product['badge_class'] }}"
             data-modal-rating="{{ $product['rating'] }}"
             data-modal-price="{{ $product['price'] }}"
             data-modal-category="{{ $product['category'] }}"
             data-modal-img="{{ $imgUrl ?? '' }}"
             data-modal-svg="{{ !$imgUrl ? base64_encode($product['svg'] ?? '') : '' }}">
          <div class="img-wrap">
            @if($imgUrl)
              <img src="{{ $imgUrl }}"
                   alt="{{ $product['name'] }}"
                   class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                   loading="lazy"/>
            @else
              {!! $product['svg'] !!}
            @endif
            <div class="overlay">
              <button type="button" onclick="openProductModal(this.closest('.p-card'))"
                      class="inline-flex items-center gap-2 rounded-full bg-white/95 px-5 py-2.5 text-xs font-bold text-navy shadow-xl hover:bg-gold hover:text-white transition">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M1 12S5 4 12 4s11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                View
              </button>
            </div>
          </div>
          <div class="flex flex-col flex-1 p-5">
            <div class="flex items-center justify-between">
              <span class="badge {{ $product['badge_class'] }}">{{ $product['badge'] }}</span>
              <span class="text-xs text-gold">{{ str_repeat('★', $product['rating']) }}{{ $product['rating'] < 5 ? '☆' : '' }}</span>
            </div>
            <h3 class="mt-3 font-bold text-navy dark:text-white leading-snug">{{ $product['name'] }}</h3>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 leading-relaxed flex-1">{{ $product['description'] }}</p>
            <a href="{{ route('contact') }}" class="mt-4 block w-full rounded-full bg-gold py-2.5 text-center text-xs font-bold text-white shadow transition hover:bg-gold-dark hover:-translate-y-0.5">Get a Quote</a>
          </div>
        </div>
        @endforeach

      </div>

      <!-- Empty state -->
      <div id="empty-state" class="hidden flex-col items-center justify-center py-24 text-center">
        <svg class="h-20 w-20 text-slate-300 dark:text-slate-600 mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
          <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <p class="text-slate-400 dark:text-slate-500 text-sm font-medium">No products found in this category.</p>
        <button onclick="filterProducts('all')" class="mt-4 rounded-full bg-gold px-6 py-2 text-sm font-semibold text-white hover:bg-gold-dark transition">Show All Products</button>
      </div>

      <!-- CTA -->
      <div class="mt-14 flex justify-center">
        <a href="{{ route('contact') }}" class="rounded-full bg-navy px-10 py-3 text-sm font-bold text-white shadow-md transition hover:bg-navy-dark hover:-translate-y-0.5">
          Request Custom Products →
        </a>
      </div>
    </div>
  </section>

  <!-- ═══ TRUST STRIP ═══ -->
  <section class="bg-navy py-10" aria-label="Trust indicators">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-2 gap-6 sm:grid-cols-4 text-center">
        @foreach ([
          ['Free Delivery','On orders above ₹999','M1 3h15a2 2 0 0 1 2 2v1M16 8h4l3 5v3h-7V8zM5.5 18.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5zM18.5 18.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z'],
          ['Verified Quality','ISI & ISO certified products','M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z'],
          ['Easy Returns','7-day hassle-free return','M23 4v6h-6M20.49 15a9 9 0 1 1-.49-4.58'],
          ['24/7 Support','Always here to help','M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z'],
        ] as $trust)
        <div>
          <div class="mx-auto mb-2 flex h-12 w-12 items-center justify-center rounded-full bg-white/10">
            <svg class="h-6 w-6 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="{{ $trust[2] }}"/></svg>
          </div>
          <p class="text-sm font-bold text-white">{{ $trust[0] }}</p>
          <p class="text-xs text-white/50 mt-0.5">{{ $trust[1] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

@endsection

@section('scripts')

<!-- ═══ PRODUCT MODAL ═══ -->
<div id="product-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
  <div id="modal-backdrop"></div>
  <div id="modal-box">

    <!-- Close -->
    <button id="modal-close" onclick="closeProductModal()"
            class="absolute top-4 right-4 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-slate-600 shadow hover:bg-white hover:text-navy transition"
            aria-label="Close">
      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>

    <!-- Layout: image left, details right -->
    <div class="flex flex-col sm:flex-row overflow-auto max-h-[92vh]">

      <!-- Image / SVG panel -->
      <div id="modal-img-panel"
           class="flex flex-shrink-0 items-center justify-center bg-gradient-to-br from-[#eef2ff] to-[#e0e7ff] sm:w-[46%] min-h-[220px] sm:min-h-0 overflow-hidden rounded-tl-2xl rounded-tr-2xl sm:rounded-tr-none sm:rounded-bl-2xl">
        <img id="modal-img" src="" alt="" class="hidden h-full w-full object-cover"/>
        <div id="modal-svg" class="flex items-center justify-center p-8 [&_svg]:h-36 [&_svg]:w-36"></div>
      </div>

      <!-- Details panel -->
      <div class="flex flex-col flex-1 p-6 sm:p-8 overflow-y-auto">
        <div class="flex flex-wrap items-center gap-2 mb-3">
          <span id="modal-badge" class="badge text-[11px]"></span>
          <span id="modal-category" class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium capitalize text-slate-500"></span>
        </div>

        <h2 id="modal-title" class="text-2xl font-extrabold text-navy leading-tight"></h2>

        <div class="flex items-center gap-2 mt-2">
          <span id="modal-stars" class="text-gold text-base"></span>
          <span id="modal-rating-num" class="text-xs text-slate-400 font-medium"></span>
        </div>

        <p id="modal-desc" class="mt-4 text-sm text-slate-500 leading-relaxed flex-1"></p>

        <div class="mt-6 flex items-center gap-4">
          <div>
            <p class="text-[11px] text-slate-400 uppercase tracking-wide font-semibold">Starting from</p>
            <p id="modal-price" class="text-2xl font-extrabold text-navy mt-0.5"></p>
          </div>
        </div>

        <div class="mt-6 flex flex-col sm:flex-row gap-3">
          <a href="{{ route('contact') }}"
             class="flex-1 rounded-full bg-gold py-3 text-center text-sm font-bold text-white shadow-md hover:bg-amber-500 transition hover:-translate-y-0.5">
            Get a Quote
          </a>
          <button onclick="closeProductModal()"
                  class="flex-1 rounded-full border border-slate-200 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
            Close
          </button>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
  /* ── filter / sort ── */
  const grid       = document.getElementById('product-grid');
  const tabs       = document.querySelectorAll('.tab-btn');
  const countEl    = document.getElementById('result-count');
  const emptyState = document.getElementById('empty-state');

  function filterProducts(category) {
    const cards = grid.querySelectorAll('.p-card');
    let visible = 0;
    cards.forEach((card, i) => {
      const match = category === 'all' || card.dataset.category === category;
      if (match) {
        card.classList.remove('hidden-card');
        card.style.animationDelay = `${i * 0.06}s`;
        card.style.animation = 'none';
        card.offsetHeight;
        card.style.animation = '';
        visible++;
      } else {
        card.classList.add('hidden-card');
      }
    });
    countEl.textContent = `${visible} product${visible !== 1 ? 's' : ''}`;
    emptyState.classList.toggle('hidden', visible > 0);
    emptyState.classList.toggle('flex', visible === 0);
  }

  tabs.forEach(btn => {
    btn.addEventListener('click', () => {
      tabs.forEach(t => { t.classList.remove('active'); t.setAttribute('aria-selected','false'); });
      btn.classList.add('active');
      btn.setAttribute('aria-selected','true');
      filterProducts(btn.dataset.filter);
    });
  });

  filterProducts('all');

  /* ── modal ── */
  const modal      = document.getElementById('product-modal');
  const backdrop   = document.getElementById('modal-backdrop');
  const modalImg   = document.getElementById('modal-img');
  const modalSvg   = document.getElementById('modal-svg');
  const modalImgPanel = document.getElementById('modal-img-panel');

  function openProductModal(card) {
    const d = card.dataset;

    // title / desc
    document.getElementById('modal-title').textContent  = d.modalName  ?? '';
    document.getElementById('modal-desc').textContent   = d.modalDesc  ?? '';
    document.getElementById('modal-category').textContent = d.modalCategory ?? '';

    // badge
    const badge = document.getElementById('modal-badge');
    badge.textContent = d.modalBadge ?? '';
    badge.className   = 'badge text-[11px] ' + (d.modalBadgeClass ?? '');

    // stars
    const rating = parseInt(d.modalRating) || 0;
    document.getElementById('modal-stars').textContent     = '★'.repeat(rating) + (rating < 5 ? '☆' : '');
    document.getElementById('modal-rating-num').textContent = `${rating}/5`;

    // price
    document.getElementById('modal-price').textContent = '₹' + Number(d.modalPrice).toLocaleString('en-IN');

    // image or svg
    if (d.modalImg) {
      modalImg.src = d.modalImg;
      modalImg.alt = d.modalName;
      modalImg.classList.remove('hidden');
      modalSvg.classList.add('hidden');
      modalSvg.innerHTML = '';
      modalImgPanel.style.background = '';
    } else if (d.modalSvg) {
      modalSvg.innerHTML = atob(d.modalSvg);
      // style SVG for panel
      const svgEl = modalSvg.querySelector('svg');
      if (svgEl) {
        svgEl.style.filter = 'drop-shadow(0 6px 18px rgba(245,166,35,.4))';
      }
      modalImg.classList.add('hidden');
      modalSvg.classList.remove('hidden');
    }

    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeProductModal() {
    modal.classList.remove('open');
    document.body.style.overflow = '';
    setTimeout(() => { modalImg.src = ''; modalSvg.innerHTML = ''; }, 350);
  }

  backdrop.addEventListener('click', closeProductModal);
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeProductModal(); });
</script>
@endsection
