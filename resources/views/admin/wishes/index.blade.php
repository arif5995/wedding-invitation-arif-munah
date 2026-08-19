@extends('admin.layout')

@section('content')
<div class="mb-6">
    <h1 class="font-serif text-2xl text-gray-900">Kelola Ucapan & Doa</h1>
    <p class="text-gray-600">Lihat dan kelola ucapan tamu</p>
</div>

<!-- Filters -->
<div class="bg-white shadow rounded-lg p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <div>
            <label for="attendance" class="block text-sm font-medium text-gray-700 mb-1">Filter Kehadiran</label>
            <select id="attendance" name="attendance" class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                <option value="">Semua</option>
                <option value="hadir" {{ request('attendance') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                <option value="tidak_hadir" {{ request('attendance') === 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                <option value="ragu" {{ request('attendance') === 'ragu' ? 'selected' : '' }}>Masih Ragu</option>
            </select>
        </div>
        <div class="flex-1 min-w-[200px]">
            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari Nama</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                placeholder="Cari nama tamu...">
        </div>
        <div class="flex items-end">
            <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors">Filter</button>
            <a href="{{ route('admin.wishes.index') }}" class="ml-2 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">Reset</a>
        </div>
    </form>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    @if($wishes->isEmpty())
    <div class="p-8 text-center text-gray-500">
        Belum ada ucapan.
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Undangan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kehadiran</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ucapan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($wishes as $wish)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $wish->guest_name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $wish->wedding->groom_name }} & {{ $wish->wedding->bride_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            @if($wish->attendance === 'hadir') bg-green-100 text-green-800
                            @elseif($wish->attendance === 'tidak_hadir') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800 @endif">
                            @if($wish->attendance === 'hadir') Hadir
                            @elseif($wish->attendance === 'tidak_hadir') Tidak Hadir
                            @else Masih Ragu @endif
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $wish->message }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $wish->created_at->format('d M Y H:i') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <form action="{{ route('admin.wishes.destroy', $wish) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus ucapan ini?')">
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
        {{ $wishes->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection