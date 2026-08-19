@extends('admin.layout')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="font-serif text-2xl text-gray-900">Galeri - {{ $wedding->groom_name }} & {{ $wedding->bride_name }}</h1>
        <p class="text-gray-600">Kelola foto galeri pernikahan</p>
    </div>
    <a href="{{ route('admin.weddings.galleries.create', $wedding) }}" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors">
        + Tambah Foto
    </a>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    @if($galleries->isEmpty())
    <div class="p-8 text-center text-gray-500">
        Belum ada foto. <a href="{{ route('admin.weddings.galleries.create', $wedding) }}" class="text-amber-600 hover:underline">Tambah yang pertama</a>
    </div>
    @else
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 p-4">
        @foreach($galleries as $gallery)
        <div class="relative border border-gray-200 rounded-lg overflow-hidden">
            <img src="{{ $gallery->image_url }}" alt="{{ $gallery->caption }}" class="w-full h-40 object-cover">
            <div class="p-3">
                @if($gallery->caption)
                <p class="text-sm font-medium text-gray-900 line-clamp-1">{{ $gallery->caption }}</p>
                @endif
                <p class="text-xs text-gray-500">Urutan: {{ $gallery->sort_order }}</p>
                <div class="mt-2 flex space-x-2">
                    <a href="{{ route('admin.weddings.galleries.edit', [$wedding, $gallery]) }}" class="text-xs text-amber-600 hover:underline">Edit</a>
                    <form action="{{ route('admin.weddings.galleries.destroy', [$wedding, $gallery]) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus foto ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="px-6 py-4 border-t border-gray-200">
        {{ $galleries->links() }}
    </div>
    @endif
</div>
@endsection