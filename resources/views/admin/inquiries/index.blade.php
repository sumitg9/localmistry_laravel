@extends('layouts.admin')

@section('title', 'Inquiries')
@section('page-title', 'Contact Inquiries')

@section('content')

  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
      <h2 class="text-lg font-bold text-navy">All Inquiries</h2>
      <p class="text-xs text-slate-400 mt-0.5">{{ $inquiries->total() }} total</p>
    </div>
    <form method="POST" action="{{ route('admin.inquiries.markAllRead') }}">
      @csrf
      <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
        Mark All Read
      </button>
    </form>
  </div>

  <!-- Filters -->
  <form method="GET" class="flex flex-wrap gap-3 mb-5">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email, service…"
           class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-gold/50 min-w-[200px]"/>
    <select name="status" class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-gold/50">
      <option value="">All Status</option>
      <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Unread</option>
      <option value="read"   {{ request('status') === 'read'   ? 'selected' : '' }}>Read</option>
    </select>
    <button type="submit" class="rounded-xl bg-navy px-4 py-2 text-xs font-bold text-white hover:bg-navy-dark transition">Filter</button>
    @if(request()->hasAny(['search','status']))
      <a href="{{ route('admin.inquiries.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-50 transition">Clear</a>
    @endif
  </form>

  <div class="bg-white rounded-2xl border border-slate-200 shadow overflow-hidden">
    @if($inquiries->isEmpty())
      <p class="px-6 py-16 text-center text-sm text-slate-400">No inquiries found.</p>
    @else
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wide">
          <tr>
            <th class="px-5 py-3 text-left font-semibold">Name</th>
            <th class="px-5 py-3 text-left font-semibold">Email / Phone</th>
            <th class="px-5 py-3 text-left font-semibold">Service</th>
            <th class="px-5 py-3 text-left font-semibold">Status</th>
            <th class="px-5 py-3 text-left font-semibold">Date</th>
            <th class="px-5 py-3 text-right font-semibold">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach($inquiries as $inq)
          <tr class="hover:bg-slate-50 transition {{ $inq->read_at ? '' : 'bg-amber-50/40' }}">
            <td class="px-5 py-3.5 font-semibold text-navy">{{ $inq->name }}</td>
            <td class="px-5 py-3.5">
              <p class="text-slate-600">{{ $inq->email }}</p>
              @if($inq->phone)<p class="text-xs text-slate-400">{{ $inq->phone }}</p>@endif
            </td>
            <td class="px-5 py-3.5 text-slate-500">{{ $inq->service ?? '—' }}</td>
            <td class="px-5 py-3.5">
              @if($inq->read_at)
                <span class="inline-flex rounded-full bg-green-50 px-2 py-0.5 text-[11px] font-semibold text-green-600">Read</span>
              @else
                <span class="inline-flex rounded-full bg-red-50 px-2 py-0.5 text-[11px] font-semibold text-red-600 animate-pulse">Unread</span>
              @endif
            </td>
            <td class="px-5 py-3.5 text-xs text-slate-400">{{ $inq->created_at->format('d M Y') }}</td>
            <td class="px-5 py-3.5 text-right">
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('admin.inquiries.show', $inq) }}"
                   class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600 hover:border-gold hover:text-gold transition">
                  View
                </a>
                <form method="POST" action="{{ route('admin.inquiries.destroy', $inq) }}"
                      onsubmit="return confirm('Delete this inquiry?')">
                  @csrf @method('DELETE')
                  <button type="submit"
                          class="inline-flex items-center rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600 hover:border-red-400 hover:text-red-500 transition">
                    Delete
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @if($inquiries->hasPages())
      <div class="border-t border-slate-100 px-5 py-4">{{ $inquiries->links() }}</div>
    @endif
    @endif
  </div>

@endsection
