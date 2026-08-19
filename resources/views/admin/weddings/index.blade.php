@extends('admin.layout')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="font-serif text-2xl text-gray-900">Daftar Undangan</h1>
        <p class="text-gray-600">Kelola undangan pernikahan</p>
    </div>
    <a href="{{ route('admin.weddings.create') }}" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors">
        + Tambah Undangan
    </a>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    @if($weddings->isEmpty())
    <div class="p-8 text-center text-gray-500">
        Belum ada undangan. <a href="{{ route('admin.weddings.create') }}" class="text-amber-600 hover:underline">Buat yang pertama</a>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Mempelai</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($weddings as $wedding)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $wedding->groom_name }} & {{ $wedding->bride_name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <code class="text-sm text-gray-500">{{ $wedding->slug }}</code>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $wedding->wedding_date->format('d M Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        <a href="{{ route('admin.weddings.edit', $wedding) }}" class="text-amber-600 hover:underline">Edit</a>
                        <a href="{{ route('wedding.show', $wedding->slug) }}" target="_blank" class="text-blue-600 hover:underline">Lihat</a>
                        <form action="{{ route('admin.weddings.destroy', $wedding) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus undangan ini?')">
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
        {{ $weddings->links() }}
    </div>
    @endif
</div>
@endsection