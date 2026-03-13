@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800">Edit Produk</h1>
        <a href="{{ url()->previous() }}" class="text-slate-500 hover:text-blue-700 font-medium transition flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden max-w-2xl mx-auto">
        <div class="p-8">
            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Product Code -->
                    <div>
                        <label for="code" class="block text-sm font-semibold text-slate-700 mb-2">Kode Produk</label>
                        <input type="text" name="code" id="code" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500" value="{{ old('code', $product->code) }}">
                         @error('code') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Provider Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama Provider</label>
                        <input type="text" name="name" id="name" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500" value="{{ old('name', $product->name) }}">
                         @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Description/Nominal -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi / Nominal</label>
                        <input type="text" name="description" id="description" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500" value="{{ old('description', $product->description) }}">
                         @error('description') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Price -->
                    <div>
                        <label for="price" class="block text-sm font-semibold text-slate-700 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" id="price" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500" value="{{ old('price', $product->price) }}">
                         @error('price') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-slate-700 mb-2">Status</label>
                        <select name="status" id="status" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                            <option value="aktif" {{ old('status', $product->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="tidak aktif" {{ old('status', $product->status) == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                         @error('status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category" class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                        <select name="category" id="category" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                            @foreach(['Pulsa', 'Paket Data', 'Top Up', 'PLN', 'PDAM'] as $cat)
                                <option value="{{ $cat }}" {{ old('category', $product->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                         @error('category') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Type -->
                    <div>
                        <label for="type" class="block text-sm font-semibold text-slate-700 mb-2">Tipe Produk</label>
                        <select name="type" id="type" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                            <option value="daily" {{ old('type', $product->type) == 'daily' ? 'selected' : '' }}>Daily (Pulsa/Data/TopUp)</option>
                            <option value="bills" {{ old('type', $product->type) == 'bills' ? 'selected' : '' }}>Bills (Tagihan)</option>
                            <option value="entertainment" {{ old('type', $product->type) == 'entertainment' ? 'selected' : '' }}>Entertainment</option>
                        </select>
                         @error('type') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 px-4 rounded-lg transition shadow-lg shadow-blue-700/30">
                            Perbarui Produk
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
