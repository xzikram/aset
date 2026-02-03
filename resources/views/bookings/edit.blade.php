@extends('layouts.admin')

@section('title', 'Edit Peminjaman')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Peminjaman</h1>
            <p class="mt-2 text-sm text-gray-700">Ubah detail peminjaman ruangan.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('bookings.show', $booking) }}"
                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                &larr; Kembali
            </a>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
             <form action="{{ route('bookings.update', $booking) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <x-input-label for="room_id" value="Pilih Ruangan" />
                        <select id="room_id" name="room_id" required
                            class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-sky-500 focus:border-sky-500 sm:text-sm rounded-md">
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}" {{ old('room_id', $booking->room_id) == $room->id ? 'selected' : '' }}>
                                    {{ $room->name }} (kapasitas {{ $room->capacity }} orang)
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('room_id')" />
                        <p class="mt-1 text-xs text-gray-500">Mengubah ruangan akan memicu pengecekan ulang ketersediaan jadwal.</p>
                    </div>

                    <div>
                        <x-input-label for="title" value="Judul Kegiatan" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                            :value="old('title', $booking->title)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('title')" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="start_time" value="Waktu Mulai" />
                            <x-text-input id="start_time" name="start_time" type="datetime-local" class="mt-1 block w-full"
                                :value="old('start_time', $booking->start_time->format('Y-m-d\TH:i'))" required />
                            <x-input-error class="mt-2" :messages="$errors->get('start_time')" />
                        </div>

                        <div>
                            <x-input-label for="end_time" value="Waktu Selesai" />
                            <x-text-input id="end_time" name="end_time" type="datetime-local" class="mt-1 block w-full"
                                :value="old('end_time', $booking->end_time->format('Y-m-d\TH:i'))" required />
                            <x-input-error class="mt-2" :messages="$errors->get('end_time')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="description" value="Deskripsi / Catatan Tambahan" />
                        <textarea id="description" name="description" rows="3"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $booking->description) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('description')" />
                    </div>

                    <div class="flex items-center justify-end gap-4">
                        <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
