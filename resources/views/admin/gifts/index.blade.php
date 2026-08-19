@extends('admin.layout')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="font-serif text-2xl text-gray-900">Wedding Gift - {{ $wedding->groom_name }} & {{ $wedding->bride_name }}</h1>
        <p class="text-gray-600">Kelola informasi rekening hadiah</p>
    </div>
    <a href="{{ route('admin.weddings.gifts.create', $wedding) }}" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors">
        + Tambah Rekening
    </a>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    @if($gifts->isEmpty())
    <div class="p-8 text-center text-gray-500">
        Belum ada rekening. <a href="{{ route('admin.weddings.gifts.create', $wedding) }}" class="text-amber-600 hover:underline">Tambah yang pertama</a>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Bank/E-Wallet</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Rekening</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Atas Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($gifts as $gift)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            @if($gift->type === 'bank') bg-blue-100 text-blue-800
                            @else bg-pink-100 text-pink-800 @endif">
                            {{ ucfirst($gift->type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $gift->bank_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">{{ $gift->account_number }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $gift->account_holder }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $gift->sort_order }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        <a href="{{ route('admin.weddings.gifts.edit', [$wedding, $gift]) }}" class="text-amber-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.weddings.gifts.destroy', [$wedding, $gift]) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus rekening ini?')">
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
        {{ $gifts->links() }}
    </div>
    @endif
</div>
@endsection