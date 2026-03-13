@extends('layouts.admin')

@section('content')
<div x-data="{ 
    showModal: false,
    editMode: false,
    form: {
        id: null,
        name: '',
        username: '',
        api_key: '',
        production_key: '',
        webhook_secret: '',
        mode: 'development'
    },
    openModal(provider = null) {
        this.showModal = true;
        if (provider) {
            this.editMode = true;
            this.form.id = provider.id;
            this.form.name = provider.name;
            this.form.username = provider.username;
            this.form.api_key = provider.api_key;
            this.form.production_key = provider.production_key;
            this.form.webhook_secret = provider.webhook_secret;
            this.form.mode = provider.mode;
        } else {
            this.editMode = false;
            this.form.id = null;
            this.form.name = '';
            this.form.username = '';
            this.form.api_key = '';
            this.form.production_key = '';
            this.form.webhook_secret = '';
            this.form.mode = 'development';
        }
    }
}">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800">API Integration</h1>
        <button @click="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Tambah Provider
        </button>
    </div>

    @if(session('success'))
    <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-800">Daftar Provider API</h2>
            <p class="text-slate-500 text-sm mt-1">Kelola koneksi ke berbagai layanan PPOB (Digiflazz, dll).</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-800 font-semibold uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Nama Provider</th>
                        <th class="px-6 py-4">Username</th>
                        <th class="px-6 py-4">Mode</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($providers as $provider)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-medium text-slate-800">{{ $provider->name }}</td>
                        <td class="px-6 py-4">{{ $provider->username ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $provider->mode === 'production' ? 'bg-red-50 text-red-700 border border-red-100' : 'bg-blue-50 text-blue-700 border border-blue-100' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $provider->mode === 'production' ? 'bg-red-600' : 'bg-blue-600' }}"></span>
                                {{ ucfirst($provider->mode) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $provider->is_active ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $provider->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right flex justify-end gap-2">
                            <button @click="openModal({{ $provider }})" class="text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                            <form action="{{ route('settings.api.destroy', $provider->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus provider ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            Belum ada provider API yang dikonfigurasi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div x-show="showModal" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
         x-transition.opacity
         style="display: none;">
        
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl overflow-hidden transform transition-all"
             @click.away="showModal = false">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-800" x-text="editMode ? 'Edit Provider' : 'Tambah Provider'"></h3>
                <button @click="showModal = false" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <form :action="editMode ? '{{ url('settings/api-providers') }}/'+form.id : '{{ route('settings.api.store') }}'" method="POST" class="p-6">
                @csrf
                <input type="hidden" name="_method" :value="editMode ? 'PUT' : 'POST'">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-1">Nama Provider</label>
                        <input type="text" name="name" x-model="form.name" class="w-full border-slate-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Digiflazz" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Username</label>
                        <input type="text" name="username" x-model="form.username" class="w-full border-slate-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Webhook Secret</label>
                        <input type="text" name="webhook_secret" x-model="form.webhook_secret" class="w-full border-slate-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Development Key</label>
                        <input type="text" name="api_key" x-model="form.api_key" class="w-full border-slate-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Production Key</label>
                        <input type="text" name="production_key" x-model="form.production_key" class="w-full border-slate-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Mode API</label>
                        <div class="flex items-center gap-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="mode" value="development" x-model="form.mode" class="form-radio text-blue-600 focus:ring-blue-500">
                                <span class="text-sm font-medium text-slate-700">Development</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="mode" value="production" x-model="form.mode" class="form-radio text-red-600 focus:ring-red-500">
                                <span class="text-sm font-medium text-slate-700">Production</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" @click="showModal = false" class="px-4 py-2 text-slate-600 hover:text-slate-800 font-medium">Batal</button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-bold shadow-lg shadow-blue-600/30 transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
