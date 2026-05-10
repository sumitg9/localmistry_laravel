@extends('layouts.app')

@section('title', 'Terms & Conditions | LocalMistry')

@section('content')
<section class="py-16 bg-navy" aria-label="Terms hero">
  <div class="mx-auto max-w-4xl px-4 text-center">
    <nav class="mb-4 flex justify-center gap-2 text-xs text-white/60">
      <a href="{{ route('home') }}" class="hover:text-gold">Home</a>
      <svg class="h-3 w-3 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
      <span class="text-gold">Terms & Conditions</span>
    </nav>
    <h1 class="text-4xl font-extrabold text-white">Terms &amp; <span class="text-gold">Conditions</span></h1>
    <p class="mt-3 text-white/60 text-sm">Last updated: {{ date('F j, Y') }}</p>
  </div>
</section>

<section class="py-16 bg-white dark:bg-slate-950">
  <div class="mx-auto max-w-3xl px-4 sm:px-6 text-sm leading-relaxed">
    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">1. Acceptance of Terms</h2>
    <p class="text-slate-600 dark:text-slate-400">By accessing or using LocalMistry's website and services, you agree to be bound by these Terms and Conditions. If you do not agree, please do not use our services.</p>

    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">2. Services</h2>
    <p class="text-slate-600 dark:text-slate-400">LocalMistry is a marketplace platform that connects homeowners with independent home-service professionals. We are not a direct employer of the professionals listed on our platform.</p>

    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">3. User Responsibilities</h2>
    <p class="text-slate-600 dark:text-slate-400">You agree to provide accurate information when booking services, treat service professionals with respect, and make payments as agreed. You must be at least 18 years old to use our services.</p>

    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">4. Payments</h2>
    <p class="text-slate-600 dark:text-slate-400">All prices are displayed in Indian Rupees (INR). Payment is due upon completion of service unless otherwise agreed in writing. LocalMistry reserves the right to modify pricing with prior notice.</p>

    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">5. Cancellation Policy</h2>
    <p class="text-slate-600 dark:text-slate-400">Cancellations made more than 24 hours before the scheduled service are fully refundable. Cancellations within 24 hours may incur a cancellation fee.</p>

    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">6. Limitation of Liability</h2>
    <p class="text-slate-600 dark:text-slate-400">LocalMistry shall not be liable for any indirect, incidental, or consequential damages arising from the use of our platform. Our liability is limited to the amount paid for the specific service.</p>

    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">7. Governing Law</h2>
    <p class="text-slate-600 dark:text-slate-400">These terms shall be governed by the laws of India. Any disputes shall be subject to the exclusive jurisdiction of courts in Siliguri, West Bengal.</p>

    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">8. Contact</h2>
    <p class="text-slate-600 dark:text-slate-400">Questions about these Terms? Email us at <a href="mailto:info@localmistry.in" class="text-gold hover:underline">info@localmistry.in</a>.</p>
  </div>
</section>
@endsection
