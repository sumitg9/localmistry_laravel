@extends('layouts.app')

@section('title', 'LocalMistry | Hire Experts & Get Your Job Done')
@section('description', 'Find skilled, vetted professionals for every home service — electricians, plumbers, cleaners, salon professionals and more. Fast booking, transparent pricing.')

@section('content')

  <!-- ═══ 1. HERO ═══ -->
  <section id="home" class="relative isolate overflow-hidden bg-navy wave-bottom min-h-[88vh] flex items-center"
           aria-labelledby="hero-heading">
    <img src="{{ asset('images/hero.jpeg') }}" alt="" role="presentation"
         class="absolute inset-0 h-full w-full object-cover opacity-50" width="1920" height="900" fetchpriority="high" />
    <div class="absolute inset-0 bg-gradient-to-r from-navy/05 via-navy/05 to-navy/05" aria-hidden="true"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 py-24 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-32">
      <div>
        <h1 id="hero-heading" class="text-4xl font-extrabold leading-tight text-white sm:text-5xl lg:text-6xl">
          Hire <span class="text-gold">Experts</span> &amp;<br />Get Your Job Done
        </h1>
        <p class="mt-5 max-w-lg text-base leading-relaxed text-white/90 sm:text-lg">
          Find skilled, vetted professionals for every home service — from electrical repairs to beauty care, carpentry and beyond. Simple booking, guaranteed quality.
        </p>
        <div class="mt-8 flex flex-wrap gap-4">
          <a href="{{ route('services') }}"
             class="inline-flex items-center gap-2 rounded-full bg-gold px-7 py-3.5 text-sm font-bold text-white shadow-lg transition hover:bg-gold-dark hover:-translate-y-0.5">
            Explore Services
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="{{ route('contact') }}"
             class="inline-flex items-center gap-2 rounded-full border border-white/30 px-7 py-3.5 text-sm font-bold text-white transition hover:bg-white/10 hover:-translate-y-0.5">
            Get a Quote
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══ 2. POPULAR CATEGORIES ═══ -->
  <section id="services" aria-labelledby="cat-heading" class="py-20 bg-white dark:bg-slate-900">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
        <div>
          <p class="text-xs font-bold uppercase tracking-widest text-gold">Categories</p>
          <h2 id="cat-heading" class="mt-1 text-4xl font-extrabold text-navy dark:text-white">Popular Categories</h2>
        </div>
        <p class="max-w-sm text-sm leading-relaxed text-slate-500 dark:text-slate-400 md:pt-1">
          Browse top-rated home service professionals by category — book verified local experts in minutes.
        </p>
      </div>

      <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($categories as $cat)
        <article class="card-hover flex items-center gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800">
          <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-blue-50 dark:bg-slate-700 text-4xl select-none">
            {{ $cat->icon ?? '📂' }}
          </div>
          <div>
            <h3 class="font-bold text-navy dark:text-white">{{ $cat->name }}</h3>
            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">{{ $cat->description ?: 'Professional ' . $cat->name . ' services' }}</p>
          </div>
        </article>
        @empty
        <p class="col-span-3 text-sm text-slate-400 text-center py-6">No categories available yet.</p>
        @endforelse
      </div>
    </div>
  </section>

  <!-- ═══ 3. HOW IT WORKS ═══ -->
  <section aria-labelledby="how-heading" class="relative py-20 dark:bg-slate-800"
           style="background: linear-gradient(rgba(10,31,92,0.5),rgba(10,31,92,0.5)),url('{{ asset('images/bg-1.jpeg') }}') center/cover fixed;">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="grid gap-6 lg:grid-cols-2 lg:items-center">
        <div>
          <p class="text-xs font-bold uppercase tracking-widest text-gold">Process</p>
          <h2 id="how-heading" class="mt-2 text-3xl font-extrabold text-white sm:text-4xl">How Service Finder Works</h2>
        </div>
        <p class="text-sm leading-relaxed text-slate-300 lg:max-w-md">
          Our streamlined process makes finding and booking the right professional faster than ever. Three simple steps, zero hassle.
        </p>
      </div>

      <div class="relative mt-14 grid gap-8 sm:grid-cols-3">
        <div class="absolute top-10 hidden h-1 w-full sm:block" aria-hidden="true">
          <div class="step-line h-full w-full"></div>
        </div>
        @foreach ([
          ['Describe Your Task','Tell us what you need done, when you need it, and where you\'re located.','M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z'],
          ['Talk to Our Experts','Discuss your project with our professionals to get personalized recommendations and quotes.','M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2 M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75'],
          ['Live Smarter','Sit back while your expert handles everything — pay securely after completion.','M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11'],
        ] as $i => $step)
        <div class="relative flex flex-col items-center text-center">
          <div class="relative flex h-20 w-20 items-center justify-center rounded-full bg-gold shadow-lg shadow-gold/30">
            <svg class="h-9 w-9 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
              <path d="{{ $step[2] }}"/>
            </svg>
            <span class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-navy text-xs font-bold text-white">{{ $i+1 }}</span>
          </div>
          <h3 class="mt-5 text-base font-bold text-white">{{ $step[0] }}</h3>
          <p class="mt-2 text-sm leading-relaxed text-slate-300">{{ $step[1] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ═══ 4. STATS STRIP ═══ -->
  <section aria-label="Company statistics" class="bg-sky/30 py-16 dark:bg-slate-900">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
      <div class="relative overflow-hidden rounded-3xl bg-navy px-8 py-12 text-center shadow-2xl sm:px-14 sm:py-14">
        <div class="pointer-events-none absolute -left-10 -top-10 h-48 w-48 rounded-full bg-white/5" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-12 -right-12 h-56 w-56 rounded-full bg-white/5" aria-hidden="true"></div>
        <p class="text-xs font-bold uppercase tracking-[.2em] text-gold">Statistics</p>
        <h2 class="mx-auto mt-3 max-w-lg text-2xl font-extrabold leading-snug text-white sm:text-3xl">
          Trusted by thousands of people of Siliguri
        </h2>
        <div class="relative mt-10 grid grid-cols-2 gap-y-8 sm:grid-cols-4">
          <div class="absolute inset-y-0 hidden sm:block" aria-hidden="true">
            <div class="absolute left-1/4  top-0 h-full w-px bg-white/15"></div>
            <div class="absolute left-2/4  top-0 h-full w-px bg-white/15"></div>
            <div class="absolute left-3/4  top-0 h-full w-px bg-white/15"></div>
          </div>
          @foreach ([['36','Providers','text-white'],['59','Categories','text-white'],['108','Jobs','text-gold'],['89','Customers','text-lime-400']] as $stat)
          <div class="flex flex-col items-center gap-1">
            <span class="text-5xl font-extrabold leading-none {{ $stat[2] }}">{{ $stat[0] }}</span>
            <span class="mt-2 text-sm font-semibold {{ $stat[2] }}">{{ $stat[1] }}</span>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- ═══ 5. RECENT BLOG ═══ -->
  <section id="blog" aria-labelledby="blog-heading" class="py-20 bg-white dark:bg-slate-900">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
        <div>
          <p class="text-xs font-bold uppercase tracking-widest text-gold">News</p>
          <h2 id="blog-heading" class="mt-1 text-3xl font-extrabold text-navy dark:text-white sm:text-4xl">Recent News Articles</h2>
        </div>
        <a href="{{ route('contact') }}" class="text-sm font-semibold text-gold hover:text-gold-dark">View All Articles →</a>
      </div>
      <div class="mt-10 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
          ['blog-1.jpg','Helping Companies to Hire Quality Workers','Jobs','Discover how LocalMistry\'s vetting process ensures only the most qualified professionals reach your door.'],
          ['blog-2.jpg','There are two things in life that are very important','Life','Balancing home maintenance and work life can be challenging. We share tips that help busy households stay on top of repairs.'],
          ['blog-3.jpg','Office discount shifts extra windows','Offers','Exclusive seasonal deals for commercial office spaces — book before slots fill up this quarter.'],
        ] as $post)
        <article class="card-hover group rounded-2xl border border-slate-100 bg-white overflow-hidden shadow-sm dark:border-slate-700 dark:bg-slate-800">
          <div class="overflow-hidden h-48">
            <img src="{{ asset('images/'.$post[0]) }}" alt="{{ $post[1] }}"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                 loading="lazy" width="420" height="240" />
          </div>
          <div class="p-6">
            <div class="flex items-center gap-3 text-xs text-slate-400">
              <span class="rounded-full bg-gold/10 px-2 py-0.5 font-semibold text-gold">{{ $post[2] }}</span>
              <span>By Admin</span>
            </div>
            <h3 class="mt-3 text-base font-bold text-navy dark:text-white leading-snug">{{ $post[1] }}</h3>
            <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400 line-clamp-2">{{ $post[3] }}</p>
            <a href="{{ route('contact') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-gold transition group-hover:gap-2">
              Read More
              <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ═══ 6. WHY CHOOSE US ═══ -->
  <section id="about" aria-labelledby="why-heading" class="py-20 bg-sky/30 dark:bg-slate-900 overflow-hidden">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="mb-14 text-center">
        <p class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-navy dark:text-gold">
          <svg class="h-5 w-5 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Why Choose Us
          <svg class="h-5 w-5 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </p>
        <h2 id="why-heading" class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white sm:text-5xl">Reasons to Choose Us</h2>
      </div>

      <div class="grid items-center gap-10 lg:grid-cols-[1fr_auto_1fr]">
        <!-- Left features -->
        <div class="space-y-10">
          @foreach ([
            ['Professional Excellence','Every professional on our platform is verified, background-checked, and trained to deliver top-quality work.','M12 8a4 4 0 1 0 0-8 4 4 0 0 0 0 8M5 20a7 7 0 0 1 14 0M9 11l3 3 3-3'],
            ['Customized Solutions','We tailor every service to your specific needs, schedule, and budget — no one-size-fits-all approach.','M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z'],
            ['Affordable Pricing','Transparent, upfront pricing with no hidden charges. Get the best value for every rupee you spend.','M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6'],
          ] as $feature)
          <div class="flex items-start gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border-2 border-navy/20 bg-sky/50 dark:bg-slate-800">
              <svg class="h-7 w-7 text-navy dark:text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                <path d="{{ $feature[2] }}"/>
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-slate-900 dark:text-white">{{ $feature[0] }}</h3>
              <p class="mt-1 text-sm leading-relaxed text-slate-500 dark:text-slate-400">{{ $feature[1] }}</p>
            </div>
          </div>
          @endforeach
        </div>

        <!-- Center image -->
        <div class="relative mx-auto flex-shrink-0">
          <div class="absolute inset-0 rounded-full bg-sky/60 dark:bg-navy/30 scale-110" aria-hidden="true"></div>
          <div class="spin-slow pointer-events-none absolute inset-0 rounded-full border-4 border-dashed border-gold/40 scale-125" aria-hidden="true"></div>
          <div class="float-1 pointer-events-none absolute -top-3 right-6 h-5 w-5 rounded-full bg-gold shadow-md" aria-hidden="true"></div>
          <div class="float-2 pointer-events-none absolute -bottom-3 left-6 h-4 w-4 rounded-full bg-navy/70" aria-hidden="true"></div>
          <div class="relative h-72 w-72 overflow-hidden rounded-full shadow-2xl ring-4 ring-white dark:ring-slate-800 lg:h-80 lg:w-80">
            <img src="{{ asset('images/about.jpg') }}" alt="Skilled professional at work"
                 class="h-full w-full object-cover object-top" loading="lazy" width="320" height="320" />
          </div>
        </div>

        <!-- Right features -->
        <div class="space-y-10">
          @foreach ([
            ['24/7 Online Support','Our support team is always available. Book, reschedule, or raise concerns any time of the day.','M5 2h14a2 2 0 0 1 2 2v20M12 18h.01M9 7h6M9 11h4'],
            ['Expert Service Team','Skilled specialists ensure the safety of your home, family, and belongings on every visit.','M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75'],
            ['Quality Instruments','We use industry-grade tools for both residential and commercial projects, ensuring lasting results.','M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z'],
          ] as $feature)
          <div class="flex items-start gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border-2 border-navy/20 bg-sky/50 dark:bg-slate-800">
              <svg class="h-7 w-7 text-navy dark:text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                <path d="{{ $feature[2] }}"/>
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-slate-900 dark:text-white">{{ $feature[0] }}</h3>
              <p class="mt-1 text-sm leading-relaxed text-slate-500 dark:text-slate-400">{{ $feature[1] }}</p>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- ═══ 7. RECENTLY POSTED JOBS ═══ -->
  <section aria-labelledby="jobs-heading" class="py-20 bg-white dark:bg-slate-900">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
        <div>
          <p class="text-xs font-bold uppercase tracking-widest text-gold">Listings</p>
          <h2 id="jobs-heading" class="mt-1 text-3xl font-extrabold text-navy dark:text-white sm:text-4xl">Recently Posted Jobs</h2>
        </div>
        <a href="{{ route('contact') }}" class="text-sm font-semibold text-gold hover:text-gold-dark">View All Jobs →</a>
      </div>
      <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($jobs as $job)
        <article class="card-hover flex flex-col rounded-2xl border border-slate-100 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800">
          <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3">
              <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-navy/10 text-navy font-extrabold text-lg flex-shrink-0 dark:bg-slate-700 dark:text-gold">
                {{ strtoupper(substr($job['title'],0,1)) }}
              </div>
              <div>
                <h3 class="font-bold text-navy dark:text-white text-sm">{{ $job['title'] }}</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $job['location'] }} · {{ $job['type'] }}</p>
              </div>
            </div>
            <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold uppercase {{ $job['badge_class'] }}">{{ $job['badge'] }}</span>
          </div>
          <p class="mt-3 text-xs leading-relaxed text-slate-500 dark:text-slate-400 flex-1">{{ $job['description'] }}</p>
          <div class="mt-4 flex items-center justify-between">
            <div class="flex items-center gap-1 text-xs text-slate-500 dark:text-slate-400">
              <svg class="h-3.5 w-3.5 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              {{ $job['location'] }}
            </div>
            <span class="text-sm font-bold text-navy dark:text-white">{{ $job['rate'] }}<span class="text-xs font-medium text-slate-400">/hr</span></span>
          </div>
        </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ═══ 8. TESTIMONIALS ═══ -->
  <section aria-labelledby="testimonials-heading" class="py-24 bg-navy dark:bg-slate-950 overflow-hidden">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="mb-14 text-center">
        <p class="text-xs font-bold uppercase tracking-widest text-gold">Reviews</p>
        <h2 id="testimonials-heading" class="mt-2 text-3xl font-extrabold text-white sm:text-4xl">What Our Clients Say</h2>
        <p class="mt-3 text-sm text-slate-400">Real feedback from real customers across India</p>
      </div>

      <div class="relative">
        <div class="overflow-hidden">
          <div id="t-track" class="flex transition-transform duration-500 ease-in-out">
            @foreach ($testimonials as $t)
            <div class="w-full shrink-0 px-3 sm:px-6 lg:w-1/3">
              <div class="rounded-3xl bg-white/5 border border-white/10 p-8 h-full flex flex-col backdrop-blur-sm">
                <div class="text-5xl font-black text-gold/30 leading-none select-none" aria-hidden="true">&ldquo;</div>
                <p class="text-sm text-slate-300 leading-relaxed italic flex-1 mt-2">{{ $t['quote'] }}</p>
                <div class="mt-6 flex items-center gap-4">
                  <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gold/80 text-navy font-extrabold text-lg ring-2 ring-gold/60">
                    {{ strtoupper(substr($t['name'],0,1)) }}
                  </div>
                  <div>
                    <p class="font-bold text-white text-sm">{{ $t['name'] }}</p>
                    <p class="text-xs text-slate-400">{{ $t['role'] }}</p>
                  </div>
                  <div class="ml-auto"><span class="star text-sm" aria-hidden="true">★★★★★</span></div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>

        <button id="t-prev" class="absolute -left-4 top-1/2 -translate-y-1/2 flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white border border-white/20 hover:bg-gold hover:border-gold transition focus:outline-none hidden sm:flex" aria-label="Previous testimonial">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <button id="t-next" class="absolute -right-4 top-1/2 -translate-y-1/2 flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white border border-white/20 hover:bg-gold hover:border-gold transition focus:outline-none hidden sm:flex" aria-label="Next testimonial">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
        </button>
      </div>
      <div id="t-dots" class="mt-8 flex justify-center gap-2" aria-label="Testimonial navigation"></div>
    </div>
  </section>

  <!-- ═══ 9. CONTACT TEASER ═══ -->
  <section id="contact" aria-labelledby="contact-heading" class="py-20 bg-sky/30 dark:bg-slate-800">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 text-center">
      <p class="text-xs font-bold uppercase tracking-widest text-gold">Get in Touch</p>
      <h2 id="contact-heading" class="mt-2 text-3xl font-extrabold text-navy dark:text-white sm:text-4xl">Ready to Book a Service?</h2>
      <p class="mt-4 text-slate-500 dark:text-slate-400 text-sm">
        Contact us today for a free consultation and transparent quote.
      </p>
      <div class="mt-8 flex flex-wrap justify-center gap-4">
        <a href="{{ route('contact') }}"
           class="rounded-full bg-gold px-8 py-3.5 text-sm font-bold text-white shadow-lg transition hover:bg-gold-dark hover:-translate-y-0.5">
          Contact Us →
        </a>
        <a href="tel:+919832728228"
           class="rounded-full border border-navy px-8 py-3.5 text-sm font-bold text-navy transition hover:bg-navy hover:text-white dark:border-white dark:text-white dark:hover:bg-white dark:hover:text-navy">
          Call: +91 98327 28228
        </a>
      </div>
    </div>
  </section>

