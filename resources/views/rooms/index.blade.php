@extends('layouts.admin')

@section('title', 'Daftar Ruangan')

@section('content')
    <div class="px-4 py-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold text-gray-900">Daftar Ruangan</h1>
                <p class="mt-2 text-sm text-gray-700">Manajemen ruangan dan fasilitas untuk peminjaman.</p>
            </div>
            @if(auth()->user()->hasPermission(\App\Models\Permission::MANAGE_ROOMS))
                <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <a href="{{ route('rooms.create') }}"
                        class="block rounded-md bg-sky-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-sky-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                        Tambah Ruangan
                    </a>
                </div>
            @endif
        </div>
        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($rooms as $room)
                <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-100 flex flex-col">
                    <div class="relative h-48 w-full bg-gray-200">
                        @if($room->photo_path)
                            <img src="{{ asset('storage/' . $room->photo_path) }}" alt="{{ $room->name }}"
                                class="h-full w-full object-cover">
                        @else
                            <div class="flex items-center justify-center h-full text-gray-400">
                                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                        <div class="absolute top-2 right-2">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $room->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $room->is_active ? 'Aktif' : 'Non-Aktif' }}
                            </span>
                        </div>
                    </div>
                    <div class="px-4 py-4 flex-1">
                        <h3 class="text-lg font-medium text-gray-900 truncate">{{ $room->name }}</h3>
                        <p class="mt-1 text-sm text-gray-500 line-clamp-2">{{ $room->description }}</p>
                        <div class="mt-4 flex items-center text-sm text-gray-500">
                            <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Kapasitas: {{ $room->capacity }} Orang
                        </div>
                        <div class="mt-2 flex flex-wrap gap-1">
                            @foreach($room->facilities->take(3) as $facility)
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ $facility->name }}
                                </span>
                            @endforeach
                            @if($room->facilities->count() > 3)
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-50 text-gray-500">
                                    +{{ $room->facilities->count() - 3 }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-4 sm:px-6 border-t border-gray-100 flex justify-between items-center">
                        <a href="{{ route('rooms.show', $room) }}" class="text-sm font-medium text-sky-600 hover:text-sky-500">
                            Lihat Detail <span aria-hidden="true">&rarr;</span>
                        </a>
                        @if(auth()->user()->hasPermission(\App\Models\Permission::MANAGE_ROOMS))
                            <div class="flex space-x-2">
                                <a href="{{ route('rooms.edit', $room) }}" class="text-gray-400 hover:text-gray-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus ruangan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-600">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada ruangan</h3>
                    <p class="mt-1 text-sm text-gray-500">Belum ada ruangan yang ditambahkan.</p>
                    @if(auth()->user()->hasPermission(\App\Models\Permission::MANAGE_ROOMS))
                        <div class="mt-6">
                            <a href="{{ route('rooms.create') }}"
                                class="inline-flex items-center rounded-md bg-sky-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                                </svg>
                                Tambah Ruangan
                            </a>
                        </div>
                    @endif
                </div>
            @endforelse
        </div>
    </div>
@endsection