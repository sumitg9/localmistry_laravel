@extends('layouts.admin')

@section('title', 'Users')
@section('page-title', 'Users')

@section('content')

  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
      <h2 class="text-lg font-bold text-navy">All Users</h2>
      <p class="text-xs text-slate-400 mt-0.5">{{ $users->total() }} total</p>
    </div>
    <a href="{{ route('admin.users.create') }}"
       class="inline-flex items-center gap-2 rounded-xl bg-navy px-4 py-2.5 text-xs font-bold text-white shadow hover:bg-navy-dark transition">
      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
      Add User
    </a>
  </div>

  <!-- Search -->
  <form method="GET" class="flex gap-3 mb-5 flex-wrap">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email…"
           class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-gold/50 min-w-[200px]"/>
    <button type="submit" class="rounded-xl bg-navy px-4 py-2 text-xs font-bold text-white hover:bg-navy-dark transition">Search</button>
    @if(request('search'))
      <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-50 transition">Clear</a>
    @endif
  </form>

  <div class="bg-white rounded-2xl border border-slate-200 shadow overflow-hidden">
    @if($users->isEmpty())
      <p class="px-6 py-16 text-center text-sm text-slate-400">No users found.</p>
    @else
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wide">
          <tr>
            <th class="px-5 py-3 text-left font-semibold">User</th>
            <th class="px-5 py-3 text-left font-semibold">Role</th>
            <th class="px-5 py-3 text-left font-semibold">Joined</th>
            <th class="px-5 py-3 text-right font-semibold">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach($users as $user)
          <tr class="hover:bg-slate-50 transition">
            <td class="px-5 py-3.5">
              <div class="flex items-center gap-3">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-navy/10 text-navy font-bold text-sm">
                  {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                  <p class="font-semibold text-navy">{{ $user->name }}</p>
                  <p class="text-xs text-slate-400">{{ $user->email }}</p>
                </div>
              </div>
            </td>
            <td class="px-5 py-3.5">
              <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                @csrf @method('PATCH')
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold transition
                               {{ $user->is_admin ? 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' }}"
                        {{ $user->id === auth()->id() ? 'disabled title=Cannot change own role' : '' }}>
                  {{ $user->is_admin ? 'Admin' : 'User' }}
                </button>
              </form>
            </td>
            <td class="px-5 py-3.5 text-xs text-slate-400">{{ $user->created_at->format('d M Y') }}</td>
            <td class="px-5 py-3.5 text-right">
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('admin.users.edit', $user) }}"
                   class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600 hover:border-gold hover:text-gold transition">
                  Edit
                </a>
                @if($user->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                      onsubmit="return confirm('Delete this user?')">
                  @csrf @method('DELETE')
                  <button type="submit"
                          class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600 hover:border-red-400 hover:text-red-500 transition">
                    Delete
                  </button>
                </form>
                @endif
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @if($users->hasPages())
      <div class="border-t border-slate-100 px-5 py-4">{{ $users->links() }}</div>
    @endif
    @endif
  </div>

@endsection
