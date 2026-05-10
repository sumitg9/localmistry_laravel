@extends('layouts.admin')

@section('title', isset($product) ? 'Edit Product' : 'Add Product')
@section('page-title', isset($product) ? 'Edit Product' : 'Add Product')

@section('content')

  <div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center gap-3">
      <a href="{{ route('admin.products.index') }}" class="text-slate-400 hover:text-navy transition">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
      </a>
      <h2 class="text-lg font-bold text-navy">{{ isset($product) ? 'Edit: ' . $product->name : 'Add New Product' }}</h2>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow p-6 sm:p-8">
      <form method="POST" enctype="multipart/form-data"
            action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if(isset($product)) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

          <!-- Name -->
          <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Product Name *</label>
            <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50 @error('name') border-red-400 @enderror"/>
            @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>

          <!-- Category -->
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Category *</label>
            <select name="category_id" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50 @error('category_id') border-red-400 @enderror">
              <option value="">— Select category —</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ (int) old('category_id', $product->category_id ?? 0) === $cat->id ? 'selected' : '' }}>
                  {{ $cat->icon ? $cat->icon . ' ' : '' }}{{ $cat->name }}
                </option>
              @endforeach
            </select>
            @error('category_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>

          <!-- Price -->
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Price (₹) *</label>
            <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" required min="0"
                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50 @error('price') border-red-400 @enderror"/>
            @error('price')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>

          <!-- Description -->
          <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Description *</label>
            <textarea name="description" rows="3" required
                      class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50 resize-none @error('description') border-red-400 @enderror">{{ old('description', $product->description ?? '') }}</textarea>
            @error('description')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>

          <!-- Rating -->
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Rating (1–5) *</label>
            <input type="number" name="rating" value="{{ old('rating', $product->rating ?? 5) }}" required min="1" max="5"
                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50"/>
            @error('rating')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>

          <!-- Badge -->
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Badge Label *</label>
            <input type="text" name="badge" value="{{ old('badge', $product->badge ?? '') }}" required maxlength="60"
                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50"/>
            @error('badge')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>

          <!-- Badge Class -->
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Badge CSS Class *</label>
            <select name="badge_class"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50">
              @foreach([
                'bg-gold/90 text-white'    => 'Gold',
                'bg-blue-600 text-white'   => 'Blue',
                'bg-green-600 text-white'  => 'Green',
                'bg-purple-600 text-white' => 'Purple',
                'bg-emerald-600 text-white'=> 'Emerald',
                'bg-navy text-white'       => 'Navy',
                'bg-orange-500 text-white' => 'Orange',
                'bg-red-600 text-white'    => 'Red',
              ] as $value => $label)
                <option value="{{ $value }}" {{ old('badge_class', $product->badge_class ?? '') === $value ? 'selected' : '' }}>
                  {{ $label }}
                </option>
              @endforeach
            </select>
          </div>

          <!-- Action button text -->
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Button Label *</label>
            <input type="text" name="action" value="{{ old('action', $product->action ?? 'Get a Quote') }}" required maxlength="60"
                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-gold/50"/>
          </div>

          <!-- SVG -->
          <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">SVG Icon (HTML)</label>
            <textarea name="svg" rows="4"
                      class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-700 font-mono focus:outline-none focus:ring-2 focus:ring-gold/50 resize-none">{{ old('svg', $product->svg ?? '') }}</textarea>
            <p class="mt-1 text-[11px] text-slate-400">Paste an inline SVG tag. Used as fallback when no image is uploaded.</p>
          </div>

          <!-- Image upload -->
          <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Product Image <span class="text-slate-400 font-normal">(JPG/PNG/WebP, max 2 MB)</span></label>

            @if(isset($product) && $product->image)
              <div class="mb-3 flex items-start gap-4">
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image) }}"
                     alt="{{ $product->name }}"
                     class="h-24 w-24 rounded-xl object-cover border border-slate-200 shadow-sm" id="current-img"/>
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

            <div class="relative flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 px-6 py-8 text-center hover:border-gold transition cursor-pointer" id="drop-zone">
              <svg class="h-8 w-8 text-slate-300 mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
              <p class="text-sm font-medium text-slate-500">Drop image here or <span class="text-gold">click to browse</span></p>
              <p class="text-xs text-slate-400 mt-1">PNG, JPG, WebP — max 2 MB</p>
              <input type="file" name="image" id="image-input" accept="image/*"
                     class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"/>
            </div>

            <!-- Preview -->
            <div id="image-preview-wrap" class="hidden mt-3 flex items-center gap-3">
              <img id="image-preview" src="" alt="Preview" class="h-20 w-20 rounded-xl object-cover border border-slate-200 shadow-sm"/>
              <div>
                <p class="text-xs font-medium text-slate-700" id="preview-name"></p>
                <p class="text-[11px] text-slate-400" id="preview-size"></p>
                <button type="button" id="clear-image" class="mt-1 text-xs text-red-500 hover:text-red-600">Remove</button>
              </div>
            </div>
            @error('image')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>

          <!-- Active -->
          <div class="sm:col-span-2 flex items-center gap-3">
            <input type="hidden" name="active" value="0"/>
            <input type="checkbox" id="active" name="active" value="1"
                   {{ old('active', $product->active ?? true) ? 'checked' : '' }}
                   class="h-4 w-4 rounded border-slate-300 text-gold focus:ring-gold/40"/>
            <label for="active" class="text-sm font-medium text-slate-700 cursor-pointer">Active (visible on website)</label>
          </div>

        </div>

        <div class="mt-8 flex items-center gap-3">
          <button type="submit"
                  class="rounded-xl bg-navy px-6 py-2.5 text-sm font-bold text-white shadow hover:bg-navy-dark transition">
            {{ isset($product) ? 'Update Product' : 'Create Product' }}
          </button>
          <a href="{{ route('admin.products.index') }}"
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
