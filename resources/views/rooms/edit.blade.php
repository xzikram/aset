@extends('layouts.admin')

@section('title', 'Edit Ruangan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Ruangan</h1>
            <p class="mt-2 text-sm text-gray-700">Perbarui informasi ruangan.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('rooms.index') }}"
                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                &larr; Kembali
            </a>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
            <form action="{{ route('rooms.update', $room) }}" method="POST" enctype="multipart/form-data" onsubmit="return validateUploadSize()">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <div>
                            <x-input-label for="name" value="Nama Ruangan" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                :value="old('name', $room->name)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="capacity" value="Kapasitas (Orang)" />
                            <x-text-input id="capacity" name="capacity" type="number" min="1" class="mt-1 block w-full"
                                :value="old('capacity', $room->capacity)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('capacity')" />
                        </div>

                        <div>
                            <x-input-label for="description" value="Deskripsi" />
                            <textarea id="description" name="description" rows="4"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $room->description) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <div>
                            <x-input-label for="photo" value="Foto Ruangan" />
                            @if($room->photo_path)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $room->photo_path) }}" alt="Preview" class="h-32 w-auto object-cover rounded-md border text-sm text-gray-400">
                                </div>
                            @endif
                            <input id="photo" name="photo" type="file" accept="image/*"
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100" 
                                onchange="validateFileSize(this)"/>
                            <p class="mt-1 text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah foto. Maks: 3MB</p>
                            <p id="file-error" class="mt-1 text-xs text-red-600 hidden">Ukuran file terlalu besar. Maksimum 3MB.</p>
                            <x-input-error class="mt-2" :messages="$errors->get('photo')" />
                        </div>

                        <script>
                        function validateFileSize(input) {
                            const max = 3 * 1024 * 1024; // 3MB
                            const errorMsg = document.getElementById('file-error');
                            if (input.files && input.files[0]) {
                                if (input.files[0].size > max) {
                                    errorMsg.classList.remove('hidden');
                                    input.value = ''; // Clear input
                                } else {
                                    errorMsg.classList.add('hidden');
                                }
                            }
                        }
                        
                        function validateUploadSize() {
                            const input = document.getElementById('photo');
                            if (input && input.files && input.files[0]) {
                                if (input.files[0].size > 3 * 1024 * 1024) {
                                    alert('Ukuran file terlalu besar! Harap unggah foto di bawah 3MB.');
                                    return false;
                                }
                            }
                            return true;
                        }
                        </script>

                        <div>
                            <span class="block text-sm font-medium text-gray-700 mb-2">Fasilitas Tersedia</span>
                            <div class="grid grid-cols-2 gap-2 bg-gray-50 p-4 rounded-md border border-gray-200 max-h-60 overflow-y-auto">
                                @forelse($facilities as $facility)
                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input id="facility-{{ $facility->id }}" name="facilities[]"
                                                value="{{ $facility->id }}" type="checkbox"
                                                class="focus:ring-sky-500 h-4 w-4 text-sky-600 border-gray-300 rounded"
                                                {{ in_array($facility->id, old('facilities', $room->facilities->pluck('id')->toArray())) ? 'checked' : '' }}>
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="facility-{{ $facility->id }}"
                                                class="font-medium text-gray-700 select-none cursor-pointer">{{ $facility->name }}</label>
                                            @if($facility->description)
                                                <p class="text-gray-500 text-xs">{{ $facility->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-500 col-span-2">Belum ada fasilitas master.</p>
                                @endforelse
                            </div>
                            <x-input-error class="mt-2" :messages="$errors->get('facilities')" />
                        </div>

                         <div>
                           <x-input-label for="is_active" value="Status" />
                           <select id="is_active" name="is_active" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-sky-500 focus:border-sky-500 sm:text-sm rounded-md">
                               <option value="1" {{ old('is_active', $room->is_active) == '1' ? 'selected' : '' }}>Aktif</option>
                               <option value="0" {{ old('is_active', $room->is_active) == '0' ? 'selected' : '' }}>Non-Aktif (Maintenance)</option>
                           </select>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
