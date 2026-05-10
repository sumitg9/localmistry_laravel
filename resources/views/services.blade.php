@extends('layouts.app')

@section('title', 'Services | LocalMistry — Home Services')
@section('description', 'Browse all home services offered by LocalMistry — electricians, plumbers, carpenters, AC repair, CCTV, painting, interior and more.')

@section('content')

  <!-- Hero -->
  <section class="py-16 sm:py-24 bg-navy" aria-label="Services hero">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 text-center">
      <nav class="mb-6 flex items-center justify-center gap-2 text-xs text-white/60" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-gold transition">Home</a>
        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        <span class="text-gold font-semibold">Services</span>
      </nav>
      <h1 class="text-4xl sm:text-5xl font-extrabold text-white leading-tight">
        Our <span class="text-gold">Services</span>
      </h1>
      <p class="mt-4 max-w-2xl mx-auto text-base text-white/70 leading-relaxed">
        Verified home-service professionals for every need — available at your doorstep.
      </p>
    </div>
  </section>

  <!-- Services grid -->
  <section class="py-16 bg-white dark:bg-slate-950" aria-label="Service categories">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($services as $service)
        <article class="card-hover rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-800">
          @if(!empty($service['image']))
            <div class="mb-4 h-36 w-full overflow-hidden rounded-xl">
              <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($service['image']) }}"
                   alt="{{ $service['name'] }}"
                   class="h-full w-full object-cover" loading="lazy"/>
            </div>
          @else
            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 dark:bg-slate-700 mb-4">
              <svg class="h-9 w-9 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                <path d="{{ $service['icon'] }}"/>
              </svg>
            </div>
          @endif
          <h3 class="text-lg font-bold text-navy dark:text-white">{{ $service['name'] }}</h3>
          <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">{{ $service['description'] }}</p>
          <a href="{{ route('contact') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-gold transition hover:gap-2">
            Book Now
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- CTA strip -->
  <section class="py-16 bg-navy" aria-label="Call to action">
    <div class="mx-auto max-w-3xl px-4 text-center">
      <h2 class="text-3xl font-extrabold text-white">Need a Custom Service?</h2>
      <p class="mt-3 text-white/70 text-sm">Contact us with your requirements and we'll find the right expert for you.</p>
      <a href="{{ route('contact') }}" class="mt-6 inline-block rounded-full bg-gold px-8 py-3.5 text-sm font-bold text-white shadow-lg transition hover:bg-gold-dark hover:-translate-y-0.5">
        Get a Free Quote →
      </a>
    </div>
  </section>

@endsection
