@extends('admin.layout')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h1 class="font-serif text-2xl text-gray-900">{{ isset($gift) ? 'Edit' : 'Tambah' }} Rekening Hadiah</h1>
        <p class="text-gray-600">Untuk undangan: {{ $wedding->groom_name }} & {{ $wedding->bride_name }}</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ isset($gift) ? route('admin.weddings.gifts.update', [$wedding, $gift]) : route('admin.weddings.gifts.store', $wedding) }}">
            @csrf
            @if(isset($gift)) @method('PUT') @endif

            <div class="mb-6">
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Tipe <span class="text-red-500">*</span></label>
                <select id="type" name="type" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                    <option value="bank" {{ old('type', $gift->type ?? '') === 'bank' ? 'selected' : '' }}>Bank</option>
                    <option value="ewallet" {{ old('type', $gift->type ?? '') === 'ewallet' ? 'selected' : '' }}>E-Wallet (DANA, OVO, GoPay, dll)</option>
                </select>
                @error('type')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Bank / E-Wallet <span class="text-red-500">*</span></label>
                <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name', $gift->bank_name ?? '') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                    placeholder="Contoh: Bank BCA, DANA, OVO, GoPay">
                @error('bank_name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Nomor Rekening <span class="text-red-500">*</span></label>
                    <input type="text" id="account_number" name="account_number" value="{{ old('account_number', $gift->account_number ?? '') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent font-mono"
                        placeholder="1234567890">
                    @error('account_number')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="account_holder" class="block text-sm font-medium text-gray-700 mb-1">Atas Nama <span class="text-red-500">*</span></label>
                    <input type="text" id="account_holder" name="account_holder" value="{{ old('account_holder', $gift->account_holder ?? '') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                        placeholder="Muhammad Arif">
                    @error('account_holder')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $gift->sort_order ?? 0) }}" min="0"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent">
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.weddings.gifts.index', $wedding) }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors">
                    {{ isset($gift) ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection