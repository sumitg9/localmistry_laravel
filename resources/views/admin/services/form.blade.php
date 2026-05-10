@extends('layouts.admin')

@section('title', isset($service) ? 'Edit Service' : 'Add Service')
@section('page-title', isset($service) ? 'Edit Service' : 'Add Service')

@section('content')

  <div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center gap-3">
      <a href="{{ route('admin.services.index') }}" class="text-slate-400 hover:text-navy transition">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
      </a>
      <h2 class="text-lg font-bold text-navy">{{ isset($service) ? 'Edit: ' . $service->name : 'Add New Service' }}</h2>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow p-6 sm:p-8">
      <form method="POST" enctype="multipart/form-data"
            action="{{ isset($service) ? route('admin.services.update', $service) : route('admin.services.store') }}">
        @csrf
        @if(isset($service)) @method('PUT') @endif

        <div class="space-y-5">

          <!-- Name -->
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Service Name *</label>
            <input type="text" name="name" value="{{ old('name', $service->name ?? '') }}" required
                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50 @error('name') border-red-400 @enderror"/>
            @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>

          <!-- Description -->
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Description *</label>
            <textarea name="description" rows="3" required
                      class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50 resize-none @error('description') border-red-400 @enderror">{{ old('description', $service->description ?? '') }}</textarea>
            @error('description')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>

          <!-- Icon (SVG path) -->
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Icon SVG Path <span class="text-slate-400 font-normal">(value of the <code>d</code> attribute)</span></label>
            <textarea name="icon" rows="3"
                      class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-mono text-slate-700 focus:outline-none focus:ring-2 focus:ring-gold/50 resize-none">{{ old('icon', $service->icon ?? '') }}</textarea>
            <p class="mt-1 text-[11px] text-slate-400">Used as fallback when no image is uploaded.</p>

            <!-- Live preview -->
            <div class="mt-3 flex items-center gap-3">
              <div id="icon-preview" class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50">
                <svg class="h-8 w-8 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                  <path id="preview-path" d="{{ old('icon', $service->icon ?? 'M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5') }}"/>
                </svg>
              </div>
              <p class="text-xs text-slate-400">Live SVG preview</p>
            </div>
          </div>

          <!-- Image upload -->
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Service Image <span class="text-slate-400 font-normal">(JPG/PNG/WebP, max 2 MB)</span></label>

            @if(isset($service) && $service->image)
              <div class="mb-3 flex items-start gap-4">
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($service->image) }}"
                     alt="{{ $service->name }}"
                     class="h-20 w-20 rounded-xl object-cover border border-slate-200 shadow-sm" id="current-img"/>
                <div>
                  <p class="text-xs text-slate-500 mb-1.5">Current image</p>
                  <label class="flex items-center gap-2 cursor-pointer text-xs text-red-500 hover:text-red-600">
                    <input type="checkbox" name="remove_image" value="1" id="remove_image"
                           class="h-3.5 w-3.5 rounded border-slate-300 text-red-500"/>
                    Remove current image
                  </label>
                </div>
              </div>
            @endif

            <div class="relative flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 px-6 py-6 text-center hover:border-gold transition cursor-pointer" id="drop-zone">
              <svg class="h-7 w-7 text-slate-300 mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
              <p class="text-sm font-medium text-slate-500">Drop image or <span class="text-gold">click to browse</span></p>
              <p class="text-xs text-slate-400 mt-0.5">PNG, JPG, WebP — max 2 MB</p>
              <input type="file" name="image" id="image-input" accept="image/*"
                     class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"/>
            </div>

            <div id="image-preview-wrap" class="hidden mt-3 flex items-center gap-3">
              <img id="image-preview" src="" alt="Preview" class="h-16 w-16 rounded-xl object-cover border border-slate-200 shadow-sm"/>
              <div>
                <p class="text-xs font-medium text-slate-700" id="preview-name"></p>
                <p class="text-[11px] text-slate-400" id="preview-size"></p>
                <button type="button" id="clear-image" class="mt-1 text-xs text-red-500 hover:text-red-600">Remove</button>
              </div>
            </div>
            @error('image')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>

          <!-- Sort order -->
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Sort Order *</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 10) }}" required min="0"
                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50"/>
            <p class="mt-1 text-[11px] text-slate-400">Lower numbers appear first on the website.</p>
          </div>

          <!-- Active -->
          <div class="flex items-center gap-3 pt-1">
            <input type="hidden" name="active" value="0"/>
            <input type="checkbox" id="active" name="active" value="1"
                   {{ old('active', $service->active ?? true) ? 'checked' : '' }}
                   class="h-4 w-4 rounded border-slate-300 text-gold focus:ring-gold/40"/>
            <label for="active" class="text-sm font-medium text-slate-700 cursor-pointer">Active (visible on website)</label>
          </div>

        </div>

        <div class="mt-8 flex items-center gap-3">
          <button type="submit"
                  class="rounded-xl bg-navy px-6 py-2.5 text-sm font-bold text-white shadow hover:bg-navy-dark transition">
            {{ isset($service) ? 'Update Service' : 'Create Service' }}
          </button>
          <a href="{{ route('admin.services.index') }}"
             class="rounded-xl border border-slate-200 px-6 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
            Cancel
          </a>
        </div>

      </form>
    </div>
  </div>

@endsection

@section('scripts')
<script>
  const iconInput   = document.querySelector('textarea[name="icon"]');
  const previewPath = document.getElementById('preview-path');
  iconInput?.addEventListener('input', () => {
    if (previewPath) previewPath.setAttribute('d', iconInput.value || 'M12 2L2 7l10 5 10-5-10-5z');
  });

  (function () {
    const input   = document.getElementById('image-input');
    const preview = document.getElementById('image-preview');
    const wrap    = document.getElementById('image-preview-wrap');
    const name    = document.getElementById('preview-name');
    const size    = document.getElementById('preview-size');
    const clear   = document.getElementById('clear-image');
    const dropZone= document.getElementById('drop-zone');
    const removeChk = document.getElementById('remove_image');
    const currentImg = document.getElementById('current-img');

    input?.addEventListener('change', () => showPreview(input.files[0]));
    clear?.addEventListener('click', () => { input.value = ''; wrap.classList.add('hidden'); dropZone.classList.remove('hidden'); });

    removeChk?.addEventListener('change', () => {
      if (currentImg) currentImg.style.opacity = removeChk.checked ? '.3' : '1';
    });

    function showPreview(file) {
      if (!file) return;
      preview.src = URL.createObjectURL(file);
      name.textContent  = file.name;
      size.textContent  = (file.size / 1024 / 1024).toFixed(2) + ' MB';
      wrap.classList.remove('hidden');
      dropZone.classList.add('hidden');
    }
  })();
</script>
@endsection
