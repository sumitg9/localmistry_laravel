@extends('layouts.admin')

@section('title', isset($user) ? 'Edit User' : 'Add User')
@section('page-title', isset($user) ? 'Edit User' : 'Add User')

@section('content')

  <div class="max-w-lg mx-auto">
    <div class="mb-6 flex items-center gap-3">
      <a href="{{ route('admin.users.index') }}" class="text-slate-400 hover:text-navy transition">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
      </a>
      <h2 class="text-lg font-bold text-navy">{{ isset($user) ? 'Edit: ' . $user->name : 'Add New User' }}</h2>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow p-6 sm:p-8">
      <form method="POST"
            action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if(isset($user)) @method('PUT') @endif

        <div class="space-y-5">

          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Full Name *</label>
            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required
                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50 @error('name') border-red-400 @enderror"/>
            @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email Address *</label>
            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required
                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50 @error('email') border-red-400 @enderror"/>
            @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
              Password {{ isset($user) ? '(leave blank to keep current)' : '*' }}
            </label>
            <input type="password" name="password" {{ isset($user) ? '' : 'required' }}
                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50 @error('password') border-red-400 @enderror"
                   placeholder="{{ isset($user) ? '••••••••' : 'Min 8 characters' }}"/>
            @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>

          <div class="flex items-center gap-3 pt-1">
            <input type="hidden" name="is_admin" value="0"/>
            <input type="checkbox" id="is_admin" name="is_admin" value="1"
                   {{ old('is_admin', $user->is_admin ?? false) ? 'checked' : '' }}
                   class="h-4 w-4 rounded border-slate-300 text-gold focus:ring-gold/40"/>
            <label for="is_admin" class="text-sm font-medium text-slate-700 cursor-pointer">Grant Admin Access</label>
          </div>

        </div>

        <div class="mt-8 flex items-center gap-3">
          <button type="submit"
                  class="rounded-xl bg-navy px-6 py-2.5 text-sm font-bold text-white shadow hover:bg-navy-dark transition">
            {{ isset($user) ? 'Update User' : 'Create User' }}
          </button>
          <a href="{{ route('admin.users.index') }}"
             class="rounded-xl border border-slate-200 px-6 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
            Cancel
          </a>
        </div>

      </form>
    </div>
  </div>

@endsection
