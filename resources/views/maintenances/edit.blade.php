@extends('layouts.admin')

@section('title', 'Update Maintenance')
@section('header', 'Update Maintenance')
@section('subheader', 'Update status or complete maintenance')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('maintenances.update', $maintenance) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
                <!-- Sign Off / Lock Status -->
                @if($maintenance->signed_off_at)
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 flex justify-between items-center">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-100 rounded-full p-2 mr-3">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-green-900">Maintenance Signed Off & Finalized</h3>
                                <p class="text-xs text-green-700">
                                    Signed by {{ $maintenance->signer->name ?? 'Unknown' }} on
                                    {{ $maintenance->signed_off_at->format('d M Y H:i') }}
                                </p>
                            </div>
                        </div>
                        <!-- Maybe a print button here? -->
                    </div>
                @elseif($maintenance->status === 'completed' && (auth()->user()->hasRole(\App\Models\Role::SUPER_ADMIN) || auth()->user()->hasRole(\App\Models\Role::ASSET_ADMIN)))
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 flex justify-between items-center">
                        <div>
                            <h3 class="text-sm font-bold text-blue-900">Pending Sign-off</h3>
                            <p class="text-xs text-blue-700">This ticket is completed. Please verify and sign off.</p>
                        </div>
                        <form action="{{ route('maintenances.sign-off', $maintenance) }}" method="POST"
                            onsubmit="return confirm('Sign off and lock this maintenance ticket?');">
                            @csrf
                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-bold shadow-sm">
                                Sign Off & Lock
                            </button>
                        </form>
                    </div>
                @endif

                <!-- Info Card -->
                <div
                    class="bg-gray-50 p-4 rounded-lg flex justify-between items-start opacity-{{ $maintenance->signed_off_at ? '75' : '100' }}">
                    <div>
                        <div class="text-sm font-bold text-gray-700 uppercase tracking-wide">
                            {{ $maintenance->asset->asset_code }}
                        </div>
                        <div class="text-lg font-bold text-gray-900">{{ $maintenance->title }}</div>
                        <div class="text-sm text-gray-600">{{ $maintenance->description }}</div>
                    </div>
                    <div class="text-right">
                        <span
                            class="px-2 py-1 bg-white border rounded text-xs font-bold uppercase">{{ $maintenance->type }}</span>
                    </div>
                </div>

                <!-- Update Fields -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                            <option value="pending" {{ $maintenance->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ $maintenance->status == 'in_progress' ? 'selected' : '' }}>In
                                Progress</option>
                            <option value="follow_up_required" {{ $maintenance->status == 'follow_up_required' ? 'selected' : '' }}>Follow-up Required</option>
                            <option value="completed" {{ $maintenance->status == 'completed' ? 'selected' : '' }}>Completed
                            </option>
                            <option value="cancelled" {{ $maintenance->status == 'cancelled' ? 'selected' : '' }}>Cancelled
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Cost (Rp)</label>
                        <input type="number" step="0.01" name="cost" value="{{ old('cost', $maintenance->cost) }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Action Taken</label>
                    <textarea name="action_taken" rows="2"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        placeholder="What was done?">{{ old('action_taken', $maintenance->action_taken) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Findings / Result</label>
                    <textarea name="findings" rows="2"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        placeholder="Technical findings...">{{ old('findings', $maintenance->findings) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Post-Maintenance Condition</label>
                    <select name="condition"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                        <option value="good" {{ $maintenance->asset->condition == 'good' ? 'selected' : '' }}>Good
                            (Operational)</option>
                        <option value="fair" {{ $maintenance->asset->condition == 'fair' ? 'selected' : '' }}>Fair
                            (Operational)</option>
                        <option value="poor" {{ $maintenance->asset->condition == 'poor' ? 'selected' : '' }}>Poor
                            (Operational but needs watch)</option>
                        <option value="damaged" {{ $maintenance->asset->condition == 'damaged' ? 'selected' : '' }}>Damaged
                            (Restricted)</option>
                        <option value="not_usable" {{ $maintenance->asset->condition == 'not_usable' ? 'selected' : '' }}>Not
                            Usable</option>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Select the condition of the asset after maintenance work.</p>
                </div>

                <div class="bg-blue-50 border-1 border-blue-200 p-3 rounded-lg text-sm text-blue-800">
                    <i class="fas fa-info-circle mr-1"></i>
                    Marking as <strong>Completed</strong> will automatically set the asset status back to
                    <strong>Active</strong>.
                </div>

                @if(!$maintenance->signed_off_at)
                    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('maintenances.index') }}"
                            class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
                        <button type="submit" class="px-6 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600">Update
                            Ticket</button>
                    </div>
                @else
                    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('maintenances.index') }}"
                            class="px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-200 font-medium">Back
                            to Index</a>
                    </div>
                @endif
            </div>
        </form>
    </div>
@endsection