@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800">Tambah Transaksi Baru</h1>
        <a href="{{ route('transactions.index') }}" class="text-slate-500 hover:text-blue-700 font-medium transition flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden max-w-2xl mx-auto">
        <div class="p-8">
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf
                
                <div class="space-y-6">
                    <!-- User -->
                    <div>
                        <label for="user_id" class="block text-sm font-semibold text-slate-700 mb-2">Pengguna</label>
                        <select name="user_id" id="user_id" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih Pengguna</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                        @error('user_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Product Code -->
                    <div>
                        <label for="product_code" class="block text-sm font-semibold text-slate-700 mb-2">Kode Produk</label>
                        <input type="text" name="product_code" id="product_code" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500" placeholder="Contoh: PLNP10000">
                         @error('product_code') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Amount -->
                    <div>
                        <label for="amount" class="block text-sm font-semibold text-slate-700 mb-2">Total Pembayaran (Rp)</label>
                        <input type="number" name="amount" id="amount" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500" placeholder="0">
                         @error('amount') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Payment Status -->
                    <div>
                        <label for="payment_status" class="block text-sm font-semibold text-slate-700 mb-2">Status Pembayaran</label>
                        <select name="payment_status" id="payment_status" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                            <option value="terbayar">Terbayar</option>
                            <option value="tidak terbayar">Tidak Terbayar</option>
                        </select>
                         @error('payment_status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label for="payment_method" class="block text-sm font-semibold text-slate-700 mb-2">Metode Pembayaran</label>
                         <select name="payment_method" id="payment_method" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                            <option value="Gopay">Gopay</option>
                            <option value="Ovo">Ovo</option>
                            <option value="Transfer Bank (BRI)">Transfer Bank (BRI)</option>
                            <option value="Transfer Bank (BNI)">Transfer Bank (BNI)</option>
                            <option value="Transfer Bank (BCA)">Transfer Bank (BCA)</option>
                        </select>
                         @error('payment_method') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Transaction Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-slate-700 mb-2">Status Transaksi</label>
                        <select name="status" id="status" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                            <option value="dibuat">Dibuat</option>
                            <option value="diperbarui">Diperbarui</option>
                            <option value="dihapus">Dihapus</option>
                        </select>
                         @error('status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 px-4 rounded-lg transition shadow-lg shadow-blue-700/30">
                            Simpan Transaksi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
