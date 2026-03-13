@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('promo-codes.index') }}" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">Edit Kode Promo</h2>
    </div>

    <form action="{{ route('promo-codes.update', $promoCode->id) }}" method="POST" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label for="code" class="text-sm font-medium text-slate-700">Kode Promo <span class="text-red-500">*</span></label>
                <input type="text" name="code" id="code" value="{{ old('code', $promoCode->code) }}" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition uppercase" placeholder="Contoh: DISKON50">
                @error('code')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="space-y-2">
                <label for="description" class="text-sm font-medium text-slate-700">Deskripsi</label>
                <input type="text" name="description" id="description" value="{{ old('description', $promoCode->description) }}" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" placeholder="Contoh: Diskon spesial tahun baru">
                @error('description')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="type" class="text-sm font-medium text-slate-700">Tipe Diskon <span class="text-red-500">*</span></label>
                <select name="type" id="type" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                    <option value="fixed" {{ old('type', $promoCode->type) == 'fixed' ? 'selected' : '' }}>Nominal Tetap (Rp)</option>
                    <option value="percent" {{ old('type', $promoCode->type) == 'percent' ? 'selected' : '' }}>Persentase (%)</option>
                </select>
                @error('type')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="amount" class="text-sm font-medium text-slate-700">Nilai Diskon <span class="text-red-500">*</span></label>
                <input type="number" name="amount" id="amount" value="{{ old('amount', $promoCode->amount) }}" step="0.01" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" placeholder="Contoh: 5000 atau 10">
                @error('amount')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="valid_from" class="text-sm font-medium text-slate-700">Mulai Berlaku</label>
                <input type="datetime-local" name="valid_from" id="valid_from" value="{{ old('valid_from', $promoCode->valid_from) }}" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                @error('valid_from')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="valid_until" class="text-sm font-medium text-slate-700">Berakhir Pada</label>
                <input type="datetime-local" name="valid_until" id="valid_until" value="{{ old('valid_until', $promoCode->valid_until) }}" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                @error('valid_until')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="max_usage" class="text-sm font-medium text-slate-700">Batas Penggunaan Total</label>
                <input type="number" name="max_usage" id="max_usage" value="{{ old('max_usage', $promoCode->max_usage) }}" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" placeholder="Kosongkan jika tidak terbatas">
                @error('max_usage')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="max_usage_per_user" class="text-sm font-medium text-slate-700">Batas Per User</label>
                <input type="number" name="max_usage_per_user" id="max_usage_per_user" value="{{ old('max_usage_per_user') }}" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" placeholder="Kosongkan jika tidak terbatas">
                @error('max_usage_per_user')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex items-center gap-3 py-2 border-t border-slate-100 mt-4 pt-4">
            <div class="relative inline-block w-10 mr-2 align-middle select-none transition duration-200 ease-in">
                <input type="checkbox" name="is_active" id="is_active" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer" {{ old('is_active', $promoCode->is_active ? 'on' : 'off') === 'on' ? 'checked' : '' }}/>
                <label for="is_active" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
            </div>
            <label for="is_active" class="text-sm font-medium text-slate-700">Aktifkan Kode Promo ini?</label>
        </div>

        <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
            <a href="{{ route('promo-codes.index') }}" class="px-5 py-2 text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition font-medium">Batal</a>
            <button type="submit" class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-lg transition font-medium shadow-lg shadow-blue-700/20">Simpan Perubahan</button>
        </div>
    </form>
</div>

<style>
.toggle-checkbox:checked {
    right: 0;
    border-color: #3b82f6;
}
.toggle-checkbox:checked + .toggle-label {
    background-color: #3b82f6;
}
</style>
@endsection
