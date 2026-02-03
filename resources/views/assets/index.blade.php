@extends('layouts.admin')

@section('title', 'Aset')
@section('header', 'Aset')
@section('subheader', 'Kelola aset dan peralatan rumah sakit')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6" x-data="{ 
                                        selected: [], 
                                        selectAll(checked) { 
                                            this.selected = checked ? [{{ implode(',', $assets->pluck('id')->toArray()) }}] : []; 
                                        } 
                                     }">
        <!-- Filters & Actions -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 space-y-4 md:space-y-0">
            <div class="w-full md:w-auto flex space-x-2">
                @can('create-assets')
                    <div class="flex space-x-2">
                        <a href="{{ route('assets.import.create') }}"
                            class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors flex items-center font-medium">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            Import
                        </a>
                        <a href="{{ route('assets.create') }}"
                            class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition-colors flex items-center font-medium">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Aset Baru
                        </a>
                    </div>
                @endcan

                <button type="button" class="md:hidden px-4 py-2 bg-gray-100 text-gray-700 rounded-lg"
                    onclick="document.getElementById('filter-panel').classList.toggle('hidden')">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </button>
            </div>

            <div class="hidden md:flex gap-2">
                @if(request('status') || request('category_id') || request('location_id') || request('search'))
                    <a href="{{ route('assets.index') }}"
                        class="px-3 py-2 bg-white border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 text-sm">
                        Clear Filters
                    </a>
                @endif

                <!-- Bulk Actions -->
                <div x-data="{ open: false }" class="relative" x-show="selected.length > 0" x-cloak>
                    <button @click="open = !open" type="button"
                        class="px-3 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 flex items-center shadow-sm">
                        <span class="mr-2">Bulk Actions (<span x-text="selected.length"></span>)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" @click.away="open = false"
                        class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-100 z-50">
                        <form action="{{ route('assets.bulk-destroy') }}" method="POST"
                            onsubmit="return confirm('Are you sure? This will delete selected assets permanently.')">
                            @csrf
                            @method('DELETE')
                            <template x-for="id in selected">
                                <input type="hidden" name="ids[]" :value="id">
                            </template>
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg">
                                Delete Selected
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <form action="{{ route('assets.index') }}" method="GET"
                class="w-full md:w-auto flex-1 md:ml-4 flex flex-col md:flex-row gap-2" x-data="{
                                                    query: '{{ request('search') }}',
                                                    suggestions: [],
                                                    loading: false,
                                                    showSuggestions: false,
                                                    fetch(value) {
                                                        if (value.length < 2) { this.suggestions = []; return; }
                                                        this.loading = true;
                                                        fetch(`{{ route('api.assets.search') }}?q=${value}`)
                                                            .then(res => res.json())
                                                            .then(data => {
                                                                this.suggestions = data;
                                                                this.showSuggestions = true;
                                                                this.loading = false;
                                                            });
                                                    },
                                                    select(asset) {
                                                         window.location.href = `/assets/${asset.id}`; // asset.id is asset_code in search controller?? No, wait. 
                                                         // Controller returns 'id' => asset_code. But route assets.show expects ID or implicit binding.
                                                         // Let's verify controller return. Controller returns 'id' as asset_code.
                                                         // Implicit binding uses ID by default unless overridden. 
                                                         // If I pass asset_code to assets.show route if it expects ID, it might fail.
                                                         // But index.blade.php uses route('assets.show', $asset) which uses ID.
                                                         // I should fix Search Controller to return Real ID for navigation.
                                                    }
                                                }">
                <div class="relative flex-1">
                    <input type="text" name="search" x-model="query" @input.debounce.300ms="fetch(query)"
                        @click.outside="showSuggestions = false" placeholder="Search assets..." {{-- Add autocomplete="off"
                        to prevent browser history overlapping --}} autocomplete="off"
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                    <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>

                    <!-- Suggestions Dropdown -->
                    <div x-show="showSuggestions && suggestions.length > 0"
                        class="absolute w-full mt-1 bg-white border border-gray-100 rounded-lg shadow-xl z-50 max-h-60 overflow-y-auto"
                        x-cloak>
                        <template x-for="item in suggestions">
                            <div @click="window.location.href = `/assets?search=${item.id}`"
                                class="px-4 py-2 hover:bg-sky-50 cursor-pointer border-b border-gray-50 last:border-0">
                                <div class="font-medium text-gray-900" x-text="item.name"></div>
                                <div class="text-xs text-gray-500 flex justify-between">
                                    <span x-text="item.text"></span>
                                    <span x-text="item.location"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <select name="category_id"
                    class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                    onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="location_id"
                    class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                    onchange="this.form.submit()">
                    <option value="">Semua Lokasi</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}" {{ request('location_id') == $location->id ? 'selected' : '' }}>
                            {{ $location->name }}
                        </option>
                    @endforeach
                </select>

                <select name="status"
                    class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                    onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Pemeliharaan
                    </option>
                    <option value="calibration" {{ request('status') == 'calibration' ? 'selected' : '' }}>Kalibrasi
                    </option>
                    <option value="quarantine" {{ request('status') == 'quarantine' ? 'selected' : '' }}>Karantina</option>
                    <option value="retired" {{ request('status') == 'retired' ? 'selected' : '' }}>Afdruk</option>
                </select>

                <select name="criticality"
                    class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                    onchange="this.form.submit()">
                    <option value="">Semua Prioritas</option>
                    <option value="critical" {{ request('criticality') == 'critical' ? 'selected' : '' }}>Kritis</option>
                    <option value="important" {{ request('criticality') == 'important' ? 'selected' : '' }}>Penting</option>
                    <option value="standard" {{ request('criticality') == 'standard' ? 'selected' : '' }}>Standar</option>
                    <option value="low" {{ request('criticality') == 'low' ? 'selected' : '' }}>Rendah</option>
                </select>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold">
                        <th class="px-6 py-4 w-10">
                            <input type="checkbox" @change="selectAll($event.target.checked)"
                                class="rounded border-gray-300 text-sky-600 focus:ring-sky-500">
                        </th>
                        <th class="px-6 py-4">Kode Aset / Nama</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Lokasi</th>
                        <th class="px-6 py-4">Kondisi</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($assets as $asset)
                                <tr class="hover:bg-gray-50 transition-colors cursor-pointer"
                                    onclick="window.location='{{ route('assets.show', $asset) }}'">
                                    <td class="px-6 py-4" onclick="event.stopPropagation()">
                                        <input type="checkbox" value="{{ $asset->id }}" x-model="selected"
                                            class="rounded border-gray-300 text-sky-600 focus:ring-sky-500">
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 flex items-center">
                                            {{ $asset->name }}
                                            @if($asset->criticality === 'critical')
                                                <span
                                                    class="ml-2 px-1.5 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-800 uppercase border border-red-200"
                                                    title="Critical Asset">Kritis</span>
                                            @elseif($asset->criticality === 'important')
                                                <span
                                                    class="ml-2 px-1.5 py-0.5 rounded text-[10px] font-bold bg-orange-100 text-orange-800 uppercase border border-orange-200"
                                                    title="Important Asset">Penting</span>
                                            @endif
                                        </div>
                                        <div class="text-xs text- font-mono bg-gray-100 px-2 py-0.5 rounded inline-block">
                                            {{ $asset->asset_code }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $asset->category?->name ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $asset->location?->name ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 text-xs font-semibold rounded-full 
                                                                                                                                                                                                                                                            {{ $asset->condition === 'good' ? 'bg-green-100 text-green-800' :
                        ($asset->condition === 'fair' ? 'bg-blue-100 text-blue-800' :
                            ($asset->condition === 'poor' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                                            {{ ucfirst($asset->condition) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @php
                                            $statusClasses = [
                                                'active' => 'badge-active',
                                                'borrowed' => 'badge-borrowed',
                                                'maintenance' => 'badge-maintenance',
                                                'calibration' => 'bg-purple-100 text-purple-800',
                                                'quarantine' => 'bg-orange-100 text-orange-800',
                                                'retired' => 'badge-retired',
                                            ];
                                            $statusClass = $statusClasses[$asset->status] ?? 'bg-gray-100 text-gray-800';
                                            
                                            $statusLabels = [
                                                'active' => 'Aktif',
                                                'borrowed' => 'Dipinjam',
                                                'maintenance' => 'Pemeliharaan',
                                                'calibration' => 'Kalibrasi',
                                                'quarantine' => 'Karantina',
                                                'retired' => 'Afdruk',
                                            ];
                                            $statusLabel = $statusLabels[$asset->status] ?? ucfirst($asset->status);
                                        @endphp
                                        <span class="px-2 py-1 text-xs font-bold rounded-full {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2" onclick="event.stopPropagation()">
                                        <a href="{{ route('assets.edit', $asset) }}"
                                            class="text-sky-600 hover:text-sky-800 font-medium text-sm">Edit</a>
                                    </td>
                                </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <x-empty-state title="Tidak ada aset ditemukan"
                                    message="Mulai dengan menambahkan aset baru ke inventaris Anda." action="Aset Baru"
                                    :action-url="route('assets.create')" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($assets->hasPages())
            <div class="mt-6">
                {{ $assets->links() }}
            </div>
        @endif
    </div>
@endsection