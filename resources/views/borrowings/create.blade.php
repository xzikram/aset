@extends('layouts.admin')

@section('title', 'Check Out Asset')
@section('header', 'Check Out Asset')
@section('subheader', 'Assign asset to a user')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('borrowings.store') }}" method="POST">
            @csrf

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
                <!-- Asset Selection (Searchable) -->
                <div class="relative">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Asset</label>
                    <div class="relative">
                        <input type="text" id="asset_search"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 pl-10"
                            placeholder="Type to search asset by Name or Code..." autocomplete="off"
                            value="{{ $asset ? $asset->asset_code . ' - ' . $asset->name : '' }}">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <!-- Hidden Input for Actual Code Submission -->
                        <input type="hidden" name="asset_code" id="asset_code" value="{{ $asset->asset_code ?? '' }}"
                            required>

                        <!-- Dropdown Results -->
                        <div id="asset_results"
                            class="hidden absolute z-10 w-full mt-1 bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm">
                            <!-- Results populated by JS -->
                        </div>
                    </div>
                    <!-- Display Selected Asset Info -->
                    <div id="asset_info" class="mt-2 {{ $asset ? '' : 'hidden' }}">
                        <div class="p-3 bg-sky-50 rounded-lg border border-sky-100 flex items-center justify-between">
                            <div>
                                <span id="display_name" class="font-medium text-sky-900">{{ $asset->name ?? '' }}</span>
                                <div id="display_meta" class="text-xs text-sky-700">
                                    {{ $asset ? ($asset->category->name . ' • ' . $asset->location->name) : '' }}
                                </div>
                            </div>
                            <span id="display_status"
                                class="text-xs font-bold text-sky-600 uppercase bg-white px-2 py-1 rounded border border-sky-200">
                                {{ $asset->status ?? 'Active' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Borrower Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Borrower (User)</label>
                        <select name="borrower_id" id="borrower_id" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                            <option value="">Select User...</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" data-dept="{{ $user->department->name ?? '' }}"
                                    data-name="{{ $user->name }}" {{ old('borrower_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Department / Unit</label>
                        <select name="borrowing_unit" id="borrowing_unit" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                            <option value="">Select Department...</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->name }}" {{ old('borrowing_unit') == $dept->name ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Responsible Person</label>
                        <input type="text" name="responsible_person" id="responsible_person"
                            value="{{ old('responsible_person') }}" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                            placeholder="Full Name">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Expected Return Date</label>
                        <input type="date" name="expected_return_at"
                            value="{{ old('expected_return_at', now()->addDay()->format('Y-m-d')) }}" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Purpose (Optional)</label>
                    <textarea name="purpose" rows="2"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">{{ old('purpose') }}</textarea>
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('borrowings.index') }}"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="px-6 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600">Check
                        Out</button>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Auto-fill logic
                const borrowerSelect = document.getElementById('borrower_id');
                const deptInput = document.getElementById('borrowing_unit');
                const respInput = document.getElementById('responsible_person');

                borrowerSelect.addEventListener('change', function () {
                    const selectedOption = this.options[this.selectedIndex];
                    const dept = selectedOption.getAttribute('data-dept');
                    const name = selectedOption.getAttribute('data-name');

                    if (dept) deptInput.value = dept;
                    if (name) respInput.value = name;
                });

                // Asset Search Logic
                const searchInput = document.getElementById('asset_search');
                const resultsDiv = document.getElementById('asset_results');
                const codeInput = document.getElementById('asset_code');
                const infoDiv = document.getElementById('asset_info');

                let debounceTimer;

                searchInput.addEventListener('input', function () {
                    clearTimeout(debounceTimer);
                    const query = this.value;

                    if (query.length < 2) {
                        resultsDiv.classList.add('hidden');
                        return;
                    }

                    debounceTimer = setTimeout(() => {
                        fetch(`{{ route('api.assets.search') }}?q=${encodeURIComponent(query)}`)
                            .then(response => response.json())
                            .then(data => {
                                resultsDiv.innerHTML = '';
                                if (data.length > 0) {
                                    resultsDiv.classList.remove('hidden');
                                    data.forEach(item => {
                                        const div = document.createElement('div');
                                        div.className = 'cursor-pointer hover:bg-sky-50 p-2 border-b last:border-b-0 border-gray-100';
                                        div.innerHTML = `
                                                <div class="font-medium text-gray-900">${item.text}</div>
                                                <div class="text-xs text-gray-500">${item.category} • ${item.location}</div>
                                            `;
                                        div.addEventListener('click', () => {
                                            selectAsset(item);
                                        });
                                        resultsDiv.appendChild(div);
                                    });
                                } else {
                                    resultsDiv.classList.add('hidden');
                                }
                            });
                    }, 300);
                });

                function selectAsset(item) {
                    searchInput.value = item.text;
                    codeInput.value = item.id; // asset_code
                    resultsDiv.classList.add('hidden');

                    // Update info display
                    infoDiv.classList.remove('hidden');
                    document.getElementById('display_name').textContent = item.name;
                    document.getElementById('display_meta').textContent = `${item.category} • ${item.location}`;
                }

                // Hide results when clicking outside
                document.addEventListener('click', function (e) {
                    if (!searchInput.contains(e.target) && !resultsDiv.contains(e.target)) {
                        resultsDiv.classList.add('hidden');
                    }
                });
            });
        </script>
    @endpush
@endsection