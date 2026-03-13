@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Manajemen Transaksi</h1>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="mb-4 bg-green-50 text-green-700 p-4 rounded-lg text-sm border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <!-- Header & Actions -->
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="text-lg font-bold text-slate-800">Data Transaksi</h2>
            
            <div class="flex flex-col sm:flex-row gap-3">
                <!-- Search -->
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" placeholder="Search here..." class="pl-10 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none w-full sm:w-64">
                </div>

                <!-- Add Button -->
                <a href="{{ route('transactions.create') }}" class="flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Data
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-blue-700 text-white uppercase text-xs font-semibold">
                    <tr>
                        <th class="px-6 py-4 rounded-tl-lg">#</th>
                        <th class="px-6 py-4">Email Pengguna</th>
                        <th class="px-6 py-4">Kode Produk</th>
                        <th class="px-6 py-4 text-right">Total Pembayaran (Rp)</th>
                        <th class="px-6 py-4 text-center">Status Pembayaran</th>
                        <th class="px-6 py-4">Metode Pembayaran</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Tanggal Pembayaran</th>
                        <th class="px-6 py-4 rounded-tr-lg text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $index => $transaction)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-medium">{{ $transactions->firstItem() + $index }}</td>
                        <td class="px-6 py-4 font-medium text-slate-800">{{ $transaction->user->email ?? 'Deleted User' }}</td>
                        <td class="px-6 py-4">{{ $transaction->product_code }}</td>
                        <td class="px-6 py-4 text-right font-semibold text-blue-600">
                            {{ number_format($transaction->amount, 2, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if(strtolower($transaction->payment_status) == 'terbayar')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                    Terbayar
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                                    Tidak Terbayar
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $transaction->payment_method }}</td>
                        <td class="px-6 py-4 text-center">
                            @php
                                $statusColors = [
                                    'dibuat' => 'bg-green-100 text-green-800 border-green-200',
                                    'diperbarui' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'dihapus' => 'bg-red-100 text-red-800 border-red-200',
                                ];
                                $colorClass = $statusColors[strtolower($transaction->status)] ?? 'bg-slate-100 text-slate-800 border-slate-200';
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $colorClass }}">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </td>
                         <td class="px-6 py-4 text-right text-slate-500">
                            {{ $transaction->paid_at ? \Carbon\Carbon::parse($transaction->paid_at)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-right flex items-center justify-end gap-2">
                             <a href="{{ route('transactions.edit', $transaction->id) }}" class="text-blue-600 hover:text-blue-800 p-1 rounded hover:bg-blue-50 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 p-1 rounded hover:bg-red-50 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-slate-400">
                            Data transaksi tidak ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-6 border-t border-slate-100">
            {{ $transactions->links() }}
        </div>
    </div>
@endsection
