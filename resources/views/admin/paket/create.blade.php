@extends('admin.layouts.app')

@section('title', 'Tambah Paket')
@section('page-title', 'Tambah Paket Wisata')
@section('page-subtitle', 'Isi form di bawah untuk menambah paket baru')

@section('content')

<div class="max-w-4xl">
    <form action="{{ route('admin.paket.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Info Dasar --}}
        <div class="card p-6 mb-5">
            <p class="font-semibold text-slate-700 mb-5 flex items-center gap-2">
                <i class="fas fa-info-circle text-blue-500"></i> Informasi Dasar
            </p>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">
                        Nama Paket <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" value="{{ old('nama') }}"
                           class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition"
                           placeholder="Contoh: Paket 1: Pesona Laut Kidul">
                    @error('nama')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">
                        Deskripsi <span class="text-red-500">*</span>
                    </label>
                    <textarea name="deskripsi" rows="3"
                              class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition resize-none"
                              placeholder="Deskripsi singkat paket wisata...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">
                            Durasi <span class="text-red-500">*</span>
                        </label>
                        <select name="durasi"
                                class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition bg-white">
                            <option value="1 Hari"          {{ old('durasi') == '1 Hari' ? 'selected' : '' }}>1 Hari</option>
                            <option value="2 Hari 1 Malam"  {{ old('durasi') == '2 Hari 1 Malam' ? 'selected' : '' }}>2 Hari 1 Malam</option>
                            <option value="3 Hari 2 Malam"  {{ old('durasi') == '3 Hari 2 Malam' ? 'selected' : '' }}>3 Hari 2 Malam</option>
                        </select>
                        @error('durasi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">
                            Status
                        </label>
                        <select name="is_active"
                                class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition bg-white">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">
                        Foto / Poster Paket
                    </label>
                    <div class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition"
                         onclick="document.getElementById('fotoInput').click()">
                        <div id="fotoPlaceholder">
                            <i class="fas fa-cloud-upload-alt text-3xl text-slate-300 mb-2"></i>
                            <p class="text-sm text-slate-400">Klik untuk upload foto</p>
                            <p class="text-xs text-slate-300 mt-1">JPG, PNG — Maks 2MB</p>
                        </div>
                        <img id="fotoPreview" src="" alt="Preview"
                             class="hidden max-h-40 mx-auto rounded-lg">
                    </div>
                    <input type="file" id="fotoInput" name="foto"
                           accept=".jpg,.jpeg,.png" class="hidden"
                           onchange="previewFoto(this)">
                    @error('foto')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Destinasi --}}
        <div class="card p-6 mb-5">
            <div class="flex justify-between items-center mb-5">
                <p class="font-semibold text-slate-700 flex items-center gap-2">
                    <i class="fas fa-map-marker-alt text-blue-500"></i> Destinasi Wisata
                </p>
                <button type="button" onclick="tambahDestinasi()"
                        class="text-xs text-blue-500 hover:text-blue-700 font-semibold flex items-center gap-1">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </div>
            <div id="destinasiWrapper" class="space-y-2">
                <div class="flex gap-2">
                    <input type="text" name="destinasi[]"
                           class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition"
                           placeholder="Contoh: Pantai Parangtritis">
                    <button type="button" onclick="hapusRow(this)"
                            class="w-10 h-10 flex items-center justify-center text-red-400 hover:bg-red-50 rounded-xl transition">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Termasuk --}}
        <div class="card p-6 mb-5">
            <div class="flex justify-between items-center mb-5">
                <p class="font-semibold text-slate-700 flex items-center gap-2">
                    <i class="fas fa-check-circle text-blue-500"></i> Layanan Termasuk
                </p>
                <button type="button" onclick="tambahTermasuk()"
                        class="text-xs text-blue-500 hover:text-blue-700 font-semibold flex items-center gap-1">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </div>
            <div id="termasukWrapper" class="space-y-2">
                @foreach(['Mobil private & BBM','Driver Wisata','Tiket Masuk & Parkir','Air Mineral'] as $item)
                <div class="flex gap-2">
                    <input type="text" name="termasuk[]" value="{{ $item }}"
                           class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition">
                    <button type="button" onclick="hapusRow(this)"
                            class="w-10 h-10 flex items-center justify-center text-red-400 hover:bg-red-50 rounded-xl transition">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Harga --}}
        <div class="card p-6 mb-6">
            <div class="flex justify-between items-center mb-5">
                <p class="font-semibold text-slate-700 flex items-center gap-2">
                    <i class="fas fa-tags text-blue-500"></i> Harga Rombongan
                </p>
                <button type="button" onclick="tambahHarga()"
                        class="text-xs text-blue-500 hover:text-blue-700 font-semibold flex items-center gap-1">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr style="background:#F8FAFC">
                            <th class="text-left px-3 py-2 text-xs text-slate-500 font-semibold uppercase tracking-wider rounded-l-lg">Jumlah Orang</th>
                            <th class="text-left px-3 py-2 text-xs text-slate-500 font-semibold uppercase tracking-wider">Harga / Orang (Rp)</th>
                            <th class="px-3 py-2 rounded-r-lg"></th>
                        </tr>
                    </thead>
                    <tbody id="hargaWrapper" class="divide-y divide-slate-100">
                        @foreach([[2,0],[3,0],[4,0],[5,0],[10,0],[14,0],[19,0]] as [$jml,$hrg])
                        <tr>
                            <td class="px-3 py-2">
                                <input type="number" name="jumlah_orang[]" value="{{ $jml }}" min="1"
                                       class="w-full border-2 border-slate-200 rounded-lg px-3 py-2 text-sm focus:border-blue-500 focus:outline-none transition">
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" name="harga[]" value="{{ $hrg }}" min="0"
                                       class="w-full border-2 border-slate-200 rounded-lg px-3 py-2 text-sm focus:border-blue-500 focus:outline-none transition"
                                       placeholder="0">
                            </td>
                            <td class="px-3 py-2 text-center">
                                <button type="button" onclick="hapusRow(this.closest('tr'))"
                                        class="text-red-400 hover:text-red-600 transition">
                                    <i class="fas fa-times text-xs"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex gap-3">
            <button type="submit"
                    class="px-8 py-3 rounded-xl text-sm font-semibold text-white transition hover:-translate-y-0.5"
                    style="background:#0284C7;box-shadow:0 4px 12px rgba(2,132,199,0.3)">
                <i class="fas fa-save mr-2"></i> Simpan Paket
            </button>
            <a href="{{ route('admin.paket.index') }}"
               class="px-8 py-3 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
