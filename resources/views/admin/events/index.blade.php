@extends('admin.layout')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="font-serif text-2xl text-gray-900">Acara - {{ $wedding->groom_name }} & {{ $wedding->bride_name }}</h1>
        <p class="text-gray-600">Kelola jadwal acara pernikahan</p>
    </div>
    <a href="{{ route('admin.weddings.events.create', $wedding) }}" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors">
        + Tambah Acara
    </a>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    @if($events->isEmpty())
    <div class="p-8 text-center text-gray-500">
        Belum ada acara. <a href="{{ route('admin.weddings.events.create', $wedding) }}" class="text-amber-600 hover:underline">Tambah yang pertama</a>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tempat</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($events as $event)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            @if($event->type === 'akad') bg-blue-100 text-blue-800
                            @else bg-pink-100 text-pink-800 @endif">
                            {{ ucfirst($event->type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $event->title }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $event->event_date->format('d M Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @if($event->start_time)
                        {{ $event->start_time->format('H:i') }} @if($event->end_time) - {{ $event->end_time->format('H:i') }} @endif
                        @else - @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $event->venue ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        <a href="{{ route('admin.weddings.events.edit', [$wedding, $event]) }}" class="text-amber-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.weddings.events.destroy', [$wedding, $event]) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus acara ini?')">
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
        {{ $events->links() }}
    </div>
    @endif
</div>
@endsection