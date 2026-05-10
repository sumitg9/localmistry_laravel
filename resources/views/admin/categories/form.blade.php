@extends('layouts.admin')

@section('title', isset($category) ? 'Edit Category' : 'Add Category')
@section('page-title', isset($category) ? 'Edit Category' : 'Add Category')

@section('content')

  <div class="max-w-xl mx-auto">
    <div class="mb-6 flex items-center gap-3">
      <a href="{{ route('admin.categories.index') }}" class="text-slate-400 hover:text-navy transition">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
      </a>
      <h2 class="text-lg font-bold text-navy">{{ isset($category) ? 'Edit: ' . $category->name : 'Add New Category' }}</h2>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow p-6 sm:p-8">
      <form method="POST"
            action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if(isset($category)) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

          <!-- Name -->
          <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Category Name *</label>
            <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required
                   placeholder="e.g. Electrical"
                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50 @error('name') border-red-400 @enderror"/>
            @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            <p class="mt-1 text-[11px] text-slate-400">The slug will be auto-generated from the name.</p>
          </div>

          <!-- Icon -->
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Icon (Emoji)</label>
            <div class="flex items-center gap-2">
              <span id="icon-preview" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xl select-none">
                {{ $category->icon ?? '📂' }}
              </span>
              <input type="text" name="icon" id="icon-input" value="{{ old('icon', $category->icon ?? '') }}"
                     placeholder="e.g. ⚡"
                     maxlength="20"
                     class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50"/>
            </div>
          </div>

          <!-- Sort Order -->
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0"
                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50"/>
            <p class="mt-1 text-[11px] text-slate-400">Lower numbers appear first.</p>
          </div>

          <!-- Description -->
          <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Description</label>
            <textarea name="description" rows="3" placeholder="Short description of this category…"
                      class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50 resize-none">{{ old('description', $category->description ?? '') }}</textarea>
          </div>

          <!-- Active -->
          <div class="sm:col-span-2">
            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
              <div class="relative">
                <input type="checkbox" name="active" id="active" value="1" class="sr-only peer"
                       {{ old('active', $category->active ?? true) ? 'checked' : '' }}>
                <div class="w-10 h-5 bg-slate-200 rounded-full peer peer-checked:bg-gold transition"></div>
                <div class="absolute top-0.5 left-0.5 h-4 w-4 rounded-full bg-white shadow transition peer-checked:translate-x-5"></div>
              </div>
              <span class="text-sm font-medium text-slate-700">Active (visible on website)</span>
            </label>
          </div>

        </div>

        <div class="mt-8 flex items-center gap-3 pt-5 border-t border-slate-100">
          <button type="submit"
                  class="rounded-xl bg-navy px-6 py-2.5 text-sm font-bold text-white shadow hover:bg-navy-dark transition">
            {{ isset($category) ? 'Update Category' : 'Create Category' }}
          </button>
          <a href="{{ route('admin.categories.index') }}"
             class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-600 hover:border-slate-300 hover:text-slate-800 transition">
            Cancel
          </a>
        </div>
      </form>
    </div>
  </div>

@endsection

@section('scripts')
<script>
  // Live emoji preview
  const iconInput   = document.getElementById('icon-input');
  const iconPreview = document.getElementById('icon-preview');
  iconInput.addEventListener('input', () => {
    iconPreview.textContent = iconInput.value.trim() || '📂';
  });
</script>
@endsection
