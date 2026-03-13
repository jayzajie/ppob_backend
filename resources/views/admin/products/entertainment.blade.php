@extends('layouts.admin')

@section('content')
    <div x-data="{ 
        showCreateModal: false, 
        showEditModal: false,
        showMarkupModal: false,
        filterCategory: '',
        editProduct: {
            id: null,
            image: '',
            code: '',
            name: '', 
            description: '', 
            price: '',
            status: 'aktif',
            category: '',
            type: 'entertainment'
        }
    }">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-slate-800">Entertainment</h1>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
            <!-- Header & Actions -->
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-slate-800">Entertainment List</h2>
                
                <div class="flex flex-col sm:flex-row gap-3">
                    <!-- Search -->
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" placeholder="Search here..." class="pl-10 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none w-full sm:w-64 bg-slate-50">
                    </div>

                    <!-- Filter -->
                    <div class="relative">
                        <select x-model="filterCategory" class="appearance-none bg-slate-50 border border-slate-200 text-slate-700 py-2 px-4 pr-8 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                            <option value="">Filter Kategori</option>
                            <option value="Streaming">Streaming</option>
                            <option value="Games">Games</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-700">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                        </div>
                    </div>

                    <!-- Batch Actions -->
                    <div class="flex gap-2">
                        <form action="{{ route('products.update-status-all') }}" method="POST" onsubmit="return confirm('Aktifkan SEMUA produk (sesuai filter kategori)?');">
                            @csrf
                            <input type="hidden" name="type" value="entertainment">
                            <input type="hidden" name="status" value="aktif">
                            <input type="hidden" name="category" :value="filterCategory">
                            <button type="submit" class="px-3 py-2 bg-green-100 text-green-700 hover:bg-green-200 rounded-lg text-sm font-medium transition" title="Aktifkan Semua">
                                Aktifkan Semua
                            </button>
                        </form>
                        <form action="{{ route('products.update-status-all') }}" method="POST" onsubmit="return confirm('Non-aktifkan SEMUA produk (sesuai filter kategori)?');">
                            @csrf
                            <input type="hidden" name="type" value="entertainment">
                            <input type="hidden" name="status" value="tidak aktif">
                            <input type="hidden" name="category" :value="filterCategory">
                            <button type="submit" class="px-3 py-2 bg-red-100 text-red-700 hover:bg-red-200 rounded-lg text-sm font-medium transition" title="Non-aktifkan Semua">
                                Matikan Semua
                            </button>
                        </form>
                    </div>

                    <!-- Markup Button -->
                    <button @click="showMarkupModal = true" class="px-3 py-2 bg-purple-100 text-purple-700 hover:bg-purple-200 rounded-lg text-sm font-medium transition" title="Markup Harga">
                        Markup Harga
                    </button>

                    <!-- Add Button -->
                    <button @click="showCreateModal = true" class="flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Produk Baru
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-blue-700 text-white uppercase text-xs font-semibold">
                        <tr>
                            <th class="px-6 py-4 rounded-tl-lg">#</th>
                            <th class="px-6 py-4">Kode Produk</th>
                            <th class="px-6 py-4">Deskripsi</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4">Produk</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4 text-right">Harga (Rp)</th>
                            <th class="px-6 py-4 rounded-tr-lg text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($products as $index => $product)
                        <tr x-show="!filterCategory || filterCategory === '{{ $product->category }}'" @click="showEditModal = true; editProduct = {{ $product->toJson() }}" class="hover:bg-slate-50 transition cursor-pointer">
                            <td class="px-6 py-4 font-medium">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-medium text-slate-800">{{ $product->code }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <!-- Placeholder Icon based on name -->
                                    <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-xs font-bold text-slate-500 overflow-hidden">
                                         @if($product->image)
                                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-contain p-1">
                                         @elseif(Str::contains(strtolower($product->name), 'netflix'))
                                            <img src="https://assets.nflxext.com/us/ffe/siteui/common/icons/nficon2016.png" alt="Netflix" class="w-full h-full object-contain p-1">
                                         @elseif(Str::contains(strtolower($product->name), 'vidio'))
                                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5a/Vidio_logo_2020.svg/2560px-Vidio_logo_2020.svg.png" alt="Vidio" class="w-full h-full object-contain p-1">
                                         @elseif(Str::contains(strtolower($product->name), 'mobile legends'))
                                            <img src="https://play-lh.googleusercontent.com/LQqx7M0aH8Y5yYgq7xQx7g7x7x7x7x7x7x7x7x7x7x7x7x7x7x7x7x7x7x7x7x7x" alt="MLBB" class="w-full h-full object-contain p-1">
                                         @elseif(Str::contains(strtolower($product->name), 'free fire'))
                                            <img src="https://play-lh.googleusercontent.com/LQqx7M0aH8Y5yYgq7xQx7g7x7x7x7x7x7x7x7x7x7x7x7x7x7x7x7x7x7x7x7x7x" alt="FF" class="w-full h-full object-contain p-1">
                                         @else
                                            {{ substr($product->name, 0, 1) }}
                                         @endif
                                    </div>
                                    <span class="font-medium text-slate-700">{{ $product->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if(strtolower($product->status) == 'aktif')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-blue-600 font-medium">{{ $product->description }}</td>
                             <td class="px-6 py-4 text-slate-600">{{ $product->category }}</td>
                            <td class="px-6 py-4 text-right font-semibold text-slate-700">
                                {{ number_format($product->price, 2, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center flex items-center justify-center gap-2" @click.stop>
                                 <button @click="showEditModal = true; editProduct = {{ $product->toJson() }}" class="text-blue-600 hover:text-blue-800 p-1 rounded hover:bg-blue-50 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-red-600 p-1 rounded hover:bg-red-50 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                                Data produk tidak ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Create Modal -->
        <div x-show="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-slate-900/50 backdrop-blur-sm p-4"  style="display: none;">
            <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl transform" @click.away="showCreateModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
                
                <!-- Header -->
                <div class="flex items-center justify-between p-6 pb-2">
                    <h3 class="text-2xl font-bold text-slate-900">Tambah Produk di <span class="text-blue-600">Entertainment</span></h3>
                    <button @click="showCreateModal = false" class="text-slate-400 hover:text-slate-600 transition p-2 border border-slate-200 rounded-full hover:bg-slate-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <!-- Body -->
                <div class="p-6 pt-2">
                   <form action="{{ route('products.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="entertainment">

                        <div class="space-y-4">
                            <!-- Image URL -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Gambar</label>
                                <div class="flex gap-2">
                                    <input type="text" name="image" placeholder="Masukkan Tautan" class="flex-1 bg-slate-50 border-none rounded-lg py-3 px-4 text-slate-700 placeholder-slate-400 focus:ring-2 focus:ring-blue-500 outline-none">
                                    <button type="button" class="bg-blue-600 text-white font-bold px-6 py-3 rounded-lg text-sm uppercase tracking-wider hover:bg-blue-700 transition">Submit</button>
                                </div>
                            </div>

                            <!-- Product Code -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Kode Produk</label>
                                <input type="text" name="code" placeholder="Masukkan Kode Produk" class="w-full bg-slate-50 border-none rounded-lg py-3 px-4 text-slate-700 placeholder-slate-400 focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>

                            <!-- Name/Description -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Deskripsi</label>
                                <input type="text" name="name" placeholder="Tambahkan Nama Produk" class="w-full bg-slate-50 border-none rounded-lg py-3 px-4 text-slate-700 placeholder-slate-400 focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>

                            <!-- Status Toggle -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Status</label>
                                <div class="flex items-center gap-3">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="status" value="aktif" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                    <span class="text-sm font-medium text-slate-700">Aktif</span>
                                </div>
                            </div>

                            <!-- Nominal/Description -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Nominal</label>
                                <input type="text" name="description" placeholder="Masukkan Nominal Produk yang akan ditambahkan" class="w-full bg-slate-50 border-none rounded-lg py-3 px-4 text-slate-700 placeholder-slate-400 focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>
                            
                            <!-- Category -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Kategori</label>
                                <select name="category" class="w-full bg-slate-50 border-none rounded-lg py-3 px-4 text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none appearance-none">
                                    <option value="" disabled selected>Pilih Disini</option>
                                    <option value="Streaming">Streaming</option>
                                    <option value="Games">Games</option>
                                </select>
                            </div>

                            <!-- Price -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Harga (RP)</label>
                                <input type="number" name="price" placeholder="Tambahkan Harga Produknya" class="w-full bg-slate-50 border-none rounded-lg py-3 px-4 text-slate-700 placeholder-slate-400 focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>
                        </div>

                        <!-- Footer Buttons -->
                        <div class="flex gap-4 mt-8">
                            <button type="reset" class="flex-1 py-3 px-4 rounded-xl border-2 border-slate-300 text-slate-500 font-bold text-sm tracking-wide uppercase hover:bg-slate-50 transition">Ulangi</button>
                            <button type="submit" class="flex-1 py-3 px-4 rounded-xl bg-blue-600 text-white font-bold text-sm tracking-wide uppercase hover:bg-blue-700 shadow-lg shadow-blue-600/30 transition">Simpan</button>
                        </div>
                   </form>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-show="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-slate-900/50 backdrop-blur-sm p-4" style="display: none;">
            <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl transform" @click.away="showEditModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
                
                <!-- Header -->
                <div class="flex items-center justify-between p-6 pb-2">
                    <h3 class="text-2xl font-bold text-slate-900">Ubah Data <span class="text-blue-600">Entertainment</span></h3>
                    <button @click="showEditModal = false" class="text-slate-400 hover:text-slate-600 transition p-2 border border-slate-200 rounded-full hover:bg-slate-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <!-- Body -->
                <div class="p-6 pt-2">
                   <form :action="`{{ url('/products') }}/${editProduct.id}`" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="type" value="entertainment">

                        <div class="space-y-4">
                            <!-- Image URL -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Gambar</label>
                                <div class="flex gap-2">
                                    <input type="text" name="image" x-model="editProduct.image" placeholder="Masukkan Tautan" class="flex-1 bg-slate-50 border-none rounded-lg py-3 px-4 text-slate-700 placeholder-slate-400 focus:ring-2 focus:ring-blue-500 outline-none">
                                    <button type="button" class="bg-blue-600 text-white font-bold px-6 py-3 rounded-lg text-sm uppercase tracking-wider hover:bg-blue-700 transition">Submit</button>
                                </div>
                            </div>

                            <!-- Product Code -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Kode Produk</label>
                                <input type="text" name="code" x-model="editProduct.code" class="w-full bg-slate-50 border-none rounded-lg py-3 px-4 text-slate-700 placeholder-slate-400 focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>

                            <!-- Name/Description -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Deskripsi</label>
                                <input type="text" name="name" x-model="editProduct.name" class="w-full bg-slate-50 border-none rounded-lg py-3 px-4 text-slate-700 placeholder-slate-400 focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>

                            <!-- Status Toggle -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Status</label>
                                <div class="flex items-center gap-3">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="hidden" name="status" value="tidak aktif">
                                        <input type="checkbox" name="status" value="aktif" class="sr-only peer" :checked="editProduct.status === 'aktif'">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                    <span class="text-sm font-medium text-slate-700">Aktif</span>
                                </div>
                            </div>

                            <!-- Nominal/Description -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Nominal</label>
                                <input type="text" name="description" x-model="editProduct.description" class="w-full bg-slate-50 border-none rounded-lg py-3 px-4 text-slate-700 placeholder-slate-400 focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>
                            
                            <!-- Category -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Kategori</label>
                                <select name="category" x-model="editProduct.category" class="w-full bg-slate-50 border-none rounded-lg py-3 px-4 text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none appearance-none">
                                    <option value="Streaming">Streaming</option>
                                    <option value="Games">Games</option>
                                </select>
                            </div>

                            <!-- Price -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Harga (RP)</label>
                                <input type="number" name="price" x-model="editProduct.price" class="w-full bg-slate-50 border-none rounded-lg py-3 px-4 text-slate-700 placeholder-slate-400 focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>
                        </div>

                        <!-- Footer Buttons -->
                        <div class="flex gap-4 mt-8">
                            <button type="reset" @click="showEditModal = false" class="flex-1 py-3 px-4 rounded-xl border-2 border-slate-300 text-slate-500 font-bold text-sm tracking-wide uppercase hover:bg-slate-50 transition">Batal</button>
                            <button type="submit" class="flex-1 py-3 px-4 rounded-xl bg-blue-600 text-white font-bold text-sm tracking-wide uppercase hover:bg-blue-700 shadow-lg shadow-blue-600/30 transition">Simpan</button>
                        </div>
                   </form>
                </div>
            </div>
        </div>

        <!-- Markup Modal -->
        <div x-show="showMarkupModal" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-slate-900/50 backdrop-blur-sm p-4" style="display: none;">
            <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl transform" @click.away="showMarkupModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
                
                <!-- Header -->
                <div class="flex items-center justify-between p-6 pb-2">
                    <h3 class="text-xl font-bold text-slate-900">Markup Harga Massal</h3>
                    <button @click="showMarkupModal = false" class="text-slate-400 hover:text-slate-600 transition p-2 border border-slate-200 rounded-full hover:bg-slate-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <!-- Body -->
                <div class="p-6 pt-4">
                   <form action="{{ route('products.bulk-markup') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengubah harga produk terpilih?');">
                        @csrf
                        <input type="hidden" name="type" value="entertainment">
                        <input type="hidden" name="category" :value="filterCategory">

                        <div class="space-y-4">
                            <!-- Markup Type -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Tipe Markup</label>
                                <select name="markup_type" class="w-full bg-slate-50 border-none rounded-lg py-3 px-4 text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none appearance-none">
                                    <option value="fixed">Nominal Tetap (Rp)</option>
                                    <option value="percent">Persentase (%)</option>
                                </select>
                            </div>

                            <!-- Amount -->
                            <div>
                                <label class="block text-sm font-bold text-slate-800 mb-2">Jumlah Markup</label>
                                <input type="number" name="amount" placeholder="Contoh: 1000 atau 10" class="w-full bg-slate-50 border-none rounded-lg py-3 px-4 text-slate-700 placeholder-slate-400 focus:ring-2 focus:ring-blue-500 outline-none" required min="0" step="0.01">
                                <p class="text-xs text-slate-500 mt-1">Masukkan angka saja. Untuk persen, masukkan misal 10 untuk 10%.</p>
                            </div>
                        </div>

                        <!-- Footer Buttons -->
                        <div class="flex gap-4 mt-8">
                            <button type="button" @click="showMarkupModal = false" class="flex-1 py-3 px-4 rounded-xl border-2 border-slate-300 text-slate-500 font-bold text-sm tracking-wide uppercase hover:bg-slate-50 transition">Batal</button>
                            <button type="submit" class="flex-1 py-3 px-4 rounded-xl bg-purple-600 text-white font-bold text-sm tracking-wide uppercase hover:bg-purple-700 shadow-lg shadow-purple-600/30 transition">Terapkan</button>
                        </div>
                   </form>
                </div>
            </div>
        </div>

    </div>
@endsection
