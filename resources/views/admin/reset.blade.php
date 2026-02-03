@extends('layouts.admin')

@section('title', 'System Data Reset')
@section('header', 'System Data Reset')
@section('subheader', 'Clear system data for re-initialization')

@section('content')
    <div class="max-w-3xl mx-auto">

        <!-- Warning -->
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-bold text-red-800 uppercase tracking-wide">Danger Zone</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <p>
                            This action will <strong>permanently delete</strong> the selected data.
                            This process is <strong>irreversible</strong>.
                            User accounts and roles will be preserved.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Select Data to Reset</h3>

                <form action="{{ route('system.reset.post') }}" method="POST"
                    onsubmit="return confirm('Are you strictly sure you want to wipe this data?');">
                    @csrf

                    <div class="space-y-4 mb-8">
                        <!-- Scope: Operational -->
                        <div
                            class="relative flex items-start p-4 hover:bg-gray-50 rounded-lg border border-gray-200 transition-colors">
                            <div class="flex h-6 items-center">
                                <input id="scope_operational" name="scope[]" value="operational" type="checkbox" checked
                                    class="h-5 w-5 rounded border-gray-300 text-red-600 focus:ring-red-600">
                            </div>
                            <div class="ml-3 text-sm leading-6">
                                <label for="scope_operational" class="font-medium text-gray-900">Operational Data
                                    (Recommended)</label>
                                <p class="text-gray-500">
                                    Clears all Assets, Stock Opnames, Movements, Logs, Documents, Maintenance, Calibration,
                                    Borrowing records.
                                </p>
                            </div>
                        </div>

                        <!-- Scope: Master Data -->
                        <div
                            class="relative flex items-start p-4 hover:bg-gray-50 rounded-lg border border-gray-200 transition-colors">
                            <div class="flex h-6 items-center">
                                <input id="scope_master" name="scope[]" value="master" type="checkbox"
                                    class="h-5 w-5 rounded border-gray-300 text-red-600 focus:ring-red-600">
                            </div>
                            <div class="ml-3 text-sm leading-6">
                                <label for="scope_master" class="font-medium text-gray-900">Master Data</label>
                                <p class="text-gray-500">
                                    Clears Locations, Categories, Vendors, and Departments.
                                    <span class="text-red-500 font-semibold">(Only select if you want a completely empty
                                        system)</span>
                                </p>
                            </div>
                        </div>

                        <!-- Scope: Audit Logs -->
                        <div
                            class="relative flex items-start p-4 hover:bg-gray-50 rounded-lg border border-gray-200 transition-colors">
                            <div class="flex h-6 items-center">
                                <input id="scope_logs" name="scope[]" value="logs" type="checkbox"
                                    class="h-5 w-5 rounded border-gray-300 text-red-600 focus:ring-red-600">
                            </div>
                            <div class="ml-3 text-sm leading-6">
                                <label for="scope_logs" class="font-medium text-gray-900">System Logs</label>
                                <p class="text-gray-500">
                                    Clears the entire history of Audit Logs.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-6">
                        <label for="confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            To confirm, type <span class="font-mono font-bold text-red-600 bg-gray-100 px-1 rounded">RESET
                                DATA</span> below:
                        </label>
                        <input type="text" name="confirmation" id="confirmation" required
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm placeholder-gray-400"
                            placeholder="RESET DATA">
                        @error('confirmation')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit"
                            class="inline-flex justify-center rounded-md bg-red-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600 transition-colors w-full sm:w-auto">
                            <svg class="mr-2 -ml-1 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Delete Selected Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection