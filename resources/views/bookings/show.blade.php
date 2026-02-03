@extends('layouts.admin')

@section('title', 'Detail Peminjaman')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="sm:flex sm:items-center sm:justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Detail Peminjaman</h1>
                <p class="mt-2 text-sm text-gray-700">Kode Booking: <span
                        class="font-mono font-bold">{{ $booking->booking_code }}</span></p>
            </div>
            <div class="mt-4 sm:mt-0 space-x-2">
                <a href="{{ route('bookings.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                    &larr; Kembali
                </a>

                {{-- Edit Button (If pending and Owner/Admin) --}}
                @if($booking->status === 'pending' && (auth()->id() === $booking->user_id || auth()->user()->hasPermission(\App\Models\Permission::MANAGE_ROOMS)))
                    <a href="{{ route('bookings.edit', $booking) }}"
                        class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                        Edit
                    </a>
                @endif

                {{-- Cancel Button (If pending/approved and Owner/Admin) --}}
                @if(in_array($booking->status, ['pending', 'approved']) && (auth()->id() === $booking->user_id || auth()->user()->hasPermission(\App\Models\Permission::MANAGE_ROOMS)))
                    <form action="{{ route('bookings.destroy', $booking) }}" method="POST" class="inline-block"
                        onsubmit="return confirm('Batalkan peminjaman ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:outline-none focus:border-red-700 focus:ring focus:ring-red-200 disabled:opacity-25 transition">
                            Batalkan
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="border-t border-gray-200">
                <dl>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1 text-sm sm:mt-0 sm:col-span-2">
                            @if($booking->status === 'approved')
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Disetujui
                                </span>
                            @elseif($booking->status === 'pending')
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Menunggu Persetujuan
                                </span>
                            @elseif($booking->status === 'rejected')
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Ditolak
                                </span>
                            @else
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                    Dibatalkan
                                </span>
                            @endif
                        </dd>
                    </div>
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Judul Kegiatan</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $booking->title }}</dd>
                    </div>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Ruangan</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            <a href="{{ route('rooms.show', $booking->room) }}" class="text-sky-600 hover:underline">
                                {{ $booking->room->name }}
                            </a>
                        </dd>
                    </div>
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Waktu</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            {{ $booking->start_time->format('d F Y, H:i') }} - {{ $booking->end_time->format('H:i') }}
                        </dd>
                    </div>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Peminjam</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            @if($booking->user)
                                {{ $booking->user->name }} ({{ $booking->user->email }})
                            @else
                                <span class="font-bold">{{ $booking->guest_name }}</span> (Guest)
                                <div class="text-xs text-gray-500 mt-1">
                                    {{ $booking->guest_email }} &bull; {{ $booking->guest_phone }} &bull;
                                    {{ $booking->guest_department }}
                                </div>
                            @endif
                        </dd>
                    </div>
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Deskripsi</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $booking->description ?: '-' }}</dd>
                    </div>

                    @if($booking->status === 'approved')
                        <div class="bg-green-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-green-800">Disetujui Oleh</dt>
                            <dd class="mt-1 text-sm text-green-900 sm:mt-0 sm:col-span-2">
                                {{ $booking->approver ? $booking->approver->name : 'Sistem' }} pada
                                {{ $booking->approved_at ? $booking->approved_at->format('d M Y H:i') : '-' }}
                            </dd>
                        </div>
                    @endif

                    @if($booking->status === 'rejected')
                        <div class="bg-red-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-red-800">Ditolak Oleh</dt>
                            <dd class="mt-1 text-sm text-red-900 sm:mt-0 sm:col-span-2">
                                {{ $booking->approver ? $booking->approver->name : 'Sistem' }}
                                <br>
                                <span class="font-bold">Alasan:</span> {{ $booking->rejection_reason }}
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- Approval Actions for Admin/Sekdir --}}
            @if($booking->status === 'pending' && auth()->user()->hasPermission(\App\Models\Permission::APPROVE_BOOKINGS))
                <div class="bg-gray-50 px-4 py-4 sm:px-6 flex justify-end space-x-3 border-t border-gray-200">

                    {{-- Reject Form --}}
                    <div x-data="{ open: false }">
                        <button @click="open = !open" type="button"
                            class="inline-flex justify-center rounded-md border border-transparent bg-red-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                            Tolak
                        </button>

                        {{-- Modal/Inline for Rejection Reason --}}
                        <div x-show="open"
                            class="absolute z-10 mt-2 w-64 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none right-10">
                            <form action="{{ route('bookings.reject', $booking) }}" method="POST" class="p-4">
                                @csrf
                                <label for="reason" class="block text-sm font-medium text-gray-700">Alasan Penolakan</label>
                                <textarea name="reason" id="reason" rows="2" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm"></textarea>
                                <div class="mt-3 flex justify-end space-x-2">
                                    <button @click="open = false" type="button"
                                        class="text-xs text-gray-600 hover:text-gray-900">Batal</button>
                                    <button type="submit"
                                        class="inline-flex justify-center rounded-md border border-transparent bg-red-600 py-1 px-2 text-xs font-medium text-white hover:bg-red-700">Kirim
                                        Penolakan</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <form action="{{ route('bookings.approve', $booking) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="inline-flex justify-center rounded-md border border-transparent bg-green-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            Setujui
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection