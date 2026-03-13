@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800">Edit Transaksi</h1>
        <a href="{{ route('transactions.index') }}" class="text-slate-500 hover:text-blue-700 font-medium transition flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden max-w-2xl mx-auto">
        <div class="p-8">
            <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- User -->
                    <div>
                        <label for="user_id" class="block text-sm font-semibold text-slate-700 mb-2">Pengguna</label>
                        <select name="user_id" id="user_id" class="w-full rounded-lg border-slate-200 bg-slate-100 text-slate-500 cursor-not-allowed" disabled>
                            <option value="{{ $transaction->user_id }}">{{ $transaction->user->name }} ({{ $transaction->user->email }})</option>
                        </select>
                        <p class="text-xs text-slate-400 mt-1">Pengguna tidak dapat diubah setelah transaksi dibuat.</p>
                    </div>

                    <!-- Product Code -->
                    <div>
                        <label for="product_code" class="block text-sm font-semibold text-slate-700 mb-2">Kode Produk</label>
                        <input type="text" name="product_code" id="product_code" value="{{ old('product_code', $transaction->product_code) }}" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                         @error('product_code') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Amount -->
                    <div>
                        <label for="amount" class="block text-sm font-semibold text-slate-700 mb-2">Total Pembayaran (Rp)</label>
                        <input type="number" name="amount" id="amount" value="{{ old('amount', $transaction->amount) }}" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                         @error('amount') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Payment Status -->
                    <div>
                        <label for="payment_status" class="block text-sm font-semibold text-slate-700 mb-2">Status Pembayaran</label>
                        <select name="payment_status" id="payment_status" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                            <option value="terbayar" {{ old('payment_status', $transaction->payment_status) == 'terbayar' ? 'selected' : '' }}>Terbayar</option>
                            <option value="tidak terbayar" {{ old('payment_status', $transaction->payment_status) == 'tidak terbayar' ? 'selected' : '' }}>Tidak Terbayar</option>
                        </select>
                         @error('payment_status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label for="payment_method" class="block text-sm font-semibold text-slate-700 mb-2">Metode Pembayaran</label>
                         <select name="payment_method" id="payment_method" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                            @foreach(['Gopay', 'Ovo', 'Transfer Bank (BRI)', 'Transfer Bank (BNI)', 'Transfer Bank (BCA)'] as $method)
                                <option value="{{ $method }}" {{ old('payment_method', $transaction->payment_method) == $method ? 'selected' : '' }}>{{ $method }}</option>
                            @endforeach
                        </select>
                         @error('payment_method') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Transaction Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-slate-700 mb-2">Status Transaksi</label>
                        <select name="status" id="status" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                            @foreach(['dibuat', 'diperbarui', 'dihapus'] as $status)
                                <option value="{{ $status }}" {{ old('status', $transaction->status) == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                         @error('status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 px-4 rounded-lg transition shadow-lg shadow-blue-700/30">
                            Perbarui Transaksi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
