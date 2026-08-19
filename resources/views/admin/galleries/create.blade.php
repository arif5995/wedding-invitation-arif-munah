@extends('admin.layout')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h1 class="font-serif text-2xl text-gray-900">{{ isset($gallery) ? 'Edit' : 'Tambah' }} Foto Galeri</h1>
        <p class="text-gray-600">Untuk undangan: {{ $wedding->groom_name }} & {{ $wedding->bride_name }}</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ isset($gallery) ? route('admin.weddings.galleries.update', [$wedding, $gallery]) : route('admin.weddings.galleries.store', $wedding) }}">
            @csrf
            @if(isset($gallery)) @method('PUT') @endif

            <div class="mb-6">
                <label for="image_url" class="block text-sm font-medium text-gray-700 mb-1">URL Foto <span class="text-red-500">*</span></label>
                <input type="url" id="image_url" name="image_url" value="{{ old('image_url', $gallery->image_url ?? '') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                    placeholder="https://example.com/image.jpg">
                @error('image_url')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="caption" class="block text-sm font-medium text-gray-700 mb-1">Caption</label>
                <input type="text" id="caption" name="caption" value="{{ old('caption', $gallery->caption ?? '') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                    placeholder="Deskripsi singkat foto">
            </div>

            <div class="mb-6">
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $gallery->sort_order ?? 0) }}" min="0"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Preview</label>
                <img id="preview" src="{{ old('image_url', $gallery->image_url ?? '') }}" alt="Preview" class="max-h-64 rounded-lg border border-gray-200">
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.weddings.galleries.index', $wedding) }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors">
                    {{ isset($gallery) ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('image_url').addEventListener('input', function() {
        document.getElementById('preview').src = this.value;
    });
</script>
@endpush
@endsection