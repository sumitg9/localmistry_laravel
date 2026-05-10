@extends('layouts.app')

@section('title', 'Privacy Policy | LocalMistry')

@section('content')
<section class="py-16 bg-navy" aria-label="Privacy Policy hero">
  <div class="mx-auto max-w-4xl px-4 text-center">
    <nav class="mb-4 flex justify-center gap-2 text-xs text-white/60">
      <a href="{{ route('home') }}" class="hover:text-gold">Home</a>
      <svg class="h-3 w-3 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
      <span class="text-gold">Privacy Policy</span>
    </nav>
    <h1 class="text-4xl font-extrabold text-white">Privacy <span class="text-gold">Policy</span></h1>
    <p class="mt-3 text-white/60 text-sm">Last updated: {{ date('F j, Y') }}</p>
  </div>
</section>

<section class="py-16 bg-white dark:bg-slate-950">
  <div class="mx-auto max-w-3xl px-4 sm:px-6 prose prose-slate dark:prose-invert max-w-none text-sm leading-relaxed">
    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">1. Information We Collect</h2>
    <p class="text-slate-600 dark:text-slate-400">We collect information you provide directly, such as name, email address, phone number, and service requirements when you fill out our contact form or create an account.</p>

    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">2. How We Use Your Information</h2>
    <p class="text-slate-600 dark:text-slate-400">We use the information we collect to provide, maintain, and improve our services, process transactions, send service-related communications, and respond to inquiries.</p>

    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">3. Information Sharing</h2>
    <p class="text-slate-600 dark:text-slate-400">We do not sell or rent your personal information to third parties. We may share information with service providers who perform services on our behalf, subject to confidentiality obligations.</p>

    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">4. Data Security</h2>
    <p class="text-slate-600 dark:text-slate-400">We implement appropriate technical and organisational measures to protect your personal information against unauthorised access, alteration, disclosure, or destruction.</p>

    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">5. Cookies</h2>
    <p class="text-slate-600 dark:text-slate-400">We use cookies and similar tracking technologies to improve user experience and analyse site usage. You can control cookie settings through your browser.</p>

    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">6. Your Rights</h2>
    <p class="text-slate-600 dark:text-slate-400">You have the right to access, correct, or delete your personal data at any time. To exercise these rights, please contact us at <a href="mailto:info@localmistry.in" class="text-gold hover:underline">info@localmistry.in</a>.</p>

    <h2 class="text-navy dark:text-white font-bold text-xl mt-8 mb-3">7. Contact</h2>
    <p class="text-slate-600 dark:text-slate-400">If you have questions about this Privacy Policy, please contact us at:<br>
    <strong>LocalMistry</strong><br>
    Sukanta Sarani By Ln, Siliguri, West Bengal 734005<br>
    <a href="mailto:info@localmistry.in" class="text-gold hover:underline">info@localmistry.in</a></p>
  </div>
</section>
@endsection
