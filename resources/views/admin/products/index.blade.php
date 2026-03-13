@extends('layouts.admin')

@section('content')
    <div x-data="{ 
        showEditModal: false,
        priceModal: {
            id: null,
            name: '',
            original_price: 0,
            profit: 0,
            sell_price: 0
        },
        openPriceModal(product) {
            this.priceModal = {
                id: product.id,
                name: product.name,
                original_price: parseFloat(product.original_price),
                profit: parseFloat(product.profit),
                sell_price: parseFloat(product.price)
            };
            this.showEditModal = true;
        },
        calculatePrice() {
            this.priceModal.sell_price = this.priceModal.original_price + parseFloat(this.priceModal.profit || 0);
        }
    }">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-slate-800">Manajemen Produk & Sinkronisasi</h1>
            
            <form action="{{ route('products.sync') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    Sinkronisasi Digiflazz
                </button>
            </form>
        </div>

        @if(session('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative">
            {{ session('success') }}
        </div>
        @endif
        
        @if(session('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative">
            {{ session('error') }}
        </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
            <!-- Filters -->
            <div class="p-6 border-b border-slate-100 flex flex-wrap gap-4">
                <form method="GET" action="{{ route('products.index') }}" class="flex gap-4 w-full">
                    <select name="type" class="bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                        <option value="">Semua Tipe</option>
                        <option value="daily" {{ request('type') == 'daily' ? 'selected' : '' }}>Daily (Pulsa/Data)</option>
                        <option value="bills" {{ request('type') == 'bills' ? 'selected' : '' }}>Tagihan</option>
                        <option value="entertainment" {{ request('type') == 'entertainment' ? 'selected' : '' }}>Hiburan</option>
                    </select>
                    
                    <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-5 py-2.5">Filter</button>
                </form>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-800 font-semibold uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4">Produk</th>
                            <th class="px-6 py-4">Kode / Brand</th>
                            <th class="px-6 py-4 text-right">Harga Beli</th>
                            <th class="px-6 py-4 text-right bg-blue-50 text-blue-800">Margin/Profit</th>
                            <th class="px-6 py-4 text-right font-bold">Harga Jual</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($products as $product)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800">{{ $product->name }}</div>
                                <div class="text-xs text-slate-500">{{ $product->category }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="block text-xs font-mono bg-slate-100 px-2 py-1 rounded w-fit mb-1">{{ $product->code }}</span>
                                <span class="text-xs text-slate-500">{{ $product->brand ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 text-right text-slate-500">
                                Rp {{ number_format($product->original_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-blue-600 bg-blue-50/30">
                                + Rp {{ number_format($product->profit, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-slate-800">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($product->status == 'available' || $product->status == 'aktif')
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Aktif</span>
                                @else
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button @click="openPriceModal({{ $product }})" class="text-blue-600 hover:text-blue-800 font-medium text-xs border border-blue-200 hover:bg-blue-50 px-3 py-1.5 rounded-lg transition">
                                    Atur Harga
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                Belum ada data produk. Silahkan lakukan sinkronisasi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-slate-100">
                {{ $products->links() }}
            </div>
        </div>

        <!-- Price Modal -->
        <div x-show="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4" style="display: none;">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden" @click.away="showEditModal = false">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800">Atur Margin Keuntungan</h3>
                    <button @click="showEditModal = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <form :action="`{{ url('/products') }}/${priceModal.id}/price`" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-sm text-slate-500 mb-1">Nama Produk</label>
                        <div class="font-medium text-slate-800" x-text="priceModal.name"></div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Harga Beli (Asli)</label>
                            <div class="text-slate-700 bg-slate-100 px-3 py-2 rounded-lg font-mono text-sm">
                                Rp <span x-text="priceModal.original_price"></span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-blue-600 uppercase mb-1">Profit (Margin)</label>
                            <input type="number" name="profit" x-model="priceModal.profit" @input="calculatePrice()" class="w-full border-blue-200 focus:border-blue-500 focus:ring-blue-500 rounded-lg text-sm text-right font-bold text-blue-700">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-bold text-slate-800">Harga Jual Akhir</span>
                            <span class="text-xl font-bold text-green-600">
                                Rp <span x-text="priceModal.sell_price"></span>
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1 text-right">Harga yang akan tampil di aplikasi pengguna.</p>
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-blue-600/30 transition"> Simpan Harga </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
