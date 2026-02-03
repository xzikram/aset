<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Left Column: User Card -->
                <div class="md:col-span-1 space-y-6">
                    <div class="p-4 sm:p-6 bg-white shadow sm:rounded-lg text-center">
                        <div class="relative inline-block">
                            @if($user->profile_photo_path)
                                <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $user->name }}"
                                    class="h-32 w-32 rounded-full object-cover mx-auto border-4 border-sky-100">
                            @else
                                <div
                                    class="h-32 w-32 rounded-full bg-slate-200 flex items-center justify-center text-4xl font-bold text-slate-400 mx-auto border-4 border-sky-50">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                        </div>

                        <h2 class="mt-4 text-xl font-bold text-gray-900">{{ $user->name }}</h2>
                        <p class="text-sm text-gray-500">{{ $user->email }}</p>

                        <div class="mt-6 border-t border-gray-100 pt-4 text-left">
                            <div class="flex justify-between py-2 border-b border-gray-50">
                                <span class="text-sm font-medium text-gray-500">Role</span>
                                <span
                                    class="text-sm font-semibold text-gray-800">{{ $user->role->name ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-gray-50">
                                <span class="text-sm font-medium text-gray-500">Unit</span>
                                <span
                                    class="text-sm font-semibold text-gray-800">{{ $user->department->name ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between py-2">
                                <span class="text-sm font-medium text-gray-500">Employee ID</span>
                                <span class="text-sm font-semibold text-gray-800">{{ $user->employee_id ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Delete Account (Moved to bottom left) -->
                    <div class="p-4 sm:p-6 bg-white shadow sm:rounded-lg">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>

                <!-- Right Column: Settings tabs -->
                <div class="md:col-span-2 space-y-6">
                    <!-- Profile Info -->
                    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    <!-- Digital Signature -->
                    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                        @include('profile.partials.update-signature-form')
                    </div>

                    <!-- Password -->
                    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>