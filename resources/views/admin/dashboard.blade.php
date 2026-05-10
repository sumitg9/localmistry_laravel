@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

  <!-- Stats grid -->
  <div class="grid grid-cols-2 lg:grid-cols-4 xl:grid-cols-8 gap-4 mb-8">
    @foreach ([
      ['Total Products',   $stats['products'],        'bg-blue-50 text-blue-600',   'M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z'],
      ['Active Products',  $stats['active_products'], 'bg-green-50 text-green-600', 'M22 11.08V12a10 10 0 1 1-5.93-9.14'],
      ['Total Services',   $stats['services'],        'bg-cyan-50 text-cyan-600',   'M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5'],
      ['Active Services',  $stats['active_services'], 'bg-teal-50 text-teal-600',   'M22 11.08V12a10 10 0 1 1-5.93-9.14'],
      ['Total Inquiries',  $stats['inquiries'],       'bg-purple-50 text-purple-600','M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z'],
      ['Unread Inquiries', $stats['unread'],          'bg-red-50 text-red-600',     'M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9'],
      ['Total Users',      $stats['users'],           'bg-amber-50 text-amber-600', 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2'],
      ['Admin Users',      $stats['admins'],          'bg-indigo-50 text-indigo-600','M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z'],
    ] as $card)
    <div class="stat-card flex flex-col gap-3">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500">{{ $card[0] }}</span>
        <span class="flex h-7 w-7 items-center justify-center rounded-lg {{ $card[2] }}">
          <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="{{ $card[3] }}"/></svg>
        </span>
      </div>
      <p class="text-3xl font-extrabold text-navy">{{ $card[1] }}</p>
    </div>
    @endforeach
  </div>

  <!-- Quick actions -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <a href="{{ route('admin.products.create') }}"
       class="flex items-center gap-3 rounded-xl bg-navy px-5 py-4 text-white shadow hover:bg-navy-dark transition">
      <svg class="h-5 w-5 shrink-0 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
      <div><p class="text-sm font-bold">Add Product</p><p class="text-xs text-white/50">Create new product listing</p></div>
    </a>
    <a href="{{ route('admin.services.create') }}"
       class="flex items-center gap-3 rounded-xl bg-white border border-slate-200 px-5 py-4 shadow hover:shadow-md transition">
      <svg class="h-5 w-5 shrink-0 text-cyan-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>
      <div><p class="text-sm font-bold text-navy">Add Service</p><p class="text-xs text-slate-400">{{ $stats['active_services'] }} active services</p></div>
    </a>
    <a href="{{ route('admin.inquiries.index') }}"
       class="flex items-center gap-3 rounded-xl bg-white border border-slate-200 px-5 py-4 shadow hover:shadow-md transition">
      <svg class="h-5 w-5 shrink-0 text-purple-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      <div><p class="text-sm font-bold text-navy">View Inquiries</p><p class="text-xs text-slate-400">{{ $stats['unread'] }} unread messages</p></div>
    </a>
    <a href="{{ route('admin.users.index') }}"
       class="flex items-center gap-3 rounded-xl bg-white border border-slate-200 px-5 py-4 shadow hover:shadow-md transition">
      <svg class="h-5 w-5 shrink-0 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
      <div><p class="text-sm font-bold text-navy">Manage Users</p><p class="text-xs text-slate-400">{{ $stats['users'] }} registered</p></div>
    </a>
  </div>

  <!-- Recent Inquiries -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow overflow-hidden">
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
      <h2 class="text-sm font-bold text-navy">Recent Inquiries</h2>
      <a href="{{ route('admin.inquiries.index') }}" class="text-xs text-gold font-semibold hover:underline">View all →</a>
    </div>
    @if($recentInquiries->isEmpty())
      <p class="px-6 py-8 text-center text-sm text-slate-400">No inquiries yet.</p>
    @else
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wide">
          <tr>
            <th class="px-6 py-3 text-left font-semibold">Name</th>
            <th class="px-6 py-3 text-left font-semibold">Email</th>
            <th class="px-6 py-3 text-left font-semibold">Service</th>
            <th class="px-6 py-3 text-left font-semibold">Status</th>
            <th class="px-6 py-3 text-left font-semibold">Date</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach($recentInquiries as $inq)
          <tr class="hover:bg-slate-50 transition">
            <td class="px-6 py-3.5 font-medium text-navy">{{ $inq->name }}</td>
            <td class="px-6 py-3.5 text-slate-500">{{ $inq->email }}</td>
            <td class="px-6 py-3.5 text-slate-500">{{ $inq->service ?? '—' }}</td>
            <td class="px-6 py-3.5">
              @if($inq->read_at)
                <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2 py-0.5 text-[11px] font-semibold text-green-600">Read</span>
              @else
                <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-0.5 text-[11px] font-semibold text-red-600">Unread</span>
              @endif
            </td>
            <td class="px-6 py-3.5 text-slate-400 text-xs">{{ $inq->created_at->diffForHumans() }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @endif
  </div>

@endsection
