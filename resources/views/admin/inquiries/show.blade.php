@extends('layouts.admin')

@section('title', 'View Inquiry')
@section('page-title', 'Inquiry Detail')

@section('content')

  <div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center gap-3">
      <a href="{{ route('admin.inquiries.index') }}" class="text-slate-400 hover:text-navy transition">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
      </a>
      <h2 class="text-lg font-bold text-navy">Inquiry from {{ $inquiry->name }}</h2>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow p-6 sm:p-8 space-y-5">

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
          <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Name</p>
          <p class="text-sm font-semibold text-navy">{{ $inquiry->name }}</p>
        </div>
        <div>
          <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Email</p>
          <a href="mailto:{{ $inquiry->email }}" class="text-sm text-gold hover:underline">{{ $inquiry->email }}</a>
        </div>
        <div>
          <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Phone</p>
          <p class="text-sm text-slate-700">{{ $inquiry->phone ?? '—' }}</p>
        </div>
        <div>
          <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Service</p>
          <p class="text-sm text-slate-700">{{ $inquiry->service ?? '—' }}</p>
        </div>
        <div>
          <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Received</p>
          <p class="text-sm text-slate-700">{{ $inquiry->created_at->format('d M Y, h:i A') }}</p>
        </div>
        <div>
          <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">IP Address</p>
          <p class="text-sm text-slate-500 font-mono">{{ $inquiry->ip_address ?? '—' }}</p>
        </div>
      </div>

      <div>
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-2">Message</p>
        <div class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-4 text-sm text-slate-700 leading-relaxed whitespace-pre-wrap">{{ $inquiry->message }}</div>
      </div>

      <div class="flex items-center gap-3 pt-2">
        <a href="mailto:{{ $inquiry->email }}"
           class="inline-flex items-center gap-2 rounded-xl bg-navy px-5 py-2.5 text-xs font-bold text-white shadow hover:bg-navy-dark transition">
          <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
          Reply via Email
        </a>
        <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}"
              onsubmit="return confirm('Delete this inquiry?')">
          @csrf @method('DELETE')
          <button type="submit"
                  class="inline-flex items-center gap-2 rounded-xl border border-red-200 px-5 py-2.5 text-xs font-bold text-red-500 hover:bg-red-50 transition">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
            Delete
          </button>
        </form>
      </div>

    </div>
  </div>

@endsection
