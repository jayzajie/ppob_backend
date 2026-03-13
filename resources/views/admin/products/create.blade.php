@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800">Tambah Produk Baru</h1>
        <a href="{{ url()->previous() }}" class="text-slate-500 hover:text-blue-700 font-medium transition flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden max-w-2xl mx-auto">
        <div class="p-8">
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                
                <div class="space-y-6">
                    <!-- Product Code -->
                    <div>
                        <label for="code" class="block text-sm font-semibold text-slate-700 mb-2">Kode Produk</label>
                        <input type="text" name="code" id="code" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500" placeholder="Contoh: TELKOMP5000" value="{{ old('code') }}">
                         @error('code') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Provider Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama Provider</label>
                        <input type="text" name="name" id="name" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500" placeholder="Contoh: Telkomsel" value="{{ old('name') }}">
                         @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Description/Nominal -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi / Nominal</label>
                        <input type="text" name="description" id="description" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500" placeholder="Contoh: 5.000 atau 1 GB 1 HR" value="{{ old('description') }}">
                         @error('description') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Price -->
                    <div>
                        <label for="price" class="block text-sm font-semibold text-slate-700 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" id="price" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500" placeholder="0" value="{{ old('price') }}">
                         @error('price') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-slate-700 mb-2">Status</label>
                        <select name="status" id="status" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                            <option value="aktif">Aktif</option>
                            <option value="tidak aktif">Tidak Aktif</option>
                        </select>
                         @error('status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category" class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                        <select name="category" id="category" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                            <option value="Pulsa">Pulsa</option>
                            <option value="Paket Data">Paket Data</option>
                            <option value="Top Up">Top Up</option>
                            <option value="PLN">PLN</option>
                            <option value="PDAM">PDAM</option>
                        </select>
                         @error('category') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Type -->
                    <div>
                        <label for="type" class="block text-sm font-semibold text-slate-700 mb-2">Tipe Produk</label>
                        <select name="type" id="type" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                            <option value="daily">Daily (Pulsa/Data/TopUp)</option>
                            <option value="bills">Bills (Tagihan)</option>
                            <option value="entertainment">Entertainment</option>
                        </select>
                         @error('type') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 px-4 rounded-lg transition shadow-lg shadow-blue-700/30">
                            Simpan Produk
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
