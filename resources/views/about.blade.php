@extends('layouts.app')

@section('title', 'About Us | LocalMistry — India\'s Trusted Home-Service Marketplace')
@section('description', 'Learn about LocalMistry — our mission, team, and why thousands of homeowners trust us for verified home services across India.')

@section('content')

  <!-- Hero -->
  <section class="py-16 sm:py-24 bg-navy" aria-label="About hero">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 text-center">
      <nav class="mb-6 flex items-center justify-center gap-2 text-xs text-white/60" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-gold transition">Home</a>
        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        <span class="text-gold font-semibold">About Us</span>
      </nav>
      <h1 class="text-4xl sm:text-5xl font-extrabold text-white">About <span class="text-gold">LocalMistry</span></h1>
      <p class="mt-4 max-w-2xl mx-auto text-white/70 text-base leading-relaxed">
        India's trusted home-service marketplace connecting households with verified professionals since 2018.
      </p>
    </div>
  </section>

  <!-- Mission & Story -->
  <section class="py-16 bg-white dark:bg-slate-950">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
      <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
        <div>
          <p class="text-xs font-bold uppercase tracking-widest text-gold">Our Story</p>
          <h2 class="mt-2 text-3xl font-extrabold text-navy dark:text-white sm:text-4xl">Built for Every Home, Every Need</h2>
          <p class="mt-4 text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
            LocalMistry was founded with a simple vision: make it easy for every household in India to access quality, affordable home services. We noticed that finding reliable professionals was a time-consuming, unreliable experience — so we built a platform that vets every worker, sets transparent pricing, and ensures accountability on both sides.
          </p>
          <p class="mt-4 text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
            Today, we operate across multiple cities with 36+ verified service providers, covering 59+ categories from electrical work and plumbing to salon services and CCTV installation.
          </p>
          <div class="mt-8 grid grid-cols-2 gap-4">
            @foreach ([['36+','Verified Providers'],['59+','Service Categories'],['10k+','Happy Customers'],['5★','Average Rating']] as $stat)
            <div class="rounded-2xl bg-sky/30 dark:bg-slate-800 p-5 text-center">
              <p class="text-2xl font-extrabold text-navy dark:text-gold">{{ $stat[0] }}</p>
              <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $stat[1] }}</p>
            </div>
            @endforeach
          </div>
        </div>
        <div class="relative">
          <div class="spin-slow pointer-events-none absolute inset-0 rounded-full border-4 border-dashed border-gold/30" aria-hidden="true"></div>
          <div class="overflow-hidden rounded-3xl shadow-2xl">
            <img src="{{ asset('images/about.jpg') }}" alt="LocalMistry team at work"
                 class="h-full w-full object-cover" loading="lazy" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Values -->
  <section class="py-16 bg-sky/30 dark:bg-slate-900">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <p class="text-xs font-bold uppercase tracking-widest text-gold">What We Stand For</p>
        <h2 class="mt-2 text-3xl font-extrabold text-navy dark:text-white sm:text-4xl">Our Core Values</h2>
      </div>
      <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
          ['Trust & Transparency','Every price shown is the price you pay. No hidden fees, no surprises — ever.','M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z'],
          ['Customer First','We measure our success by your satisfaction. Every booking is backed by our service guarantee.','M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z'],
          ['Quality Assurance','All professionals undergo thorough background checks, skill assessments, and training before onboarding.','M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],
          ['Community Growth','By connecting local professionals with homeowners, we help skilled workers grow their income and careers.','M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75'],
          ['Innovation','We continuously improve our platform with the latest technology to make booking faster and more reliable.','M13 2L3 14h9l-1 8 10-12h-9l1-8z'],
          ['Affordability','Premium service shouldn\'t cost a fortune. We negotiate the best rates for our customers every day.','M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6'],
        ] as $value)
        <article class="card-hover rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-800">
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gold/10 mb-4">
            <svg class="h-6 w-6 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
              <path d="{{ $value[2] }}"/>
            </svg>
          </div>
          <h3 class="font-bold text-navy dark:text-white">{{ $value[0] }}</h3>
          <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">{{ $value[1] }}</p>
        </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="py-16 bg-navy" aria-label="Call to action">
    <div class="mx-auto max-w-3xl px-4 text-center">
      <h2 class="text-3xl font-extrabold text-white">Join the LocalMistry Community</h2>
      <p class="mt-3 text-white/70 text-sm">Whether you're a homeowner looking for reliable help or a skilled professional seeking more work — we'd love to have you.</p>
      <div class="mt-6 flex flex-wrap justify-center gap-4">
        <a href="{{ route('services') }}" class="rounded-full bg-gold px-8 py-3.5 text-sm font-bold text-white shadow-lg transition hover:bg-gold-dark hover:-translate-y-0.5">Browse Services</a>
        <a href="{{ route('contact') }}"  class="rounded-full border border-white/30 px-8 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">Contact Us</a>
      </div>
    </div>
  </section>

@endsection
