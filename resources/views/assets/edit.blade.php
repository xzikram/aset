@extends('layouts.admin')

@section('title', 'Edit Aset')
@section('header', 'Edit Aset')
@section('subheader', 'Perbarui informasi aset')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('assets.update', $asset) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-8">

                    <!-- Basic Info -->
                    <div>
                        <div class="flex justify-between items-center border-b pb-2 mb-4">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">Informasi Dasar</h3>
                            <!-- <span class="text-sm text-gray-500 font-mono">{{ $asset->asset_code }}</span> -->
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-2 md:col-span-1">
                                <label for="asset_code" class="block text-sm font-medium text-gray-700 mb-1">Kode Aset /
                                    Barcode <span class="text-red-500">*</span></label>
                                <input type="text" name="asset_code" id="asset_code"
                                    value="{{ old('asset_code', $asset->asset_code) }}" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500 bg-gray-50 font-mono @error('asset_code') border-red-500 ring-red-200 ring-4 @enderror">
                                @error('asset_code') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="col-span-2 md:col-span-1">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Aset <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name', $asset->name) }}" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500 @error('name') border-red-500 ring-red-200 ring-4 @enderror">
                                @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori <span
                                        class="text-red-500">*</span></label>
                                <select name="category_id" id="category_id" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $asset->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}
                                            ({{ $category->code }})</option>
                                    @endforeach
                                </select>
                                @error('category_id') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="location_id" class="block text-sm font-medium text-gray-700 mb-1">Lokasi <span
                                        class="text-red-500">*</span></label>
                                <select name="location_id" id="location_id" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                    <option value="">Pilih Lokasi</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" {{ old('location_id', $asset->location_id) == $location->id ? 'selected' : '' }}>{{ $location->name }}
                                            ({{ $location->type }})</option>
                                    @endforeach
                                </select>
                                @error('location_id') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="department_id" class="block text-sm font-medium text-gray-700 mb-1">Unit Pemilik
                                    <span class="text-gray-400 font-normal">(Opsional)</span></label>
                                <select name="department_id" id="department_id"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                    <option value="">Pilih Unit Pemilik</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id', $asset->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}
                                            ({{ $dept->code }})</option>
                                    @endforeach
                                </select>
                                @error('department_id') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Technical Specs -->
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4 border-b pb-2">Spesifikasi Teknis
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="brand" class="block text-sm font-medium text-gray-700 mb-1">Merek</label>
                                <input type="text" name="brand" id="brand" value="{{ old('brand', $asset->brand) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                @error('brand') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="model" class="block text-sm font-medium text-gray-700 mb-1">Model</label>
                                <input type="text" name="model" id="model" value="{{ old('model', $asset->model) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                @error('model') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="serial_number" class="block text-sm font-medium text-gray-700 mb-1">Nomor
                                    Seri</label>
                                <input type="text" name="serial_number" id="serial_number"
                                    value="{{ old('serial_number', $asset->serial_number) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                @error('serial_number') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Financial & Vendor -->
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4 border-b pb-2">Detail Keuangan &
                            Pembelian
                            Details</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="vendor_id" class="block text-sm font-medium text-gray-700 mb-1">Vendor /
                                    Supplier</label>
                                <select name="vendor_id" id="vendor_id"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                    <option value="">Pilih Vendor</option>
                                    @foreach($vendors as $vendor)
                                        <option value="{{ $vendor->id }}" {{ old('vendor_id', $asset->vendor_id) == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                                    @endforeach
                                </select>
                                @error('vendor_id') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="purchase_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal
                                    Pembelian</label>
                                <input type="date" name="purchase_date" id="purchase_date"
                                    value="{{ old('purchase_date', $asset->purchase_date ? $asset->purchase_date->format('Y-m-d') : '') }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                @error('purchase_date') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="purchase_price" class="block text-sm font-medium text-gray-700 mb-1">Harga
                                    Pembelian (IDR)</label>
                                <input type="number" name="purchase_price" id="purchase_price"
                                    value="{{ old('purchase_price', $asset->purchase_price) }}" min="0" step="1000"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                @error('purchase_price') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="warranty_end" class="block text-sm font-medium text-gray-700 mb-1">Garansi
                                    Berakhir</label>
                                <input type="date" name="warranty_end" id="warranty_end"
                                    value="{{ old('warranty_end', $asset->warranty_end ? $asset->warranty_end->format('Y-m-d') : '') }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                @error('warranty_end') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Status & Condition -->
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4 border-b pb-2">Status & Kondisi</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="criticality" class="block text-sm font-medium text-gray-700 mb-1">Tingkat Kritis
                                    <span class="text-red-500">*</span></label>
                                <select name="criticality" id="criticality" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                    <option value="standard" {{ old('criticality', $asset->criticality) == 'standard' ? 'selected' : '' }}>Standar</option>
                                    <option value="important" {{ old('criticality', $asset->criticality) == 'important' ? 'selected' : '' }}>Penting</option>
                                    <option value="critical" {{ old('criticality', $asset->criticality) == 'critical' ? 'selected' : '' }}>Kritis (Pendukung Kehidupan/Keselamatan)</option>
                                    <option value="low" {{ old('criticality', $asset->criticality) == 'low' ? 'selected' : '' }}>Prioritas Rendah</option>
                                </select>
                                @error('criticality') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status Saat Ini
                                    <span class="text-red-500">*</span></label>
                                <select name="status" id="status" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                    <option value="active" {{ old('status', $asset->status) == 'active' ? 'selected' : '' }}>
                                        Aktif (Digunakan)</option>
                                    <option value="borrowed" {{ old('status', $asset->status) == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                                    <option value="maintenance" {{ old('status', $asset->status) == 'maintenance' ? 'selected' : '' }}>Dalam Pemeliharaan</option>
                                    <option value="calibration" {{ old('status', $asset->status) == 'calibration' ? 'selected' : '' }}>Dalam Kalibrasi</option>
                                    <option value="quarantine" {{ old('status', $asset->status) == 'quarantine' ? 'selected' : '' }}>Dalam Karantina</option>
                                    <option value="retired" {{ old('status', $asset->status) == 'retired' ? 'selected' : '' }}>Afdruk</option>
                                </select>
                                @error('status') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="condition" class="block text-sm font-medium text-gray-700 mb-1">Kondisi <span
                                        class="text-red-500">*</span></label>
                                <select name="condition" id="condition" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                    <option value="good" {{ old('condition', $asset->condition) == 'good' ? 'selected' : '' }}>Baik</option>
                                    <option value="fair" {{ old('condition', $asset->condition) == 'fair' ? 'selected' : '' }}>Cukup</option>
                                    <option value="poor" {{ old('condition', $asset->condition) == 'poor' ? 'selected' : '' }}>Buruk</option>
                                    <option value="damaged" {{ old('condition', $asset->condition) == 'damaged' ? 'selected' : '' }}>Rusak</option>
                                </select>
                                @error('condition') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                        <textarea name="notes" id="notes" rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                            placeholder="Catatan tambahan...">{{ old('notes', $asset->notes) }}</textarea>
                        @error('notes') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                </div>

                <!-- Actions -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                    <button type="button"
                        onclick="if(confirm('Apakah Anda yakin ingin memindahkan aset ini ke sampah?')) document.getElementById('delete-form').submit();"
                        class="text-red-600 hover:text-red-800 text-sm font-medium">Hapus Aset</button>

                    <div class="flex space-x-3">
                        <a href="{{ route('assets.index') }}"
                            class="px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium">Batal</a>
                        <button type="submit"
                            class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition-colors font-medium">Perbarui
                            Aset</button>
                    </div>
                </div>
            </form>

            <form id="delete-form" action="{{ route('assets.destroy', $asset) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
@endsection