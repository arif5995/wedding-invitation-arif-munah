@extends('admin.layout')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h1 class="font-serif text-2xl text-gray-900">{{ isset($wedding) ? 'Edit' : 'Buat' }} Undangan</h1>
        <p class="text-gray-600">Isi data undangan pernikahan</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ isset($wedding) ? route('admin.weddings.update', $wedding) : route('admin.weddings.store') }}">
            @csrf
            @if(isset($wedding)) @method('PUT') @endif

            <div class="mb-6">
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug URL <span class="text-red-500">*</span></label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $wedding->slug ?? '') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                    placeholder="contoh: arif-munah">
                <p class="mt-1 text-sm text-gray-500">Hanya huruf, angka, dan strip. Digunakan untuk URL: domain.com/slug-ini</p>
                @error('slug')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="groom_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Mempelei Pria <span class="text-red-500">*</span></label>
                    <input type="text" id="groom_name" name="groom_name" value="{{ old('groom_name', $wedding->groom_name ?? '') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                    @error('groom_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="bride_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Mempelai Wanita <span class="text-red-500">*</span></label>
                    <input type="text" id="bride_name" name="bride_name" value="{{ old('bride_name', $wedding->bride_name ?? '') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                    @error('bride_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="groom_parents" class="block text-sm font-medium text-gray-700 mb-1">Orang Tua Mempelei Pria</label>
                    <textarea id="groom_parents" name="groom_parents" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent">{{ old('groom_parents', $wedding->groom_parents ?? '') }}</textarea>
                </div>

                <div>
                    <label for="bride_parents" class="block text-sm font-medium text-gray-700 mb-1">Orang Tua Mempelai Wanita</label>
                    <textarea id="bride_parents" name="bride_parents" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent">{{ old('bride_parents', $wedding->bride_parents ?? '') }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="wedding_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pernikahan <span class="text-red-500">*</span></label>
                    <input type="date" id="wedding_date" name="wedding_date" value="{{ old('wedding_date', $wedding->wedding_date ? $wedding->wedding_date->format('Y-m-d') : '') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                    @error('wedding_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cover_image" class="block text-sm font-medium text-gray-700 mb-1">Cover Image (URL)</label>
                    <input type="url" id="cover_image" name="cover_image" value="{{ old('cover_image', $wedding->cover_image ?? '') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                        placeholder="https://example.com/image.jpg">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="hero_image" class="block text-sm font-medium text-gray-700 mb-1">Hero Image (URL)</label>
                    <input type="url" id="hero_image" name="hero_image" value="{{ old('hero_image', $wedding->hero_image ?? '') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                        placeholder="https://example.com/image.jpg">
                </div>

                <div>
                    <label for="music_url" class="block text-sm font-medium text-gray-700 mb-1">Musik Background (URL)</label>
                    <input type="url" id="music_url" name="music_url" value="{{ old('music_url', $wedding->music_url ?? '') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                        placeholder="https://example.com/music.mp3">
                </div>
            </div>

            <div class="mb-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent">{{ old('description', $wedding->description ?? '') }}</textarea>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.weddings.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors">
                    {{ isset($wedding) ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection