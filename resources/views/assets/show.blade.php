@extends('layouts.admin')

@section('title', 'Detail Aset')
@section('header', 'Detail Aset')
@section('subheader', 'Lihat informasi lengkap aset')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Top Actions -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <a href="{{ route('assets.index') }}" class="inline-flex items-center text-gray-500 hover:text-gray-700">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar
            </a>
            <div class="flex space-x-3">
                @if(isset($activeMaintenance) && $activeMaintenance)
                    <a href="{{ route('maintenances.execute', $activeMaintenance) }}"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow-sm transition-colors font-medium flex items-center animate-pulse">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        Lakukan Tugas PM
                    </a>
                @endif

                <!-- Quick Borrow/Return Actions -->
                @if($asset->status == 'active' || $asset->status == 'available')
                    <button onclick="openBorrowModal()"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow-sm transition-colors font-medium flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                        Pinjam Aset
                    </button>
                @endif

                @php
                    // Check if current user is the borrower of the active borrowing
                    $activeBorrowing = $asset->borrowings()->where('status', 'borrowed')->where('borrower_id', auth()->id())->first();
                @endphp

                @if($asset->status == 'borrowed' && $activeBorrowing)
                    <a href="{{ route('borrowings.return', $activeBorrowing) }}"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-sm transition-colors font-medium flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                        </svg>
                        Kembalikan Aset
                    </a>
                @endif

                @if($asset->status != 'retired')
                    <button onclick="document.getElementById('disposal-modal').classList.remove('hidden')"
                        class="px-4 py-2 bg-red-50 border border-red-200 text-red-700 rounded-lg hover:bg-red-100 font-medium shadow-sm transition-colors">
                        Afdruk / Penghapusan
                    </button>
                @endif

                <a href="{{ route('assets.edit', $asset) }}"
                    class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium shadow-sm transition-colors">
                    Edit Aset
                </a>
                <a href="{{ route('assets.print', $asset) }}" target="_blank"
                    class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 shadow-sm transition-colors font-medium flex items-center justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Label
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Primary Info & QR -->
            <div class="space-y-6">
                <!-- Asset Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="text-center mb-6">
                        <div class="inline-block p-4 border-2 border-dashed border-gray-200 rounded-lg mb-4 bg-gray-50">
                            <!-- Barcode Display -->
                            <div class="flex flex-col items-center justify-center bg-white p-2">
                                <div class="mb-1">{!! $asset->barcode_html !!}</div>
                                <span class="text-xs font-mono text-gray-500">{{ $asset->asset_code }}</span>
                            </div>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 break-words">{{ $asset->asset_code }}</h2>
                        <p class="text-sm text-gray-500 mt-1">Status: <span
                                class="font-semibold uppercase {{ $asset->status == 'active' ? 'text-green-600' : ($asset->status == 'retired' ? 'text-red-600' : 'text-gray-600') }}">{{ $asset->status }}</span>
                        </p>
                        @if($asset->criticality != 'standard')
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-2
                                                        {{ $asset->criticality == 'critical' ? 'bg-red-100 text-red-800' : ($asset->criticality == 'important' ? 'bg-orange-100 text-orange-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ ucfirst($asset->criticality) }} Dampak
                            </span>
                        @endif
                    </div>

                    <hr class="border-gray-100 my-4">

                    @if($asset->status == 'retired')
                        <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
                            <h4 class="text-red-800 text-sm font-bold">⚠️ Aset Diafdruk</h4>
                            <div class="text-xs text-red-700 mt-1">
                                <p><strong>Tanggal:</strong>
                                    {{ $asset->disposal_date ? $asset->disposal_date->format('d M Y') : '-' }}</p>
                                <p><strong>Alasan:</strong> {{ $asset->disposal_reason }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Calibration Safety Lock Warning -->
                    @php
                        $latestCal = $asset->calibrations->first(); // Relations are loaded/sorted by controller usually? Controller uses $asset->load(['calibrations']); but default sort might differ.
                        // Ideally controller should load relations properly. In show method: $asset->load(...);
                        // Let's rely on basic logic or do a quick check.
                        // Actually, controller in Step 1270: $asset->load(['category', 'location', 'vendor']);
                        // It does NOT load calibrations explicitly in show method, but view uses $asset->calibrations.
                        // Lazy loading happens. I should assume it's collection.
                        $isCritical = in_array($asset->criticality, ['critical', 'important']);
                        $isCalibrationOverdue = false;
                        if ($isCritical) {
                            $lastCal = $asset->calibrations()->latest('calibration_date')->first();
                            if ($lastCal) {
                                if ($lastCal->status !== 'valid' || ($lastCal->next_calibration_date && $lastCal->next_calibration_date->isPast())) {
                                    $isCalibrationOverdue = true;
                                }
                            } elseif ($asset->purchase_date && $asset->purchase_date->diffInMonths(now()) > 12) {
                                $isCalibrationOverdue = true;
                            }
                        }
                    @endphp

                    @if($isCritical && $isCalibrationOverdue)
                        <div class="bg-orange-50 border border-orange-200 rounded-lg p-3 mb-4">
                            <h4 class="text-orange-800 text-sm font-bold flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                Kunci Pengaman Aktif
                            </h4>
                            <div class="text-xs text-orange-700 mt-1">
                                <p>Aset {{ $asset->criticality }} ini memiliki kalibrasi TIDAK VALID atau TERLEWAT. Peminjaman
                                    dibatasi.</p>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-3">
                        <div>
                            <span class="block text-xs text-gray-500 uppercase font-semibold">Nama Aset</span>
                            <div class="text-gray-900 font-medium">{{ $asset->name }}</div>
                        </div>
                        <div>
                            <span class="block text-xs text-gray-500 uppercase font-semibold">Kategori</span>
                            <div class="text-gray-900">{{ $asset->category?->name ?? '-' }}</div>
                            <div class="text-xs text-gray-500">{{ $asset->category?->code ?? '' }}</div>
                        </div>
                        <div>
                            <span class="block text-xs text-gray-500 uppercase font-semibold">Lokasi</span>
                            <div class="text-gray-900">{{ $asset->location?->name ?? '-' }}</div>
                            <div class="text-xs text-gray-500">{{ $asset->location?->full_path ?? '' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Specs Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Spesifikasi</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-500 text-sm">Merek</span>
                            <span class="text-gray-900 font-medium">{{ $asset->brand ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 text-sm">Model</span>
                            <span class="text-gray-900 font-medium">{{ $asset->model ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 text-sm">Nomor Seri</span>
                            <span class="text-gray-900 font-medium font-mono">{{ $asset->serial_number ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Details & History -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Purchase & Warranty -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Keuangan & Garansi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Vendor</span>
                            @if($asset->vendor)
                                <a href="{{ route('vendors.show', $asset->vendor) }}"
                                    class="text-sky-600 hover:underline font-medium">{{ $asset->vendor->name }}</a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </div>
                        <div>
                            <span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Harga Pembelian</span>
                            <div class="text-gray-900 font-medium">Rp
                                {{ number_format($asset->purchase_price, 0, ',', '.') }}
                            </div>
                        </div>
                        <div>
                            <span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Tanggal Pembelian</span>
                            <div class="text-gray-900">
                                {{ $asset->purchase_date ? $asset->purchase_date->format('d M Y') : '-' }}
                            </div>
                        </div>
                        <div>
                            <span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Garansi Berakhir</span>
                            <div
                                class="text-gray-900 {{ $asset->warranty_end && $asset->warranty_end->isPast() ? 'text-red-500 font-bold' : '' }}">
                                {{ $asset->warranty_end ? $asset->warranty_end->format('d M Y') : '-' }}
                                @if($asset->warranty_end && $asset->warranty_end->isPast())
                                    (Kedaluwarsa)
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Dokumen</h3>
                        <button type="button" onclick="document.getElementById('upload-modal').classList.remove('hidden')"
                            class="text-sm text-sky-600 hover:text-sky-800 font-medium flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Unggah
                        </button>
                    </div>

                    @if($asset->documents->count() > 0)
                        <div class="space-y-3">
                            @foreach($asset->documents as $doc)
                                <div
                                    class="flex items-center justify-between p-3 bg-gray-50 rounded-lg group hover:bg-gray-100 transition-colors">
                                    <div class="flex items-center min-w-0 flex-1 mr-4">
                                        <div class="flex-shrink-0 mr-3">
                                            @if($doc->type == 'invoice')
                                                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            @elseif($doc->type == 'manual')
                                                <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                            @else
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="text-sm font-medium text-gray-900 truncate" title="{{ $doc->title }}">
                                                {{ $doc->title }}
                                            </div>
                                            <div class="text-xs text-gray-500 capitalize">
                                                {{ $doc->type == 'invoice' ? 'Faktur' : ($doc->type == 'manual' ? 'Manual' : ($doc->type == 'certificate' ? 'Sertifikat' : ($doc->type == 'warranty' ? 'Garansi' : 'Lainnya'))) }}
                                                •
                                                {{ number_format($doc->file_size / 1024, 1) }} KB
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('assets.documents.view', $doc) }}" target="_blank"
                                            class="text-gray-400 hover:text-sky-600" title="Lihat">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('assets.documents.download', $doc) }}"
                                            class="text-gray-400 hover:text-gray-600" title="Unduh">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('assets.documents.destroy', $doc) }}" method="POST"
                                            onsubmit="return confirm('Hapus dokumen ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-red-600" title="Hapus">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 text-gray-500 text-sm">
                            Belum ada dokumen yang diunggah.
                        </div>
                    @endif
                </div>

                <!-- Calibration History -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mt-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Riwayat Kalibrasi</h3>
                        <a href="{{ route('calibrations.create', ['asset_code' => $asset->asset_code]) }}"
                            class="text-sm bg-sky-50 text-sky-600 px-3 py-1 rounded hover:bg-sky-100">
                            + Tambah Data
                        </a>
                    </div>

                    @if($asset->calibrations->isEmpty())
                        <p class="text-gray-500 text-sm">Tidak ada data kalibrasi ditemukan.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-gray-500">
                                <thead class="bg-gray-50 text-xs uppercase">
                                    <tr>
                                        <th class="px-4 py-2">Tanggal</th>
                                        <th class="px-4 py-2">No. Sertifikat</th>
                                        <th class="px-4 py-2">Hasil</th>
                                        <th class="px-4 py-2">Sertifikat</th>
                                        <th class="px-4 py-2">Jadwal Berikutnya</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($asset->calibrations as $cal)
                                        <tr>
                                            <td class="px-4 py-2">{{ $cal->calibration_date->format('d M Y') }}</td>
                                            <td class="px-4 py-2">{{ $cal->certificate_number }}</td>
                                            <td class="px-4 py-2">
                                                <span
                                                    class="px-2 py-0.5 rounded text-xs font-bold {{ $cal->status == 'valid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ ucfirst($cal->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2">
                                                @if($cal->certificate_path)
                                                    <div class="flex items-center space-x-2">
                                                        <a href="{{ route('calibrations.certificate.view', $cal) }}" target="_blank"
                                                            class="text-sky-600 hover:text-sky-800 text-xs font-medium">Lihat</a>
                                                        <a href="{{ route('calibrations.certificate.download', $cal) }}"
                                                            class="text-gray-400 hover:text-gray-600" title="Unduh">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                            </svg>
                                                        </a>
                                                    </div>
                                                @else
                                                    <span class="text-gray-400 text-xs">-</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-2">
                                                {{ $cal->next_calibration_date ? $cal->next_calibration_date->format('d M Y') : '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- Maintenance History -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mt-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Riwayat Pemeliharaan Preventif</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-500">
                            <thead class="bg-gray-50 text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-2">Tanggal</th>
                                    <th class="px-4 py-2">Rencana / Judul</th>
                                    <th class="px-4 py-2">Teknisi</th>
                                    <th class="px-4 py-2">Status</th>
                                    <th class="px-4 py-2">Laporan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($asset->maintenances()->latest('scheduled_date')->take(5)->get() as $pm)
                                    <tr>
                                        <td class="px-4 py-2">
                                            {{ $pm->performed_date ? $pm->performed_date->format('d M Y') : $pm->scheduled_date->format('d M Y (Due)') }}
                                        </td>
                                        <td class="px-4 py-2">{{ $pm->title }}</td>
                                        <td class="px-4 py-2">{{ $pm->technician->name ?? '-' }}</td>
                                        <td class="px-4 py-2">
                                            @php
                                                $statusColors = [
                                                    'completed' => 'bg-green-100 text-green-800',
                                                    'in_progress' => 'bg-blue-100 text-blue-800',
                                                    'pending_approval' => 'bg-purple-100 text-purple-800',
                                                    'follow_up_required' => 'bg-yellow-100 text-yellow-800',
                                                    'cancelled' => 'bg-gray-100 text-gray-800',
                                                    'pending' => 'bg-gray-100 text-gray-600',
                                                ];
                                                $color = $statusColors[$pm->status] ?? 'bg-gray-100 text-gray-800';
                                             @endphp
                                            <span class="px-2 py-0.5 rounded text-xs font-bold {{ $color }}">
                                                {{ ucfirst(str_replace('_', ' ', $pm->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2">
                                            @if($pm->document_path)
                                                <div class="flex items-center space-x-2">
                                                    <a href="{{ route('maintenances.report.view', $pm) }}" target="_blank"
                                                        class="text-sky-600 hover:underline">Lihat</a>
                                                    <a href="{{ asset('storage/' . $pm->document_path) }}" download
                                                        class="text-gray-400 hover:text-gray-600" title="Unduh">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                        </svg>
                                                    </a>
                                                </div>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-2 text-center text-gray-400">Tidak ada data pemeliharaan
                                            ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Notes -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Notes</h3>

                    <form action="{{ route('assets.notes.store', $asset) }}" method="POST" class="mb-6">
                        @csrf
                        <div class="flex gap-2">
                            <textarea name="note" rows="2" required placeholder="Add a note..."
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"></textarea>
                            <button type="submit"
                                class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 font-medium whitespace-nowrap self-end">Add
                                Note</button>
                        </div>
                    </form>

                    <div class="space-y-4">
                        @forelse($asset->assetNotes as $note)
                            <div class="p-4 bg-gray-50 rounded-lg border border-gray-100 group"
                                x-data="{ editing: false, content: '{{ $note->note }}' }">
                                <div class="flex justify-between items-start mb-1">
                                    <div class="flex items-center space-x-2">
                                        <span
                                            class="font-semibold text-sm text-gray-900">{{ $note->user->name ?? 'Unknown' }}</span>
                                        <span class="text-xs text-gray-500">{{ $note->created_at->format('d M Y, H:i') }}</span>
                                    </div>
                                    @if(auth()->id() == $note->user_id)
                                        <div class="flex space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button @click="editing = !editing"
                                                class="text-xs text-blue-600 hover:text-blue-800">Edit</button>
                                            <form action="{{ route('assets.notes.destroy', $note) }}" method="POST"
                                                onsubmit="return confirm('Delete this note?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-xs text-red-600 hover:text-red-800">Delete</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>

                                <div x-show="!editing">
                                    <p class="text-gray-700 text-sm whitespace-pre-wrap">{{ $note->note }}</p>
                                </div>

                                @if(auth()->id() == $note->user_id)
                                    <div x-show="editing" x-cloak class="mt-2">
                                        <form action="{{ route('assets.notes.update', $note) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <textarea name="note"
                                                class="w-full rounded-lg border-gray-300 shadow-sm text-sm p-2 mb-2"
                                                rows="2">{{ $note->note }}</textarea>
                                            <div class="flex justify-end space-x-2">
                                                <button type="button" @click="editing = false"
                                                    class="px-2 py-1 text-xs text-gray-600 bg-gray-200 rounded hover:bg-gray-300">Cancel</button>
                                                <button type="submit"
                                                    class="px-2 py-1 text-xs text-white bg-sky-500 rounded hover:bg-sky-600">Save</button>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-gray-500 text-center italic text-sm">No notes added yet.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Condition History -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Condition History</h3>
                    <div class="border-l-2 border-gray-200 ml-3 space-y-6 pl-6 relative">
                        @forelse($asset->conditionLogs as $log)
                            <div class="relative">
                                <div
                                    class="absolute -left-[31px] h-2.5 w-2.5 rounded-full border border-white {{ $log->condition == 'good' ? 'bg-green-500' : ($log->condition == 'damaged' || $log->condition == 'not_usable' ? 'bg-red-500' : 'bg-yellow-500') }}">
                                </div>
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900 capitalize">
                                            {{ str_replace('_', ' ', $log->condition) }}
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $log->notes }}</p>
                                        <p class="text-xs text-gray-400 mt-1">Source: {{ ucfirst($log->source) }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-500">{{ $log->created_at->format('d M Y') }}</p>
                                        <p class="text-xs text-gray-400">{{ $log->created_at->format('H:i') }}</p>
                                        <p class="text-xs text-gray-400 mt-1">{{ $log->user->name }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="relative">
                                <div class="absolute -left-[31px] bg-green-500 h-2.5 w-2.5 rounded-full border border-white">
                                </div>
                                <p class="text-sm font-semibold text-gray-900">Asset Created</p>
                                <p class="text-xs text-gray-500">{{ $asset->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Disposal Modal -->
    <div id="disposal-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="text-lg leading-6 font-medium text-gray-900 text-center mt-4">Confirm Disposal</h3>
                <p class="text-sm text-gray-500 text-center mt-2">Are you sure you want to retire this asset? This action
                    cannot be easily undone.</p>

                <form action="{{ route('assets.dispose', $asset) }}" method="POST" class="mt-4 text-left">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Disposal Date</label>
                        <input type="date" name="disposal_date" required value="{{ date('Y-m-d') }}"
                            class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Reason</label>
                        <select name="disposal_reason" required
                            class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="">Select Reason</option>
                            <option value="Damaged beyond repair">Damaged beyond repair</option>
                            <option value="Obsolete/Outdated">Obsolete/Outdated</option>
                            <option value="Lost/Stolen">Lost/Stolen</option>
                            <option value="Donated">Donated</option>
                            <option value="Sold">Sold</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Notes</label>
                        <textarea name="disposal_note" rows="2"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            placeholder="Approval reference, etc."></textarea>
                    </div>

                    <div class="flex justify-end space-x-2 mt-6">
                        <button type="button" onclick="document.getElementById('disposal-modal').classList.add('hidden')"
                            class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Confirm
                            Disposal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <div id="upload-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg leading-6 font-medium text-gray-900 text-center">Upload Document</h3>
                <form action="{{ route('assets.documents.store', $asset) }}" method="POST" enctype="multipart/form-data"
                    class="mt-4 text-left">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Title</label>
                        <input type="text" name="title" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Type</label>
                        <select name="type"
                            class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="invoice">Invoice</option>
                            <option value="manual">User Manual</option>
                            <option value="certificate">Certificate</option>
                            <option value="warranty">Warranty Card</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">File</label>
                        <input type="file" name="document" required
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                        <textarea name="description" rows="2"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                    </div>

                    <div class="flex justify-end space-x-2 mt-6">
                        <button type="button" onclick="document.getElementById('upload-modal').classList.add('hidden')"
                            class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Cancel</button>
                        <button type="submit"
                            class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Borrow Modal -->
    <div id="quick-borrow-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg leading-6 font-medium text-gray-900 text-center">Quick Borrow</h3>
                <form action="{{ route('borrowings.quick-store') }}" method="POST" class="mt-4 text-left">
                    @csrf
                    <input type="hidden" name="asset_code" value="{{ $asset->asset_code }}">

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Duration</label>
                        <select name="duration_days"
                            class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="1">1 Day</option>
                            <option value="3">3 Days</option>
                            <option value="7">1 Week</option>
                            <option value="14">2 Weeks</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Purpose</label>
                        <textarea name="purpose" rows="2"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            placeholder="Brief reason..."></textarea>
                    </div>

                    <div class="flex justify-end space-x-2 mt-6">
                        <button type="button"
                            onclick="document.getElementById('quick-borrow-modal').classList.add('hidden')"
                            class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Cancel</button>
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Confirm Borrow</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openBorrowModal() {
            document.getElementById('quick-borrow-modal').classList.remove('hidden');
        }
    </script>
@endsection