function previewFoto(input) {
    const file = input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('fotoPreview').src = e.target.result;
        document.getElementById('fotoPreview').classList.remove('hidden');
        document.getElementById('fotoPlaceholder').classList.add('hidden');
    };
    reader.readAsDataURL(file);
}

function hapusRow(el) {
    el.closest('.flex, tr')?.remove();
}

function tambahDestinasi() {
    const wrapper = document.getElementById('destinasiWrapper');
    const div = document.createElement('div');
    div.className = 'flex gap-2';
    div.innerHTML = `
        <input type="text" name="destinasi[]"
               class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition"
               placeholder="Nama destinasi">
        <button type="button" onclick="hapusRow(this)"
                class="w-10 h-10 flex items-center justify-center text-red-400 hover:bg-red-50 rounded-xl transition">
            <i class="fas fa-times text-xs"></i>
        </button>`;
    wrapper.appendChild(div);
}

function tambahTermasuk() {
    const wrapper = document.getElementById('termasukWrapper');
    const div = document.createElement('div');
    div.className = 'flex gap-2';
    div.innerHTML = `
        <input type="text" name="termasuk[]"
               class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition"
               placeholder="Nama layanan">
        <button type="button" onclick="hapusRow(this)"
                class="w-10 h-10 flex items-center justify-center text-red-400 hover:bg-red-50 rounded-xl transition">
            <i class="fas fa-times text-xs"></i>
        </button>`;
    wrapper.appendChild(div);
}

function tambahHarga() {
    const tbody = document.getElementById('hargaWrapper');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td class="px-3 py-2">
            <input type="number" name="jumlah_orang[]" min="1"
                   class="w-full border-2 border-slate-200 rounded-lg px-3 py-2 text-sm focus:border-blue-500 focus:outline-none transition"
                   placeholder="Jumlah orang">
        </td>
        <td class="px-3 py-2">
            <input type="number" name="harga[]" min="0"
                   class="w-full border-2 border-slate-200 rounded-lg px-3 py-2 text-sm focus:border-blue-500 focus:outline-none transition"
                   placeholder="0">
        </td>
        <td class="px-3 py-2 text-center">
            <button type="button" onclick="hapusRow(this.closest('tr'))"
                    class="text-red-400 hover:text-red-600 transition">
                <i class="fas fa-times text-xs"></i>
            </button>
        </td>`;
    tbody.appendChild(tr);
}
</script>
@endpush