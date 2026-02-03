@extends('layouts.admin')

@section('title', 'System Settings')
@section('header', 'System Configuration')
@section('subheader', 'Manage global application parameters')

@section('content')
    <div class="max-w-4xl mx-auto">
        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            @foreach($settings as $group => $groupSettings)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex items-center">
                        <h3 class="text-lg font-bold text-gray-900 capitalize">{{ ucfirst($group) }} Configuration</h3>
                    </div>
                    <div class="p-6 space-y-6">
                        @foreach($groupSettings as $setting)
                            <div>
                                <label for="{{ $setting->key }}" class="block text-sm font-medium text-gray-700 mb-1">
                                    {{ $setting->label }}
                                </label>

                                @if($setting->type === 'boolean')
                                    <select name="{{ $setting->key }}" id="{{ $setting->key }}"
                                        class="form-input w-full rounded-lg border-gray-300">
                                        <option value="1" {{ $setting->value ? 'selected' : '' }}>Enabled</option>
                                        <option value="0" {{ !$setting->value ? 'selected' : '' }}>Disabled</option>
                                    </select>
                                @else
                                    <div class="relative rounded-md shadow-sm">
                                        <input type="{{ $setting->type === 'integer' ? 'number' : 'text' }}" name="{{ $setting->key }}"
                                            id="{{ $setting->key }}" value="{{ $setting->value }}"
                                            class="form-input block w-full rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500 sm:text-sm"
                                            placeholder="{{ $setting->label }}">
                                    </div>
                                @endif

                                <p class="mt-1 text-xs text-gray-500">Key: <code>{{ $setting->key }}</code></p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="flex justify-end p-4 bg-gray-50 rounded-xl border border-gray-200">
                <button type="button" class="btn bg-white border border-gray-300 text-gray-700 mr-3 px-4 py-2 rounded-lg"
                    onclick="window.history.back()">Cancel</button>
                <button type="submit"
                    class="btn bg-sky-600 hover:bg-sky-700 text-white px-6 py-2 rounded-lg font-medium shadow-sm transition-colors">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
@endsection