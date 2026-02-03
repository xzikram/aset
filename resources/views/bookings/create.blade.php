@extends('layouts.admin')

@section('title', 'Buat Peminjaman')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="sm:flex sm:items-center sm:justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Buat Peminjaman Baru</h1>
                <p class="mt-2 text-sm text-gray-700">Isi formulir untuk mengajukan peminjaman ruangan.</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <a href="{{ route('bookings.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                    &larr; Kembali
                </a>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <form action="{{ route('bookings.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <x-input-label for="room_id" value="Pilih Ruangan" />
                            <select id="room_id" name="room_id" required
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-sky-500 focus:border-sky-500 sm:text-sm rounded-md">
                                <option value="">-- Pilih Ruangan --</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                        {{ $room->name }} (kapasitas {{ $room->capacity }} orang)
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('room_id')" />
                            <p class="mt-1 text-xs text-gray-500">Hanya ruangan aktif yang ditampilkan.</p>
                        </div>

                        <div>
                            <x-input-label for="title" value="Judul Kegiatan" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                                :value="old('title')" required placeholder="Contoh: Rapat Koordinasi Bulanan" />
                            <x-input-error class="mt-2" :messages="$errors->get('title')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="start_time" value="Waktu Mulai" />
                                <x-text-input id="start_time" name="start_time" type="datetime-local"
                                    class="mt-1 block w-full" :value="old('start_time')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('start_time')" />
                            </div>

                            <div>
                                <x-input-label for="end_time" value="Waktu Selesai" />
                                <x-text-input id="end_time" name="end_time" type="datetime-local" class="mt-1 block w-full"
                                    :value="old('end_time')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('end_time')" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="description" value="Deskripsi / Catatan Tambahan" />
                            <textarea id="description" name="description" rows="3"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                placeholder="Tujuan peminjaman, peralatan tambahan yg dibutuhkan, dll.">{{ old('description') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-blue-700">
                                        Pastikan jadwal tidak bentrok dengan peminjaman lain. Sistem akan otomatis menolak
                                        jika ada jadwal yang tumpang tindih.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <x-primary-button>{{ __('Ajukan Peminjaman') }}</x-primary-button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Schedule Preview Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const roomSelect = document.getElementById('room_id');
            const startTimeInput = document.getElementById('start_time');
            // Create container for preview
            const previewContainer = document.createElement('div');
            previewContainer.id = 'schedule-preview';
            previewContainer.className = 'mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200 hidden';

            // Insert after room selection
            roomSelect.closest('div').appendChild(previewContainer);

            function fetchSchedule() {
                const roomId = roomSelect.value;
                if (!roomId) {
                    previewContainer.classList.add('hidden');
                    return;
                }

                // Get date from start_time if available, else use today
                let dateParam = '';
                if (startTimeInput.value) {
                    dateParam = `&date=${startTimeInput.value}`;
                }

                previewContainer.innerHTML = '<p class="text-sm text-gray-500 animate-pulse">Memuat jadwal...</p>';
                previewContainer.classList.remove('hidden');

                fetch(`{{ route('bookings.availability') }}?room_id=${roomId}${dateParam}`)
                    .then(response => response.json())
                    .then(data => {
                        let html = `<h3 class="text-sm font-bold text-gray-700 mb-2">Jadwal Ruangan (${data.date}):</h3>`;

                        if (data.bookings.length === 0) {
                            html += '<p class="text-xs text-green-600 italic">Tidak ada peminjaman lain hari ini.</p>';
                        } else {
                            html += '<ul class="space-y-2">';
                            data.bookings.forEach(booking => {
                                html += `
                                        <li class="flex items-start text-xs border-l-2 border-indigo-400 pl-2">
                                            <div class="flex-1">
                                                <span class="font-bold text-gray-900">${booking.start_time} - ${booking.end_time}</span>
                                                <span class="text-gray-600"> : ${booking.title}</span>
                                                <div class="text-gray-400 text-[10px] mt-0.5">Oleh: ${booking.user_name}</div>
                                            </div>
                                        </li>
                                    `;
                            });
                            html += '</ul>';
                        }
                        previewContainer.innerHTML = html;
                    })
                    .catch(err => {
                        console.error(err);
                        previewContainer.innerHTML = '<p class="text-xs text-red-500">Gagal memuat jadwal.</p>';
                    });
            }

            roomSelect.addEventListener('change', fetchSchedule);
            startTimeInput.addEventListener('change', fetchSchedule); // Update if date changes
        });
    </script>
@endsection