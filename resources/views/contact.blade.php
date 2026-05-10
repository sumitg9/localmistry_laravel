@extends('layouts.app')

@section('title', 'Contact Us | LocalMistry')
@section('description', 'Get in touch with LocalMistry. Request a quote, book a service, or ask a question — we\'re here 24/7.')

@section('content')

  <!-- Hero -->
  <section class="py-16 sm:py-20 bg-navy" aria-label="Contact hero">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 text-center">
      <nav class="mb-6 flex items-center justify-center gap-2 text-xs text-white/60" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-gold transition">Home</a>
        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        <span class="text-gold font-semibold">Contact</span>
      </nav>
      <h1 class="text-4xl sm:text-5xl font-extrabold text-white">Contact <span class="text-gold">Us</span></h1>
      <p class="mt-4 max-w-xl mx-auto text-white/70 text-base leading-relaxed">
        Have a question or ready to book? Reach out and our team will respond within a few hours.
      </p>
    </div>
  </section>

  <!-- Contact section -->
  <section class="py-16 bg-sky/30 dark:bg-slate-800">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="grid gap-10 lg:grid-cols-[1fr_1.3fr]">

        <!-- Info -->
        <div class="space-y-6">
          <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm dark:border-slate-700 dark:bg-slate-900">
            <h3 class="text-lg font-bold text-navy dark:text-white">Contact Details</h3>
            <ul class="mt-5 space-y-4 text-sm">
              @foreach ([
                ['Address','Sukanta Sarani By Ln, South Babupara, Pradip Nagar, Siliguri, West Bengal 734005',null,'M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0zM12 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6z'],
                ['Phone','+91 98327 28228','tel:+919832728228','M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z'],
                ['Email','info@localmistry.in','mailto:info@localmistry.in','M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2zM22 6l-10 7L2 6'],
              ] as $info)
              <li class="flex items-start gap-3">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gold/10 text-gold">
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="{{ $info[3] }}"/></svg>
                </span>
                <div>
                  <p class="font-semibold text-navy dark:text-white">{{ $info[0] }}</p>
                  @if ($info[2])
                    <a href="{{ $info[2] }}" class="text-slate-500 hover:text-gold dark:text-slate-400">{{ $info[1] }}</a>
                  @else
                    <p class="text-slate-500 dark:text-slate-400">{{ $info[1] }}</p>
                  @endif
                </div>
              </li>
              @endforeach
            </ul>
          </div>

          <!-- Map embed placeholder -->
          <div class="rounded-2xl overflow-hidden shadow-sm border border-slate-200 dark:border-slate-700">
            <iframe
              src="https://maps.google.com/maps?q=Pradip+Nagar+Siliguri+West+Bengal&output=embed"
              width="100%" height="220" style="border:0;" allowfullscreen="" loading="lazy"
              title="LocalMistry location map" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>

        <!-- Form -->
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm dark:border-slate-700 dark:bg-slate-900">
          <h3 class="text-xl font-bold text-navy dark:text-white">Send a Message</h3>

          {{-- Success / error flash --}}
          @if (session('success'))
          <div class="mt-4 rounded-xl bg-green-50 border border-green-200 px-5 py-3 text-sm text-green-700 dark:bg-green-900/30 dark:border-green-700 dark:text-green-300" role="alert">
            {{ session('success') }}
          </div>
          @endif

          @if ($errors->any())
          <div class="mt-4 rounded-xl bg-red-50 border border-red-200 px-5 py-3 text-sm text-red-700 dark:bg-red-900/30 dark:border-red-700 dark:text-red-300" role="alert">
            <ul class="list-disc list-inside space-y-1">
              @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
          @endif

          <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-5" novalidate>
            @csrf
            <div class="grid gap-5 sm:grid-cols-2">
              <div>
                <label for="c-name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">
                  Name <span class="text-rose-500" aria-hidden="true">*</span>
                </label>
                <input id="c-name" type="text" name="name" required placeholder="Full name"
                       value="{{ old('name') }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-gold focus:ring-2 focus:ring-gold/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" />
              </div>
              <div>
                <label for="c-email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">
                  Email <span class="text-rose-500" aria-hidden="true">*</span>
                </label>
                <input id="c-email" type="email" name="email" required placeholder="you@email.com"
                       value="{{ old('email') }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-gold focus:ring-2 focus:ring-gold/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" />
              </div>
            </div>
            <div>
              <label for="c-phone" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Phone</label>
              <input id="c-phone" type="tel" name="phone" placeholder="+91 XXXXX XXXXX"
                     value="{{ old('phone') }}"
                     class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-gold focus:ring-2 focus:ring-gold/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" />
            </div>
            <div>
              <label for="c-service" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Service</label>
              <select id="c-service" name="service"
                      class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-gold dark:border-slate-600 dark:bg-slate-800 dark:text-white">
                <option value="">Select a service</option>
                @foreach (['Salon at Home','Cleaning','Electrician','Plumber','Carpenter','Appliance Repair','CCTV Installation','Painting','Interior Design','Construction','Other'] as $svc)
                <option value="{{ $svc }}" {{ old('service') === $svc ? 'selected' : '' }}>{{ $svc }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label for="c-msg" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">
                Message <span class="text-rose-500" aria-hidden="true">*</span>
              </label>
              <textarea id="c-msg" name="message" rows="5" required placeholder="Describe your requirement…"
                        class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-gold focus:ring-2 focus:ring-gold/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white">{{ old('message') }}</textarea>
            </div>
            <button type="submit"
                    class="w-full rounded-xl bg-gold py-3.5 text-sm font-bold text-white shadow transition hover:bg-gold-dark active:scale-95 sm:w-auto sm:px-10">
              Send Message →
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>

@endsection
