@extends('layouts.admin')

@section('title', 'Products')
@section('page-title', 'Products')

@section('content')

  <div class="flex items-center justify-between mb-6">
    <div>
      <h2 class="text-lg font-bold text-navy">All Products</h2>
      <p class="text-xs text-slate-400 mt-0.5">{{ $products->total() }} total products</p>
    </div>
    <a href="{{ route('admin.products.create') }}"
       class="inline-flex items-center gap-2 rounded-xl bg-navy px-4 py-2.5 text-xs font-bold text-white shadow hover:bg-navy-dark transition">
      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
      Add Product
    </a>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow overflow-hidden">
    @if($products->isEmpty())
      <p class="px-6 py-16 text-center text-sm text-slate-400">No products yet. <a href="{{ route('admin.products.create') }}" class="text-gold font-semibold">Create one →</a></p>
    @else
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wide">
          <tr>
            <th class="px-5 py-3 text-left font-semibold">Product</th>
            <th class="px-5 py-3 text-left font-semibold">Category</th>
            <th class="px-5 py-3 text-left font-semibold">Price</th>
            <th class="px-5 py-3 text-left font-semibold">Rating</th>
            <th class="px-5 py-3 text-left font-semibold">Status</th>
            <th class="px-5 py-3 text-right font-semibold">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach($products as $product)
          <tr class="hover:bg-slate-50 transition">
            <td class="px-5 py-3.5">
              <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-400 overflow-hidden">
                  @if($product->image)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image) }}"
                         alt="{{ $product->name }}" class="h-full w-full object-cover"/>
                  @else
                    {!! $product->svg ?? '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-4 0v2M8 7V5a2 2 0 0 1 4 0"/></svg>' !!}
                  @endif
                </div>
                <div>
                  <p class="font-semibold text-navy leading-tight">{{ $product->name }}</p>
                  <p class="text-xs text-slate-400 truncate max-w-[180px]">{{ $product->description }}</p>
                </div>
              </div>
            </td>
            <td class="px-5 py-3.5">
              <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium capitalize text-slate-600">{{ $product->category }}</span>
            </td>
            <td class="px-5 py-3.5 font-semibold text-navy">₹{{ number_format($product->price) }}</td>
            <td class="px-5 py-3.5 text-amber-500 text-sm">{{ str_repeat('★', $product->rating) }}{{ $product->rating < 5 ? '☆' : '' }}</td>
            <td class="px-5 py-3.5">
              <form method="POST" action="{{ route('admin.products.toggle', $product) }}">
                @csrf @method('PATCH')
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold transition
                               {{ $product->active ? 'bg-green-50 text-green-700 hover:bg-green-100' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' }}">
                  <span class="h-1.5 w-1.5 rounded-full {{ $product->active ? 'bg-green-500' : 'bg-slate-400' }}"></span>
                  {{ $product->active ? 'Active' : 'Inactive' }}
                </button>
              </form>
            </td>
            <td class="px-5 py-3.5 text-right">
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('admin.products.edit', $product) }}"
                   class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600 hover:border-gold hover:text-gold transition">
                  <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                  Edit
                </a>
                <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                      onsubmit="return confirm('Delete this product?')">
                  @csrf @method('DELETE')
                  <button type="submit"
                          class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600 hover:border-red-400 hover:text-red-500 transition">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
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

    @if($products->hasPages())
      <div class="border-t border-slate-100 px-5 py-4">
        {{ $products->links() }}
      </div>
    @endif
    @endif
  </div>

@endsection
