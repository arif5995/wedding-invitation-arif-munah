@extends('admin.layout')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="font-serif text-2xl text-gray-900">Cerita Cinta - {{ $wedding->groom_name }} & {{ $wedding->bride_name }}</h1>
        <p class="text-gray-600">Kelola timeline cerita cinta</p>
    </div>
    <a href="{{ route('admin.weddings.stories.create', $wedding) }}" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors">
        + Tambah Cerita
    </a>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    @if($stories->isEmpty())
    <div class="p-8 text-center text-gray-500">
        Belum ada cerita. <a href="{{ route('admin.weddings.stories.create', $wedding) }}" class="text-amber-600 hover:underline">Tambah yang pertama</a>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($stories as $story)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $story->event_date->format('Y') }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $story->title }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $story->event_date->format('d M Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $story->sort_order }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        <a href="{{ route('admin.weddings.stories.edit', [$wedding, $story]) }}" class="text-amber-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.weddings.stories.destroy', [$wedding, $story]) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus cerita ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-gray-200">
        {{ $stories->links() }}
    </div>
    @endif
</div>
@endsection