@endsection

@section('scripts')
<script>
  /* Testimonial carousel */
  (function(){
    var track=document.getElementById('t-track');
    var dotsWrap=document.getElementById('t-dots');
    var prevBtn=document.getElementById('t-prev');
    var nextBtn=document.getElementById('t-next');
    if(!track) return;
    var slides=track.children;
    var total=slides.length;
    var perView=1;
    var current=0;
    var timer;

    function getPerView(){ return window.innerWidth>=1024?3:window.innerWidth>=640?2:1; }

    function buildDots(){
      if(!dotsWrap) return;
      dotsWrap.innerHTML='';
      var pages=Math.ceil(total/perView);
      for(var i=0;i<pages;i++){
        var d=document.createElement('button');
        d.setAttribute('aria-label','Go to slide '+(i+1));
        d.className='h-2 rounded-full transition-all duration-300 focus:outline-none '+(i===0?'w-6 bg-gold':'w-2 bg-white/30 hover:bg-white/60');
        d.dataset.page=i;
        d.addEventListener('click',function(){ goTo(parseInt(this.dataset.page)*perView); });
        dotsWrap.appendChild(d);
      }
    }

    function updateDots(){
      if(!dotsWrap) return;
      var page=Math.floor(current/perView);
      Array.from(dotsWrap.children).forEach(function(d,i){
        d.classList.remove('w-6','bg-gold','w-2','bg-white/30');
        if(i===page){ d.classList.add('w-6','bg-gold'); }
        else { d.classList.add('w-2','bg-white/30'); }
      });
    }

    function setSlideWidths(){
      Array.from(slides).forEach(function(s){ s.style.width=(100/perView)+'%'; });
    }

    function goTo(idx){
      current=Math.max(0,Math.min(idx,total-perView));
      track.style.transform='translateX(-'+(current*(100/perView))+'%)';
      updateDots();
    }

    function next(){ goTo(current>=(total-perView)?0:current+1); }
    function prev(){ goTo(current<=0?total-perView:current-1); }
    function startAutoplay(){ clearInterval(timer); timer=setInterval(next,4000); }

    function init(){
      perView=getPerView();
      setSlideWidths();
      buildDots();
      goTo(0);
      startAutoplay();
    }

    if(nextBtn) nextBtn.addEventListener('click',function(){ next(); startAutoplay(); });
    if(prevBtn) prevBtn.addEventListener('click',function(){ prev(); startAutoplay(); });

    track.parentElement.addEventListener('mouseenter',function(){ clearInterval(timer); });
    track.parentElement.addEventListener('mouseleave',startAutoplay);

    var touchStartX=0;
    track.addEventListener('touchstart',function(e){ touchStartX=e.touches[0].clientX; },{passive:true});
    track.addEventListener('touchend',function(e){
      var diff=touchStartX-e.changedTouches[0].clientX;
      if(Math.abs(diff)>40){ diff>0?next():prev(); startAutoplay(); }
    },{passive:true});

    window.addEventListener('resize',function(){
      var pv=getPerView();
      if(pv!==perView){ perView=pv; setSlideWidths(); buildDots(); goTo(0); }
    });

    init();
  }());
</script>
@endsection
