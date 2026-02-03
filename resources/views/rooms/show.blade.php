@extends('layouts.admin')

@section('title', $room->name)

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="sm:flex sm:items-center sm:justify-between mb-8">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-900">{{ $room->name }}</h1>
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $room->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $room->is_active ? 'Aktif' : 'Non-Aktif' }}
                    </span>
                </div>
                <p class="mt-2 text-sm text-gray-700">Detail informasi dan jadwal ruangan.</p>
            </div>
            <div class="mt-4 sm:mt-0 space-x-2">
                <a href="{{ route('rooms.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                    &larr; Kembali
                </a>
                <!-- Button Peminjaman (Nanti) -->
                @if($room->is_active && auth()->user()->hasPermission(\App\Models\Permission::CREATE_BOOKINGS))
                    {{-- <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}"
                        class="inline-flex items-center px-4 py-2 bg-sky-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-sky-500 trigger-booking-modal">
                        Pinjam Ruangan
                    </a> --}}
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Room Details -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="h-64 w-full bg-gray-200">
                        @if($room->photo_path)
                            <img src="{{ asset('storage/' . $room->photo_path) }}" alt="{{ $room->name }}"
                                class="h-full w-full object-cover">
                        @else
                            <div class="flex items-center justify-center h-full text-gray-400">
                                <svg class="h-20 w-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <h3 class="font-semibold text-lg text-gray-900 mb-4">Informasi Ruangan</h3>
                        <dl class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Kapasitas</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $room->capacity }} Orang</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Deskripsi</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $room->description ?: '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-2">Fasilitas</dt>
                                <dd class="text-sm text-gray-900">
                                    @if($room->facilities->count() > 0)
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($room->facilities as $facility)
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-sky-100 text-sky-800">
                                                    {{ $facility->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-gray-400 italic">Tidak ada fasilitas khusus</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Schedule / Calendar Placeholder -->
            <div class="lg:col-span-2">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="font-semibold text-lg text-gray-900 mb-4">Jadwal Ruangan</h3>

                        <div class="border rounded-md p-8 text-center text-gray-500 bg-gray-50">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p>Kalender peminjaman akan ditampilkan di sini.</p>
                            <p class="text-xs mt-1">(Modul Booking belum diimplementasikan)</p>
                        </div>

                        {{-- @include('rooms.partials.calendar') --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection